<?php
declare(strict_types=1);
namespace App\Controllers;

class HomeController
{
    public function index(): void
    {
        render('home', ['title' => 'Accueil']);
    }

    public function pageErreur(): void
    {
        http_response_code(404);
        render('errors/404', ['title' => 'Page introuvable']);
    }
}
