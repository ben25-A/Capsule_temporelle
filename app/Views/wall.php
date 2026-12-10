<main class="wall">
    <section class="wall__intro">
        <h1 class="wall__title">Le mur des capsules</h1>
        <p class="wall__subtitle">Certaines attendent leur date d'ouverture, d'autres ont déjà livré leur message.</p>
    </section>

    <?php if ($created): ?>
        <p class="wall__success" role="status">Votre capsule a bien été créée.</p>
    <?php endif; ?>

    <form class="wall__filters" method="get" action="index.php">
        <input type="hidden" name="url" value="mur">
        <div class="wall__filter">
            <label for="filter-status">État de la capsule</label>
            <select id="filter-status" name="status">
                <option value="all" <?= $selectedStatus === 'all' ? 'selected' : '' ?>>Toutes</option>
                <option value="opened" <?= $selectedStatus === 'opened' ? 'selected' : '' ?>>Ouvertes</option>
                <option value="sealed" <?= $selectedStatus === 'sealed' ? 'selected' : '' ?>>Scellées</option>
            </select>
        </div>
        <div class="wall__filter">
            <label for="filter-theme">Thème</label>
            <select id="filter-theme" name="theme">
                <option value="all" <?= $selectedTheme === 'all' ? 'selected' : '' ?>>Tous les thèmes</option>
                <option value="souvenir" <?= $selectedTheme === 'souvenir' ? 'selected' : '' ?>>Souvenir</option>
                <option value="objectif" <?= $selectedTheme === 'objectif' ? 'selected' : '' ?>>Objectif</option>
                <option value="humour" <?= $selectedTheme === 'humour' ? 'selected' : '' ?>>Humour</option>
                <option value="defi" <?= $selectedTheme === 'defi' ? 'selected' : '' ?>>Défi</option>
            </select>
        </div>
        <button type="submit">Filtrer</button>
    </form>

    <?php if ($capsules === []): ?>
        <p class="wall__empty">Aucune capsule ne correspond à ces filtres.</p>
    <?php endif; ?>

    <section class="wall__list">
    <?php foreach ($capsules as $capsule):
        $ouverte = $capsule->isOpen();
        $theme   = $capsule->getThemeClass();
    ?>
        <article class="capsule capsule--<?= $ouverte ? 'opened' : 'sealed' ?> capsule--<?= $theme ?>"
                    data-theme="<?= $theme ?>"
                    data-open-date="<?= htmlspecialchars($capsule->getDateOuverture()) ?>">
            <header class="capsule__header">
                <p class="capsule__status"><?= $ouverte ? '🔓 Ouverte' : '🔒 Scellée' ?></p>
                <p class="capsule__theme">
                    <span aria-hidden="true"><?= htmlspecialchars($capsule->getNomTheme()) ?></span>
                </p>
            </header>

            <h2 class="capsule__title">
                <a href="index.php?url=capsule&id=<?= $capsule->getId() ?>"><?= htmlspecialchars($capsule->getTitre()) ?></a>
            </h2>
            <p class="capsule__author">De <strong><?= htmlspecialchars($capsule->getAuteur()) ?></strong></p>
            <p class="capsule__recipient">Pour <strong><?= htmlspecialchars($capsule->getDestinataire()) ?></strong></p>

            <?php if ($ouverte): ?>
                <p class="capsule__message"><?= nl2br(htmlspecialchars($capsule->getMessage())) ?></p>
            <?php endif; ?>

            <footer class="capsule__footer">
                <?php if (!$ouverte): ?>
                    <p class="capsule__countdown">Ouvre <strong><?= $capsule->getTempsRestant() ?></strong></p>
                <?php endif; ?>
                <p class="capsule__dates">
                    Créée le <?= date('d/m/Y', strtotime($capsule->getDateCreation())) ?>
                    · Ouverture le <?= date('d/m/Y', strtotime($capsule->getDateOuverture())) ?>
                </p>
            </footer>
        </article>
    <?php endforeach; ?>
    </section>
</main>