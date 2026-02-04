<?php
include_once __DIR__ . "/../includes/header.php";
include_once __DIR__ . "/../includes/navbar.php";
include_once __DIR__ . "/../includes/sidebar.php";

$fichier = __DIR__ . "/../Data/tasks.json";

if (!file_exists($fichier)) {
    die("Fichier tasks.json introuvable");
}

$json = file_get_contents($fichier);
$taches = json_decode($json, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    die("Erreur JSON : " . json_last_error_msg());
}

// Compter les tâches
$total = count($taches);
$terminees = 0;
$encours = 0;

foreach ($taches as $t) {
    if ($t['statut'] === 'terminée') {
        $terminees++;
    } else {
        $encours++;
    }
}

$pourcentage_terminees = $total > 0 ? round(($terminees / $total) * 100) : 0;
$pourcentage_encours = $total > 0 ? round(($encours / $total) * 100) : 0;
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">
    <div class="row mb-4">
        <!-- Total -->
        <div class="col-md-4 mb-3">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <h5>Total des tâches</h5>
                    <h2><?= $total ?></h2>
                </div>
            </div>
        </div>
        <!-- Terminées -->
        <div class="col-md-4 mb-3">
            <div class="card bg-success text-white shadow">
                <div class="card-body">
                    <h5>Tâches terminées</h5>
                    <h2><?= $terminees ?> (<?= $pourcentage_terminees ?>%)</h2>
                </div>
            </div>
        </div>
        <!-- En cours -->
        <div class="col-md-4 mb-3">
            <div class="card bg-warning text-white shadow">
                <div class="card-body">
                    <h5>En cours</h5>
                    <h2><?= $encours ?> (<?= $pourcentage_encours ?>%)</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Tableau simple -->
    <div class="card shadow">
        <div class="card-header">
            <h5>Liste des tâches</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Responsable</th>
                        <th>Statut</th>
                        <th>Priorité</th>
                        <th>Date limite</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($taches as $t): ?>
                        <tr>
                            <td><?= htmlspecialchars($t['titre']) ?></td>
                            <td><?= htmlspecialchars($t['responsable']) ?></td>
                            <td><?= htmlspecialchars($t['statut']) ?></td>
                            <td><?= htmlspecialchars($t['priorite']) ?></td>
                            <td><?= htmlspecialchars($t['date_limite']) ?></td>
                        </tr>
                    <?php endforeach; ?> 
                    <?php if (empty($taches)): ?>
                        <tr>
                            <td colspan="5" class="text-center">Aucune tâche disponible</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
