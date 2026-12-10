<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\Capsule;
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
            'created' => ($_GET['created'] ?? '') === '1',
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

    public function create(): void
    {
        $themes = $this->model->findThemes();
        $formData = [
            'titre' => '',
            'message' => '',
            'auteur' => '',
            'destinataire' => '',
            'date_ouverture' => '',
            'id_theme' => '',
        ];
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            foreach ($formData as $field => $default) {
                if (isset($_POST[$field]) && is_string($_POST[$field])) {
                    $formData[$field] = trim($_POST[$field]);
                }
            }

            foreach (['titre', 'message', 'auteur', 'destinataire', 'date_ouverture'] as $field) {
                if ($formData[$field] === '') {
                    $errors[] = 'Tous les champs sont obligatoires.';
                    break;
                }
            }

            $dateOuverture = \DateTimeImmutable::createFromFormat('!Y-m-d', $formData['date_ouverture']);
            if (
                $dateOuverture === false
                || $dateOuverture->format('Y-m-d') !== $formData['date_ouverture']
            ) {
                $errors[] = "La date d'ouverture n'est pas valide.";
            }

            $themeIds = array_map(static fn (array $theme): int => (int) $theme['id_theme'], $themes);
            $idTheme = filter_var($formData['id_theme'], FILTER_VALIDATE_INT);
            if ($idTheme === false || !in_array($idTheme, $themeIds, true)) {
                $errors[] = 'Veuillez choisir un thème valide.';
            }

            if ($errors === []) {
                $capsule = new Capsule();
                $capsule->setTitre($formData['titre']);
                $capsule->setMessage($formData['message']);
                $capsule->setAuteur($formData['auteur']);
                $capsule->setDateCreation((new \DateTimeImmutable())->format('Y-m-d H:i:s'));
                $capsule->setDateOuverture($formData['date_ouverture']);
                $capsule->setDestinataire($formData['destinataire']);
                $capsule->setIdTheme($idTheme);

                $this->model->createCapsule($capsule);
                header('Location: index.php?url=mur&created=1');
                exit;
            }
        }

        render('create', [
            'title' => 'Créer une capsule',
            'themes' => $themes,
            'formData' => $formData,
            'errors' => $errors,
        ]);
    }
}