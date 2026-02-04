<?php
// Récupération du fichier JSON pour éventuellement compter ou pré-remplir
$fichier = __DIR__ . "/../Data/tasks.json";
$taches = file_exists($fichier) ? json_decode(file_get_contents($fichier), true) : [];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une tâche</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Nouvelle tâche</h5>
                </div>
                <div class="card-body">
                    <form action="../traitements/action.php?action=ajout" method="post">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Titre :</label>
                            <input type="text" name="titre" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Responsable :</label>
                            <input type="text" name="responsable" class="form-control" required>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Statut :</label>
                                <select name="statut" class="form-select" required>
                                    <option value="en cours">En cours</option>
                                    <option value="terminée">Terminée</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Priorité :</label>
                                <select name="priorite" class="form-select" required>
                                    <option value="faible">Faible</option>
                                    <option value="moyenne">Moyenne</option>
                                    <option value="élevée">Élevée</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Date limite :</label>
                            <input type="date" name="date_limite" class="form-control" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="indexTaches.php" class="btn btn-secondary">Annuler</a>
                            <button type="submit" class="btn btn-success">Ajouter</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
