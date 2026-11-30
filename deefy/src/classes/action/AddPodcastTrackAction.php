<?php

namespace iutnc\deefy\action;

use iutnc\deefy\audio\tracks\PodcastTrack;
use iutnc\deefy\render\AudioListRenderer;
use iutnc\deefy\repository\DeefyRepository;

class AddPodcastTrackAction extends Action
{
    private const TAILLE_MAX = 10 * 1024 * 1024;

    protected function executeGet(): string
    {
        if (!isset($_SESSION['playlist'])) {
            return "<p>Aucune playlist courante. <a href=\"?action=my-playlists\">Choisir une playlist</a></p>";
        }
        $max = self::TAILLE_MAX;
        return <<<HTML
        <h2>Ajouter une piste</h2>
        <form method="post" action="?action=add-track" enctype="multipart/form-data">
            <input type="hidden" name="MAX_FILE_SIZE" value="$max">
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" maxlength="100" required>
            <label for="auteur">Auteur</label>
            <input type="text" id="auteur" name="auteur" maxlength="100" required>
            <label for="duree">Durée (secondes)</label>
            <input type="number" id="duree" name="duree" min="0" required>
            <label for="userfile">Fichier audio (.mp3, 10 Mo maximum)</label>
            <input type="file" id="userfile" name="userfile" accept=".mp3,audio/mpeg,audio/mp3,audio/mp4">
            <button type="submit">Ajouter</button>
        </form>
        HTML;
    }

    protected function executePost(): string
    {
        if (!isset($_SESSION['playlist'])) {
            return $this->executeGet();
        }
        $titre = trim(filter_var($_POST['titre'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS));
        $auteur = trim(filter_var($_POST['auteur'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS));
        $duree = filter_var($_POST['duree'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
        if ($titre === '' || $auteur === '' || $duree === false) {
            return "<p>Données invalides.</p>" . $this->executeGet();
        }
        $fichier = '';
        if (isset($_FILES['userfile']) && $_FILES['userfile']['error'] !== UPLOAD_ERR_NO_FILE) {
            if (in_array($_FILES['userfile']['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
                || $_FILES['userfile']['size'] > self::TAILLE_MAX) {
                return "<p>Fichier trop volumineux : 10 Mo maximum.</p>" . $this->executeGet();
            }
            $fichier = $this->upload();
            if ($fichier === null) {
                return "<p>Fichier refusé : seuls les fichiers MP3 sont acceptés.</p>" . $this->executeGet();
            }
        }
        $repo = DeefyRepository::getInstance();
        $playlistId = unserialize($_SESSION['playlist'])->id;
        $track = $repo->savePodcastTrack(new PodcastTrack($titre, $duree, $auteur, $fichier));
        $repo->addTrackToPlaylist($track->id, $playlistId);
        $playlist = $repo->findPlaylistById($playlistId);
        $_SESSION['playlist'] = serialize($playlist);
        $html = (new AudioListRenderer($playlist))->render();
        return $html . '<p><a href="?action=add-track">Ajouter encore une piste</a></p>';
    }

    private function upload(): ?string
    {
        $file = $_FILES['userfile'];
        if ($file['error'] !== UPLOAD_ERR_OK
            || strtolower(substr($file['name'], -4)) !== '.mp3'
            || $file['type'] !== 'audio/mpeg') {
            return null;
        }
        $nom = uniqid() . '.mp3';
        $dest = dirname(__DIR__, 3) . '/audio/' . $nom;
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            return null;
        }
        return 'audio/' . $nom;
    }
}