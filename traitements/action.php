<?php

require_once __DIR__ . "/request.php";

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'ajout':
        if (!empty($_POST)) ajouterTache($_POST);
        break;
    case 'modifier':
        if (!empty($_POST['id'])) modifierTache($_POST['id'], $_POST);
        break;
    case 'supprimer':
        if (!empty($_GET['id'])) supprimerTache($_GET['id']);
        break;
    default:
        die("Action non valide !");
}

header("Location: ../pages/indexTaches.php");
exit();