<?php

$error = [];

$cap = new Models\Capsule();
$thm = new Models\Theme();

if (!empty($_POST)){
    try {
        $cap->setAuteur($_POST['auteur'] ?? '');
    }catch(Exception $e){
        $error['auteur'] = $e->getMessage();
    }
    try {
        $cap->setDestinataire($_POST['destinataire'] ?? '');
    }catch(Exception $e){
        $error['destinataire'] = $e->getMessage();
    }
    try {
        $cap->setTitre($_POST['titre'] ?? '');
    }catch(Exception $e){
        $error['titre'] = $e->getMessage();
    }
    try {
        $cap->setIdTheme($_POST['id_theme'] ?? '');
    }catch(Exception $e){
        $error['id_theme'] = $e->getMessage();
    }
    try {
        $cap->setMessage($_POST['message'] ?? '');
    }catch(Exception $e){
        $error['message'] = $e->getMessage();
    }
    try {
        $cap->setDateOuverture($_POST['date_ouverture'] ?? '');
    }catch(Exception $e){
        $error['date_ouverture'] = $e->getMessage();
    }

    if (empty($error)){
        try {
            $cap->add();
            redirectTo("form?success=1");
            exit;
        }catch(Exception $e){
            $error['global'] = $e->getMessage();
        }
    }
}

render("form", false, [
    'themes' => $thm->getAll(),
    'error' => $error,
]);