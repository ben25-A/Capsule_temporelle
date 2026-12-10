<?php

require_once __DIR__ . '/../vendor/autoload.php';

//use App\Controllers\AuthController;

date_default_timezone_set('Europe/Paris');
session_start();

$url = $_GET['url'] ?? 'index';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

//$homeController = new HomeController();


match ($url) {
    'index'        => $homeController->index(),
    default        => $homeController->pageErreur(),
};