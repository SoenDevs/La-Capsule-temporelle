<?php ob_start() ?>

<h1>Sceller une capsule</h1>
<p class="lead">Une fois scellée, personne ne pourra lire le message avant la date choisie.</p>

<?= !empty($error['global']) ? '<p style="color: tomato;">'.$error['global'].'</p>' : ""; ?>

<?= ($_GET['success'] ?? 0) == 1 ? '<p style="color: #00c254;">Capsule bien enregistrée !</p>' : '' ?>
<form class="form" method="post">
    <?= !empty($error['auteur']) ? '<p style="color: tomato;">'.$error['auteur'].'</p>' : ""; ?>
    <label class="form__field">Votre prénom ou pseudo <input type="text" name="auteur" value="<?= htmlspecialchars($_POST['auteur'] ?? '') ?>" required></label>
    <?= !empty($error['destinataire']) ? '<p style="color: tomato;">'.$error['destinataire'].'</p>' : ""; ?>
    <label class="form__field">Destinataire <input type="text" name="destinataire" value="<?= htmlspecialchars($_POST['destinataire'] ?? '') ?>" required></label>
    <?= !empty($error['titre']) ? '<p style="color: tomato;">'.$error['titre'].'</p>' : ""; ?>
    <label class="form__field">Titre <input type="text" name="titre" value="<?= htmlspecialchars($_POST['titre'] ?? '') ?>" required></label>

    <fieldset>
        <?= !empty($error['id_theme']) ? '<p style="color: tomato;">'.$error['id_theme'].'</p>' : ""; ?>
        <legend>Thème</legend>
        <?php foreach($themes as $theme) { ?>
            <label class="theme-chip theme-chip--<?= strtr(mb_strtolower($theme['nom_theme']), ['é' => 'e']) ?>">
                <input type="radio" name="id_theme" value="<?= $theme['id_theme'] ?>"<?= ($_POST['id_theme'] ?? '') == $theme['id_theme'] ? ' checked' : '' ?> required><?= $theme['nom_theme'] ?></label>
        <?php } ?>
    </fieldset>

    <?= !empty($error['message']) ? '<p style="color: tomato;">'.$error['message'].'</p>' : ""; ?>
    <label class="form__field">Message <textarea name="message" rows="6" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea></label>
    <?= !empty($error['date_ouverture']) ? '<p style="color: tomato;">'.$error['date_ouverture'].'</p>' : ""; ?>
    <label class="form__field">Date d'ouverture <input type="date" name="date_ouverture" value="<?= htmlspecialchars($_POST['date_ouverture'] ?? '') ?>" required></label>

    <button type="submit" class="btn btn--primary">Sceller la capsule</button>
</form>

<?php
render('default', true, [
	'title' => 'Sceller une capsule',
	'css' => 'pages/form',
	'content' => ob_get_clean(),
]);
