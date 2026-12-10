<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/Helper/function.php';

use App\Controllers\HomeController;
use App\Controllers\CapsuleControllers;

date_default_timezone_set('Europe/Paris');

$url = $_GET['url'] ?? 'index';
$id  = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$homeController    = new HomeController();
$capsuleController = new CapsuleControllers();

match ($url) {
    'index'   => $homeController->index(),
    'mur'     => $capsuleController->wall(),
    'capsule' => $capsuleController->detail($id),
    'creer'   => $capsuleController->create(),
    default   => $homeController->pageErreur(),
};