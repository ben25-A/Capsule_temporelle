<?php
declare(strict_types=1);
namespace App\Models;

class Capsule
{
    private int $id;
    private string $titre;
    private string $message;
    private string $auteur;
    private string $dateCreation;
    private string $dateOuverture;
    private string $destinataire;
    private int $idTheme;
    private string $nomTheme;

    public function isOpen(): bool
    {
        return new \DateTimeImmutable($this->dateOuverture) <= new \DateTimeImmutable('today');
    }

    public function getTempsRestant(): string
    {
        $aujourdhui = new \DateTimeImmutable('today');
        $ouverture = new \DateTimeImmutable($this->dateOuverture);
        $diff = $aujourdhui->diff($ouverture);

        if ($diff->invert === 1) {
            return 'aujourd\'hui';
        }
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

    public function getThemeClass(): string
    {
        return match ($this->nomTheme) {
            'Objectif' => 'objectif',
            'Humour' => 'humour',
            'Défi' => 'defi',
            default => 'souvenir',
        };
    }

    /**
     * Get the value of id
     */ 
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set the value of id
     *
     * @return  self
     */ 
    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }

    /**
     * Get the value of titre
     */ 
    public function getTitre()
    {
        return $this->titre;
    }

    /**
     * Set the value of titre
     *
     * @return  self
     */ 
    public function setTitre($titre)
    {
        $this->titre = $titre;

        return $this;
    }

    /**
     * Get the value of message
     */ 
    public function getMessage()
    {
        return $this->message;
    }

    /**
     * Set the value of message
     *
     * @return  self
     */ 
    public function setMessage($message)
    {
        $this->message = $message;

        return $this;
    }

    /**
     * Get the value of auteur
     */ 
    public function getAuteur()
    {
        return $this->auteur;
    }

    /**
     * Set the value of auteur
     *
     * @return  self
     */ 
    public function setAuteur($auteur)
    {
        $this->auteur = $auteur;

        return $this;
    }

    /**
     * Get the value of dateCreation
     */ 
    public function getDateCreation()
    {
        return $this->dateCreation;
    }

    /**
     * Set the value of dateCreation
     *
     * @return  self
     */ 
    public function setDateCreation($dateCreation)
    {
        $this->dateCreation = $dateCreation;

        return $this;
    }

    /**
     * Get the value of dateOuverture
     */ 
    public function getDateOuverture()
    {
        return $this->dateOuverture;
    }

    /**
     * Set the value of dateOuverture
     *
     * @return  self
     */ 
    public function setDateOuverture($dateOuverture)
    {
        $this->dateOuverture = $dateOuverture;

        return $this;
    }

    /**
     * Get the value of destinataire
     */ 
    public function getDestinataire()
    {
        return $this->destinataire;
    }

    /**
     * Set the value of destinataire
     *
     * @return  self
     */ 
    public function setDestinataire($destinataire)
    {
        $this->destinataire = $destinataire;

        return $this;
    }

    public function getIdTheme()
    {
        return $this->idTheme;
    }

    public function setIdTheme($idTheme)
    {
        $this->idTheme = $idTheme;

        return $this;
    }

    public function getNomTheme()
    {
        return $this->nomTheme;
    }

    public function setNomTheme($nomTheme)
    {
        $this->nomTheme = $nomTheme;

        return $this;
    }
}