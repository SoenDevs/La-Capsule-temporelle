<?php

$cap = new Models\Capsule();

$capsule = false;
$open = false;
$theme = '';

try {
    $cap->setId($_GET['id'] ?? '');
    $capsule = $cap->getById();
} catch (Exception $e) {
    $capsule = false;
}
if ($capsule){
    $open = isOpen($capsule['date_ouverture']);
    $theme = strtr(mb_strtolower($capsule['nom_theme']), ['é' => 'e']);
}

render("capsule", false, [
    'capsule' => $capsule,
    'open' => $open,
    'theme' => $theme,
]);