<main class="create">
    <section class="create__intro">
        <h1>Créer une capsule temporelle</h1>
        <p>Écrivez votre message et choisissez quand il pourra être découvert.</p>
    </section>

    <?php if ($errors !== []): ?>
        <div class="create__errors" role="alert">
            <ul>
                <?php foreach (array_unique($errors) as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="index.php?url=creer">
        <label for="titre">Titre</label>
        <input
            type="text"
            id="titre"
            name="titre"
            maxlength="100"
            value="<?= htmlspecialchars($formData['titre'], ENT_QUOTES, 'UTF-8') ?>"
            required>

        <label for="auteur">Auteur</label>
        <input
            type="text"
            id="auteur"
            name="auteur"
            maxlength="50"
            value="<?= htmlspecialchars($formData['auteur'], ENT_QUOTES, 'UTF-8') ?>"
            required>

        <label for="destinataire">Destinataire</label>
        <input
            type="text"
            id="destinataire"
            name="destinataire"
            maxlength="50"
            value="<?= htmlspecialchars($formData['destinataire'], ENT_QUOTES, 'UTF-8') ?>"
            required>

        <label for="message">Message</label>
        <textarea id="message" name="message" required><?= htmlspecialchars($formData['message'], ENT_QUOTES, 'UTF-8') ?></textarea>

        <label for="date_ouverture">Date d'ouverture</label>
        <input
            type="date"
            id="date_ouverture"
            name="date_ouverture"
            value="<?= htmlspecialchars($formData['date_ouverture'], ENT_QUOTES, 'UTF-8') ?>"
            required>

        <label for="id_theme">Thème</label>
        <select id="id_theme" name="id_theme" required>
            <option value="">Choisir un thème</option>
            <?php foreach ($themes as $theme): ?>
                <option
                    value="<?= (int) $theme['id_theme'] ?>"
                    <?= $formData['id_theme'] === (string) $theme['id_theme'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($theme['nom_theme'], ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Créer la capsule</button>
    </form>
</main>