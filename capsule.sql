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
        'Mon premier jour de cours',
        'Je ne connais encore personne et j''ai peur de ne pas suivre. Quand tu liras ce message, tu auras sûrement fait des progrès énormes.',
        'Lina',
        DATE_SUB(NOW(), INTERVAL 120 DAY),
        DATE_SUB(CURDATE(), INTERVAL 30 DAY),
        'Camille',
        1
    ),
    (
        'Es-tu devenu développeur ?',
        'Ton objectif était de décrocher un stage en développement web. Dis-moi si tu y es arrivé.',
        'Hugo',
        DATE_SUB(NOW(), INTERVAL 10 DAY),
        DATE_ADD(CURDATE(), INTERVAL 350 DAY),
        'Kévin',
        2
    ),
    (
        'Pari sur le projet de fin d''année',
        'Je parie que notre projet sera le meilleur de la promo. Le perdant paie les croissants.',
        'Emma',
        DATE_SUB(NOW(), INTERVAL 60 DAY),
        DATE_ADD(CURDATE(), INTERVAL 45 DAY),
        'Théo',
        4
    ),
    (
        'La blague du premier semestre',
        'Tu te souviens du jour où le projecteur a affiché les mauvaises diapos ? On en rit encore.',
        'Tom',
        DATE_SUB(NOW(), INTERVAL 200 DAY),
        DATE_SUB(CURDATE(), INTERVAL 100 DAY),
        'Inès',
        3
    ),
    (
        'Merci pour vos cours',
        'Vos cours m''ont donné envie de continuer dans ce métier. Merci d''avoir été patient.',
        'Nina',
        DATE_SUB(NOW(), INTERVAL 90 DAY),
        DATE_SUB(CURDATE(), INTERVAL 1 DAY),
        'Monsieur Lambert',
        1
    ),
    (
        'Ce que j''espère de toi',
        'J''espère que tu auras réalisé ton rêve de voyager avant tes trente ans.',
        'Yanis',
        DATE_SUB(NOW(), INTERVAL 5 DAY),
        DATE_ADD(CURDATE(), INTERVAL 120 DAY),
        'Sarah',
        2
    ),
    (
        'Défi : 30 jours de code',
        'Je te lance un défi : coder une heure par jour pendant 30 jours. As-tu tenu ?',
        'Sara',
        DATE_SUB(NOW(), INTERVAL 20 DAY),
        DATE_ADD(CURDATE(), INTERVAL 10 DAY),
        'Hugo',
        4
    ),
    (
        'Rendez-vous aujourd''hui',
        'Cette capsule s''ouvre aujourd''hui. Bonne lecture et bonne journée !',
        'Max',
        DATE_SUB(NOW(), INTERVAL 50 DAY),
        CURDATE(),
        'Léa',
        3
    );