<?php ob_start() ?>

<article class="capsule-card capsule-card--theme-souvenir">
    <div class="capsule-card__top">
        <span class="theme-chip theme-chip--souvenir">Souvenir</span>
        <span class="capsule-card__state">Scellée</span>
    </div>
    <h1>Pour tes 30 ans</h1>
    <p>De <strong>Soen</strong> pour <strong>Hugo</strong></p>
    <p class="capsule-card__open">S'ouvre dans <strong>95 j 06 h 12 min</strong></p>
</article>

<article class="capsule-card capsule-card--theme-souvenir capsule-card--open">
    <p class="capsule-card__letter">Marc, il y a un an jour pour jour, on montait 42 cartons au cinquième sans ascenseur. Le canapé est resté coincé dans l'escalier pendant une heure, et on a mangé des pâtes assis par terre parce que la table n'arrivait que le lundi. Si tu lis ça, c'est qu'on a tenu une année entière dans ces 38 m². J'espère qu'on rit encore de l'histoire du canapé. Julie</p>
    <div class="capsule-card__top">
        <span class="theme-chip theme-chip--souvenir">Souvenir</span>
        <span class="capsule-card__state">Ouverte</span>
    </div>
    <h2>Notre premier appart</h2>
    <p>De <strong>Julie</strong> pour <strong>Marc</strong></p>
    <p class="capsule-card__open">Scellée le <strong>15 nov. 2025</strong></p>
</article>

<a href="wall" class="btn btn--ghost">Retour au mur</a>

<?php
render('default', true, [
	'title' => 'Capsule',
	'css' => 'pages/capsule',
	'content' => ob_get_clean(),
]);
