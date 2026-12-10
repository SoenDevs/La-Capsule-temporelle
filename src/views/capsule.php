<?php ob_start() ?>

<?php if($capsule){ ?>
<article class="capsule-card capsule-card--theme-<?= $theme ?><?= $open ? ' capsule-card--open' : '' ?>">
        <?php if ($open) { ?>
            <p class="capsule-card__letter"><?= nl2br(htmlspecialchars($capsule['message'])) ?></p>
        <?php } ?>    
        <div class="capsule-card__top">
            <span class="theme-chip theme-chip--<?= $theme ?>"><?= $capsule['nom_theme'] ?></span>
        <span class="capsule-card__state"><?= $open ? 'Ouverte' : 'Scellée' ?></span>
    </div>
    <h1><?= htmlspecialchars($capsule['titre']) ?></h1>
    <p>De <strong><?= htmlspecialchars($capsule['auteur']) ?></strong> pour <strong><?= htmlspecialchars($capsule['destinataire']) ?></strong></p>
    <p class="capsule-card__open">
        <?php if ($open) { ?>
            Scellée le <strong><?= date('d/m/Y', strtotime($capsule['date_creation'])) ?></strong>
        <?php } else { ?>
            S'ouvre <strong><?= timeLeft($capsule['date_ouverture']) ?></strong>
        <?php } ?>
    </p>
</article>
<?php } else { ?>
    <p style="color:tomato">Aucune capsule trouvée avec l'id <?= htmlspecialchars($_GET['id'] ?? '') ?> !</p>
<?php } ?>
<a href="wall" class="btn btn--ghost">Retour au mur</a>

<?php
render('default', true, [
	'title' => 'Capsule',
	'css' => '',
	'content' => ob_get_clean(),
]);
