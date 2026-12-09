<?php ob_start() ?>

<h1>Sceller une capsule</h1>
<p class="lead">Une fois scellée, personne ne pourra lire le message avant la date choisie.</p>

<form class="form" method="post">
    <label class="form__field">Votre prénom ou pseudo <input type="text" name="auteur" maxlength="50" required></label>
    <label class="form__field">Destinataire <input type="text" name="destinataire" maxlength="50" required></label>
    <label class="form__field">Titre <input type="text" name="titre" maxlength="100" required></label>

    <fieldset>
        <legend>Thème</legend>
        <label class="theme-chip theme-chip--souvenir"><input type="radio" name="id_theme" value="1" required>Souvenir</label>
        <label class="theme-chip theme-chip--objectif"><input type="radio" name="id_theme" value="2">Objectif</label>
        <label class="theme-chip theme-chip--humour"><input type="radio" name="id_theme" value="3">Humour</label>
        <label class="theme-chip theme-chip--defi"><input type="radio" name="id_theme" value="4">Défi</label>
    </fieldset>

    <label class="form__field">Message <textarea name="message" rows="6" required></textarea></label>
    <label class="form__field">Date d'ouverture <input type="date" name="date_ouverture" required></label>

    <button type="submit" class="btn btn--primary">Sceller la capsule</button>
</form>

<?php
render('default', true, [
	'title' => 'Sceller une capsule',
	'css' => 'pages/form',
	'content' => ob_get_clean(),
]);
