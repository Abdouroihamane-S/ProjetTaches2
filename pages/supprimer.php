<?php
// Inclure les fonctions qui gèrent les tâches
include_once __DIR__ . "/../traitements/request.php"; // là où tu as supprimerTache() et chargerTaches()

// Vérifier si l'ID est présent dans l'URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID de tâche manquant.");
}

$id = $_GET['id'];

// Supprimer la tâche
supprimerTache($id);

// Rediriger vers la liste des tâches
header("Location: indexTaches.php");
exit;
?>
