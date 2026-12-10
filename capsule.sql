-- Active: 1775204244496@@127.0.0.1@3306@capsule_temporelle
DROP DATABASE IF EXISTS capsule_temporelle;

CREATE DATABASE capsule_temporelle CHARACTER SET utf8mb4;

USE capsule_temporelle;

CREATE TABLE theme (
    id_theme INT AUTO_INCREMENT PRIMARY KEY,
    nom_theme VARCHAR(30) NOT NULL,
    CONSTRAINT uq_theme_nom UNIQUE (nom_theme)
) ENGINE = InnoDB;

CREATE TABLE capsule (
    id_capsule INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    auteur VARCHAR(50) NOT NULL,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_ouverture DATE NOT NULL,
    destinataire VARCHAR(50) NOT NULL,
    id_theme INT NOT NULL,
    CONSTRAINT fk_capsule_theme FOREIGN KEY (id_theme) REFERENCES theme (id_theme) ON DELETE RESTRICT
) ENGINE = InnoDB;

INSERT INTO
    theme (nom_theme)
VALUES ('Souvenir'),
    ('Objectif'),
    ('Humour'),
    ('Défi');

INSERT INTO
    capsule (
        titre,
        message,
        auteur,
        date_creation,
        date_ouverture,
        destinataire,
        id_theme
    )
VALUES (
        'Notre été à Biarritz',
        'Un an déjà ! Je voulais garder la trace de ce week-end : les glaces trop grosses, le coucher de soleil sur la Grande Plage et ton fou rire quand j''ai perdu mes tongs dans l''eau. Merci pour ce moment.',
        'Léa',
        '2025-08-12 00:00:00',
        '2026-08-12',
        'Maman',
        1
    ),
    (
        'La dernière soirée de L2',
        '',
        'Tom',
        '2026-06-20 00:00:00',
        '2031-06-20',
        'Sarah',
        1
    ),
    (
        'Marathon de Paris',
        '',
        'Camille',
        '2026-12-02 00:00:00',
        '2027-04-12',
        'Julien',
        2
    ),
    (
        'Le pari du siècle',
        'Tu m''avais dit que tu tiendrais 10 mois sans commander de kebab. Je te laisse vérifier ton historique de commandes. Tu me dois un resto.',
        'Max',
        '2026-01-01 00:00:00',
        '2026-11-01',
        'Karim',
        3
    ),
    (
        'Preuve que j''avais raison',
        '',
        'Inès',
        '2026-11-24 00:00:00',
        '2026-12-25',
        'Papa',
        3
    ),
    (
        '30 jours sans réseaux',
        'Défi relevé ? Chaque personne qui a craqué avant le 30 octobre paie les croissants. Je surveille vos stats d''écran.',
        'Nina',
        '2026-10-01 00:00:00',
        '2026-12-01',
        'Les colocs',
        4
    ),
    (
        'Cuisiner sans recette',
        '',
        'Hugo',
        '2026-12-05 00:00:00',
        '2027-03-05',
        'Emma',
        4
    );