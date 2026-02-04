<?php
$fichier = __DIR__ . "/../Data/tasks.json";

if (!file_exists($fichier)) {
    die("Fichier tasks.json introuvable");
}

$json = file_get_contents($fichier);
$taches = json_decode($json, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    die("Erreur JSON : " . json_last_error_msg());
}

// Récupérer la tâche à modifier
$tache_a_modifier = null;
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    foreach ($taches as $t) {
        if ($t['id'] == $id) {
            $tache_a_modifier = $t;
            break;
        }
    }
}

if (!$tache_a_modifier) {
    die("Tâche introuvable !");
}

?>
<!-- Bootstrap JS + Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-XU+vWOf4gU01GcjvXyJZbH7cQkPTUjqIFsM3o33B5g7FDR8Cw5yVj0JyX1zR3p3s" crossorigin="anonymous"></script>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Modifier la tâche</h5>
                </div>
                <div class="card-body">
                    <form action="../traitements/action.php?action=modifier" method="post">
                        <input type="hidden" name="id" value="<?= $tache_a_modifier['id'] ?>">

                        <div class="mb-3">
                            <label class="form-label fw-bold">Titre :</label>
                            <input type="text" name="titre" class="form-control" value="<?= htmlspecialchars($tache_a_modifier['titre']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Responsable :</label>
                            <input type="text" name="responsable" class="form-control" value="<?= htmlspecialchars($tache_a_modifier['responsable']) ?>" required>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Statut :</label>
                                <select name="statut" class="form-select" required>
                                    <option value="en cours" <?= $tache_a_modifier['statut'] == 'en cours' ? 'selected' : '' ?>>En cours</option>
                                    <option value="terminée" <?= $tache_a_modifier['statut'] == 'terminée' ? 'selected' : '' ?>>Terminée</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Priorité :</label>
                                <select name="priorite" class="form-select" required>
                                    <option value="faible" <?= $tache_a_modifier['priorite'] == 'faible' ? 'selected' : '' ?>>Faible</option>
                                    <option value="moyenne" <?= $tache_a_modifier['priorite'] == 'moyenne' ? 'selected' : '' ?>>Moyenne</option>
                                    <option value="élevée" <?= $tache_a_modifier['priorite'] == 'élevée' ? 'selected' : '' ?>>Élevée</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Date limite :</label>
                            <input type="date" name="date_limite" class="form-control" value="<?= htmlspecialchars($tache_a_modifier['date_limite']) ?>" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="indexTaches.php" class="btn btn-secondary">Annuler</a>
                            <button type="submit" class="btn btn-success">Modifier</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>