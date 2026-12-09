# La Capsule temporelle : Jour 1, l'intégration
## Partie 1 : Le concept
La Capsule temporelle est un site où chacun écrit un message à une personne, que celle-ci ne
pourra lire qu'à une date choisie par l'auteur. Tant que la date d'ouverture n'est pas arrivée, la
capsule reste fermée. Le destinataire voit seulement son extérieur et le temps qu'il reste avant
de pouvoir l'ouvrir.
Une capsule contient un titre, un message, un auteur (prénom ou pseudo), un destinataire (la
personne à qui le message est adressé), un thème (souvenir, objectif, humour ou défi), une
date de création et une date d'ouverture.
Aujourd'hui, vous construisez l'interface statique du site. Demain, vous la rendrez dynamique.

## Partie 2 : Les pages
L'accueil présente le concept en quelques secondes et donne envie de sceller sa propre
capsule.
Le mur affiche toutes les capsules. On doit voir au premier coup d'œil si une capsule est
scellée ou ouverte. Une capsule scellée montre son titre, son auteur, son destinataire, son
thème et le temps restant, mais pas son message. Une capsule ouverte montre son message.
Le détail est la page d'une capsule, dans ses deux états : scellée et ouverte.
Le formulaire permet de sceller une capsule. Il contient tous les champs nécessaires.

## Partie 3 : Les contraintes
Le site est écrit en HTML sémantique et en SCSS, sans framework CSS. Pensez mobile first,
puis adaptez aux écrans plus grands. Le thème d'une capsule doit se voir visuellement, avec
une couleur, une icône ou un style.
Les données sont fictives et écrites en dur dans le HTML. Prévoyez au moins 6 capsules,
scellées et ouvertes, avec des destinataires différents et tous les thèmes. Demain, ces parties
deviendront dynamiques : nommez vos classes en conséquence.

## À rendre
Les 4 pages responsives, les sources SCSS et le CSS compilé, dans un dépôt GitHub.
Le site doit être déployé sur GitHub Pages ou sur Vercel : rendez le lien du site et celui du
dépôt.
