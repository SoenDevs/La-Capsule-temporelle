<?php ob_start() ?>

<h1>Écrivez aujourd'hui. Ouvrez au bon moment.</h1>
<p class="lead">Laissez un message à quelqu'un et choisissez la date où il pourra le lire. D'ici là, la capsule reste scellée : on ne voit que son extérieur et le temps qu'il reste.</p>

<div class="actions">
    <a href="form" class="btn btn--primary"><img src="assets/icons/lock.svg" alt=""> Sceller ma capsule</a>
    <a href="wall" class="btn btn--ghost">Explorer le mur</a>
</div>

<article class="capsule-card capsule-card--theme-souvenir capsule-card--tilted">
    <div class="capsule-card__top">
        <span class="theme-chip theme-chip--souvenir">Souvenir</span>
        <span class="capsule-card__state">Scellée</span>
    </div>
    <h2>Pour tes 30 ans</h2>
    <p>De <strong>Soen</strong> pour <strong>Hugo</strong></p>
    <p class="capsule-card__open">S'ouvre dans <strong>95 j 06 h 12 min</strong></p>
</article>

<?php
render('default', true, [
	'title' => 'Accueil',
	'css' => 'pages/index',
	'content' => ob_get_clean(),
]);
