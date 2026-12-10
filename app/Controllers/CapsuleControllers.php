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
        $statusOptions = ['all', 'opened', 'sealed'];
        $themeOptions = ['all', 'souvenir', 'objectif', 'humour', 'defi'];

        $status = $_GET['status'] ?? 'all';
        $theme = $_GET['theme'] ?? 'all';
        $status = is_string($status) && in_array($status, $statusOptions, true) ? $status : 'all';
        $theme = is_string($theme) && in_array($theme, $themeOptions, true) ? $theme : 'all';

        $capsules = array_filter(
            $this->model->findAll(),
            static function ($capsule) use ($status, $theme): bool {
                $matchesStatus = $status === 'all'
                    || ($status === 'opened' && $capsule->isOpen())
                    || ($status === 'sealed' && !$capsule->isOpen());
                $matchesTheme = $theme === 'all' || $capsule->getThemeClass() === $theme;

                return $matchesStatus && $matchesTheme;
            }
        );

        render('wall', [
            'title' => 'Le mur',
            'capsules' => $capsules,
            'selectedStatus' => $status,
            'selectedTheme' => $theme,
        ]);
    }

    public function detail(int $id): void
    {
        $capsule = $this->model->findById($id);

        if ($capsule === null) {
            http_response_code(404);
            render('errors/404', ['title' => 'Capsule introuvable']);
            return;
        }
        render('detail', ['title' => $capsule->getTitre(), 'capsule' => $capsule]);
    }
}