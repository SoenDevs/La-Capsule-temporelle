<?php

$cap = new Models\Capsule();

$destinataire = $_GET['destinataire'] ?? '';
$etat = $_GET['etat'] ?? '';

try {
    $cap->setFiltreDestinataire($destinataire);
    $cap->setFiltreEtat($etat);
} catch (Exception $e) {
    $destinataire = '';
    $etat = '';
    $cap->setFiltreDestinataire('');
    $cap->setFiltreEtat('');
}

render('wall', false, [
    'capsules' => $cap->getAll(),
    'destinataires' => $cap->getRecipients(),
    'destinataire' => $destinataire,
    'etat' => $etat,
]);
