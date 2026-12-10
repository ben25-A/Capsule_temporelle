<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\CapsuleModel;

class CapsuleControllers
{
    private CapsuleModel $model;

    public function __construct()
    {
        $this->model = new CapsuleModel();
    }

    public function wall(): void
    {
        render('wall', ['title' => 'Le mur', 'capsules' => $this->model->findAll()]);
    }

    public function detail(int $id): void
    {
        $capsule = $this->model->findById($id);

        if ($capsule === null) {
            http_response_code(404);
            render('404', ['title' => 'Capsule introuvable']);
            return;
        }
        render('detail', ['title' => $capsule->getTitre(), 'capsule' => $capsule]);
    }
}