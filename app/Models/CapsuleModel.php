<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class CapsuleModel
{
    private PDO $pdo;
    private const SELECT_CAPSULE = 'SELECT c.*, t.nom_theme FROM capsule c INNER JOIN theme t ON t.id_theme = c.id_theme';

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    public function findAll(): array
    {
        $query = $this->pdo->query(self::SELECT_CAPSULE . ' ORDER BY c.date_ouverture, c.id_capsule');
        $capsuleRows = $query->fetchAll();

        $capsules = [];
        foreach ($capsuleRows as $row) {
            $capsules[] = $this->hydrateCapsule($row);
        }

        return $capsules;
    }

    public function findById(int $id): ?Capsule
    {
        $query = $this->pdo->prepare(self::SELECT_CAPSULE . ' WHERE c.id_capsule = :id');
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();

        $row = $query->fetch();
        return $row === false ? null : $this->hydrateCapsule($row);
    }

    public function findThemes(): array
    {
        return $this->pdo
            ->query('SELECT id_theme, nom_theme FROM theme ORDER BY id_theme')
            ->fetchAll();
    }

    public function createCapsule(Capsule $capsule): void
    {
        $sql = 'INSERT INTO capsule (titre, message, auteur, date_creation, date_ouverture, destinataire, id_theme)
                VALUES (:titre, :message, :auteur, :date_creation, :date_ouverture, :destinataire, :id_theme)';
        $query = $this->pdo->prepare($sql);
        $query->bindValue(':titre', $capsule->getTitre(), PDO::PARAM_STR);
        $query->bindValue(':message', $capsule->getMessage(), PDO::PARAM_STR);
        $query->bindValue(':auteur', $capsule->getAuteur(), PDO::PARAM_STR);
        $query->bindValue(':date_creation', $capsule->getDateCreation(), PDO::PARAM_STR);
        $query->bindValue(':date_ouverture', $capsule->getDateOuverture(), PDO::PARAM_STR);
        $query->bindValue(':destinataire', $capsule->getDestinataire(), PDO::PARAM_STR);
        $query->bindValue(':id_theme', $capsule->getIdTheme(), PDO::PARAM_INT);
        $query->execute();
    }

    private function hydrateCapsule(array $row): Capsule
    {
        $capsule = new Capsule();
        $capsule->setId((int) $row['id_capsule']);
        $capsule->setTitre($row['titre']);
        $capsule->setMessage($row['message']);
        $capsule->setAuteur($row['auteur']);
        $capsule->setDateCreation($row['date_creation']);
        $capsule->setDateOuverture($row['date_ouverture']);
        $capsule->setDestinataire($row['destinataire']);
        $capsule->setIdTheme((int) $row['id_theme']);
        $capsule->setNomTheme($row['nom_theme']);

        return $capsule;
    }

    public function isOpen(Capsule $capsule): bool
    {
        // une capsule s'ouvre le jour de sa date d'ouverture
        return new \DateTimeImmutable($capsule->getDateOuverture()) <= new \DateTimeImmutable('today');
    }

    public function getTempsRestant(Capsule $capsule): string
    {
        $diff = (new \DateTimeImmutable('today'))->diff(new \DateTimeImmutable($capsule->getDateOuverture()));

        if ($diff->y > 0) {
            return 'dans ' . $diff->y . ($diff->y > 1 ? ' ans' : ' an');
        }
        if ($diff->m > 0) {
            return 'dans ' . $diff->m . ' mois';
        }
        if ($diff->days === 1) {
            return 'demain';
        }
        return 'dans ' . $diff->days . ' jours';
    }

    public function ThemeClass(Capsule $capsule): string
    {
        return match ($capsule->getNomTheme()) {
            'Objectif' => 'objectif',
            'Humour'   => 'humour',
            'Défi'     => 'defi',
            default    => 'souvenir',
        };
    }
}
