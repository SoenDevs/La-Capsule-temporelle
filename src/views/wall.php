<?php ob_start() ?>

<div class="intro">
    <h1>Le mur des capsules</h1>
    <p class="lead">Toutes les capsules, ouvertes ou non.</p>
    <form class="filters" method="get">
        <label>Destinataire
            <select name="destinataire">
                <option value="">Tous</option>
                <?php foreach ($destinataires as $d) { ?>
                    <option value="<?= htmlspecialchars($d) ?>"<?= $d === $destinataire ? ' selected' : '' ?>><?= htmlspecialchars($d) ?></option>
                <?php } ?>
            </select>
        </label>
        <label>État
            <select name="etat">
                <option value="">Toutes</option>
                <option value="scellee"<?= $etat === 'scellee' ? ' selected' : '' ?>>Scellées</option>
                <option value="ouverte"<?= $etat === 'ouverte' ? ' selected' : '' ?>>Ouvertes</option>
            </select>
        </label>
        <button type="submit" class="btn btn--primary">Filtrer</button>
    </form>
</div>

<?php if (empty($capsules)) { ?>
    <p class="lead">Aucune capsule ne correspond à ces filtres.</p>
<?php } ?>

<?php foreach ($capsules as $capsule) {
    $open = isOpen($capsule['date_ouverture']);
    $theme = strtr(mb_strtolower($capsule['nom_theme']), ['é' => 'e']);
?>
    <a href="capsule?id=<?= $capsule['id_capsule'] ?>" class="capsule-card capsule-card--theme-<?= $theme ?><?= $open ? ' capsule-card--open' : '' ?>">
        <?php if ($open) { ?>
            <p class="capsule-card__letter"><?= htmlspecialchars(mb_substr($capsule['message'], 0, 49)) ?>...</p>
        <?php } ?>

        <div class="capsule-card__top">
            <span class="theme-chip theme-chip--<?= $theme ?>"><?= $capsule['nom_theme'] ?></span>
            <span class="capsule-card__state"><?= $open ? 'Ouverte' : 'Scellée' ?></span>
        </div>

        <h2><?= htmlspecialchars($capsule['titre']) ?></h2>
        <p>De <strong><?= htmlspecialchars($capsule['auteur']) ?></strong> pour <strong><?= htmlspecialchars($capsule['destinataire']) ?></strong></p>

        <p class="capsule-card__open">
            <?php if ($open) { ?>
                Scellée le <strong><?= date('d/m/Y', strtotime($capsule['date_creation'])) ?></strong>
            <?php } else { ?>
                S'ouvre <strong><?= timeLeft($capsule['date_ouverture']) ?></strong>
            <?php } ?>
        </p>
    </a>
<?php } ?>


<?php
render('default', true, [
	'title' => 'Le mur',
	'css' => 'pages/wall',
	'content' => ob_get_clean(),
]);
