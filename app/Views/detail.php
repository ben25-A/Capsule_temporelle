<?php
$ouverte = $capsule->isOpen();
$theme = $capsule->getThemeClass();
?>

<main class="detail">
    <p class="detail__back">
        <a href="index.php?url=mur">← Retour au mur</a>
    </p>

    <article class="capsule capsule--detail capsule--<?= $ouverte ? 'opened' : 'sealed' ?> capsule--<?= $theme ?>">
        <header class="capsule__header">
            <p class="capsule__status"><?= $ouverte ? '🔓 Ouverte' : '🔒 Scellée' ?></p>
        </header>

        <h1 class="capsule__title"><?= htmlspecialchars($capsule->getTitre()) ?></h1>

        <dl class="capsule__infos">
            <div class="capsule__info">
                <dt>Auteur</dt>
                <dd><?= htmlspecialchars($capsule->getAuteur()) ?></dd>
            </div>
            <div class="capsule__info">
                <dt>Destinataire</dt>
                <dd><?= htmlspecialchars($capsule->getDestinataire()) ?></dd>
            </div>
            <div class="capsule__info">
                <dt>Créée le</dt>
                <dd><?= date('d/m/Y', strtotime($capsule->getDateCreation())) ?></dd>
            </div>
            <div class="capsule__info">
                <dt><?= $ouverte ? 'Ouverte le' : "S'ouvrira le" ?></dt>
                <dd><?= date('d/m/Y', strtotime($capsule->getDateOuverture())) ?></dd>
            </div>
        </dl>

        <?php if ($ouverte): ?>
            <section class="capsule__body">
                <h2 class="capsule__body-title">Le message</h2>
                <p class="capsule__message"><?= nl2br(htmlspecialchars($capsule->getMessage())) ?></p>
            </section>
        <?php else: ?>
            <section class="capsule__body capsule__body--locked">
                <h2 class="capsule__body-title">Message verrouillé</h2>
                <p class="capsule__countdown">Ouvre <strong><?= $capsule->getTempsRestant() ?></strong></p>
            </section>
        <?php endif; ?>
    </article>
</main>
