<?php

declare(strict_types=1);

require_once __DIR__ . '/src/loader/ClassLoader.php';

use iutnc\deefy\action\AddPlaylistAction;
use iutnc\deefy\action\AddPodcastTrackAction;
use iutnc\deefy\action\DefaultAction;
use iutnc\deefy\action\DisplayPlaylistAction;
use iutnc\deefy\action\DisplayPlaylistByIdAction;
use iutnc\deefy\action\MyPlaylistsAction;
use iutnc\deefy\dispatch\Dispatcher;
use iutnc\deefy\repository\DeefyRepository;

$loader = new \loader\ClassLoader('iutnc\\deefy', __DIR__ . '/src/classes');
$loader->register();

session_start();

DeefyRepository::setConfig(__DIR__ . '/config/db.ini');

$dispatcher = new Dispatcher();
$dispatcher->addRoute('default', DefaultAction::class);
$dispatcher->addRoute('add-playlist', AddPlaylistAction::class);
$dispatcher->addRoute('playlist', DisplayPlaylistAction::class);
$dispatcher->addRoute('my-playlists', MyPlaylistsAction::class);
$dispatcher->addRoute('display-playlist', DisplayPlaylistByIdAction::class);
$dispatcher->addRoute('add-track', AddPodcastTrackAction::class);
$dispatcher->run();