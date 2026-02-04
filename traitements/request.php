<?php

function cheminFichier() {
    return __DIR__ . "/../Data/tasks.json";
}

/* ------------------- LIRE LES TÂCHES ------------------- */
function chargerTaches() {
    $fichier = cheminFichier();

    if (!file_exists($fichier)) {
        die("Fichier tasks.json introuvable");
    }

    $json = file_get_contents($fichier);
    $taches = json_decode($json, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        die("Erreur JSON : " . json_last_error_msg());
    }

    return $taches;
}

/* ------------------- SAUVEGARDER ------------------- */
function sauvegarderTaches($taches) {
    file_put_contents(cheminFichier(), json_encode($taches, JSON_PRETTY_PRINT));
}

/* ------------------- TROUVER PAR ID ------------------- */
function trouverTacheParId($id) {
    $taches = chargerTaches();

    foreach ($taches as $t) {
        if ($t['id'] == $id) {
            return $t;
        }
    }
    return null;
}

/* ------------------- AJOUTER ------------------- */
function ajouterTache($data) {
    $taches = chargerTaches();

    $nouvelleTache = [
        'id' => uniqid(),
        'titre' => $data['titre'],
        'description' => $data['description'],
        'priorite' => $data['priorite'],
        'statut' => $data['statut'],
        'date_creation' => $data['date_creation'],
        'date_limite' => $data['date_limite'],
        'responsable' => $data['responsable']
    ];

    $taches[] = $nouvelleTache;
    sauvegarderTaches($taches);
}

/* ------------------- MODIFIER ------------------- */
function modifierTache($id, $data) {
    $taches = chargerTaches(); // On récupère toutes les tâches

    foreach ($taches as &$t) {  // On parcourt les tâches
        if ($t['id'] == $id) {  // On trouve la tâche à modifier
            $t = array_merge($t, $data); // On met à jour uniquement les champs fournis
            break;
        }
    }

    sauvegarderTaches($taches); // On réécrit le fichier JSON
}


/* ------------------- SUPPRIMER ------------------- */

// Supprimer une tâche
function supprimerTache($id) {
    $taches = chargerTaches();
    $taches = array_filter($taches, fn($t) => $t['id'] != $id);
    sauvegarderTaches($taches);
}