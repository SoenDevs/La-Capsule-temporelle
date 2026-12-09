<?php ob_start() ?>

<div class="intro">
    <h1>Le mur des capsules</h1>
    <p class="lead">Toutes les capsules, ouvertes ou non.</p>
</div>

<a href="capsule?id=" class="capsule-card capsule-card--theme-souvenir">
    <div class="capsule-card__top">
        <span class="theme-chip theme-chip--souvenir">Souvenir</span>
        <span class="capsule-card__state">Scellée</span>
    </div>
    <h2>Pour tes 30 ans</h2>
    <p>De <strong>Soen</strong> pour <strong>Hugo</strong></p>
    <p class="capsule-card__open">S'ouvre dans <strong>95 j 06 h 12 min</strong></p>
</a>

<a href="capsule?id=" class="capsule-card capsule-card--theme-humour capsule-card--open">
    <p class="capsule-card__letter">Tu avais juré que l'appareil à raclette était « décoratif ». Il est toujours dans ton placard. Toujours dans son carton. On en reparle à la prochaine soirée ?</p>
    <div class="capsule-card__top">
        <span class="theme-chip theme-chip--humour">Humour</span>
        <span class="capsule-card__state">Ouverte</span>
    </div>
    <h2>Le raclette-gate</h2>
    <p>De <strong>Tom</strong> pour <strong>Inès</strong></p>
    <p class="capsule-card__open">Scellée le <strong>2 déc. 2025</strong></p>
</a>

<a href="capsule?id=" class="capsule-card capsule-card--theme-defi">
    <div class="capsule-card__top">
        <span class="theme-chip theme-chip--defi">Défi</span>
        <span class="capsule-card__state">Scellée</span>
    </div>
    <h2>30 jours sans écran</h2>
    <p>De <strong>Maëlle</strong> pour <strong>Sacha</strong></p>
    <p class="capsule-card__open">S'ouvre dans <strong>12 j 04 h 30 min</strong></p>
</a>

<a href="capsule?id=" class="capsule-card capsule-card--theme-souvenir capsule-card--open">
    <p class="capsule-card__letter">Il y a un an jour pour jour, on montait 42 cartons au cinquième sans ascenseur. Le canapé est resté coincé dans l'escalier pendant une heure.</p>
    <div class="capsule-card__top">
        <span class="theme-chip theme-chip--souvenir">Souvenir</span>
        <span class="capsule-card__state">Ouverte</span>
    </div>
    <h2>Notre premier appart</h2>
    <p>De <strong>Julie</strong> pour <strong>Marc</strong></p>
    <p class="capsule-card__open">Scellée le <strong>15 nov. 2025</strong></p>
</a>

<a href="capsule?id=" class="capsule-card capsule-card--theme-objectif">
    <div class="capsule-card__top">
        <span class="theme-chip theme-chip--objectif">Objectif</span>
        <span class="capsule-card__state">Scellée</span>
    </div>
    <h2>Le marathon, enfin</h2>
    <p>De <strong>Karim</strong> pour <strong>Karim</strong></p>
    <p class="capsule-card__open">S'ouvre dans <strong>266 j 10 h 05 min</strong></p>
</a>

<a href="capsule?id=" class="capsule-card capsule-card--theme-humour">
    <div class="capsule-card__top">
        <span class="theme-chip theme-chip--humour">Humour</span>
        <span class="capsule-card__state">Scellée</span>
    </div>
    <h2>La prédiction du siècle</h2>
    <p>De <strong>Paul</strong> pour <strong>Camille</strong></p>
    <p class="capsule-card__open">S'ouvre dans <strong>551 j 02 h 40 min</strong></p>
</a>

<a href="capsule?id=" class="capsule-card capsule-card--theme-objectif capsule-card--open">
    <p class="capsule-card__letter">Alors, ce voyage ? Si tu commandes encore en montrant la carte du doigt, on en reparle.</p>
    <div class="capsule-card__top">
        <span class="theme-chip theme-chip--objectif">Objectif</span>
        <span class="capsule-card__state">Ouverte</span>
    </div>
    <h2>Parler japonais à Kyoto</h2>
    <p>De <strong>Nora</strong> pour <strong>Nora</strong></p>
    <p class="capsule-card__open">Scellée le <strong>1 juin 2026</strong></p>
</a>

<a href="capsule?id=" class="capsule-card capsule-card--theme-defi capsule-card--open">
    <p class="capsule-card__letter">Pari tenu : rendez-vous au pied du Ventoux en juillet. Le perdant paie les crêpes, et pas qu'une.</p>
    <div class="capsule-card__top">
        <span class="theme-chip theme-chip--defi">Défi</span>
        <span class="capsule-card__state">Ouverte</span>
    </div>
    <h2>Le Ventoux à vélo</h2>
    <p>De <strong>Yanis</strong> pour <strong>Lucas</strong></p>
    <p class="capsule-card__open">Scellée le <strong>20 nov. 2025</strong></p>
</a>

<?php
render('default', true, [
	'title' => 'Le mur',
	'css' => 'pages/wall',
	'content' => ob_get_clean(),
]);
