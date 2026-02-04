<?php
include_once __DIR__ . "/../includes/header.php";
include_once __DIR__ . "/../includes/navbar.php";
include_once __DIR__ . "/../includes/sidebar.php";

require_once __DIR__ . "/../traitements/request.php";

// Charger toutes les tâches
$taches = chargerTaches();
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #eef2f7, #dbeafe);
}

.task-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    overflow: hidden;
    border-radius: 1rem;
}

.task-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.card-top {
    height: 8px;
    border-top-left-radius: 1rem;
    border-top-right-radius: 1rem;
}

.card-top.success { background: #28a745; }
.card-top.warning { background: #ffc107; }
.card-top.secondary { background: #6c757d; }

.task-title {
    font-size: 1.2rem;
}

.task-badge {
    font-size: 0.85rem;
    font-weight: 600;
}

.new-task-card {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    font-size: 2rem;
    cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.new-task-card:hover {
    transform: scale(1.05);
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
}
</style>

<div class="container-fluid mt-4">
    <h2 class="text-center mb-5 fw-bold display-6">Gestion des tâches</h2>

    <div class="row g-4">

        <!-- Boucle sur les tâches -->
        <?php foreach ($taches as $tache): 
            $badgeColor = match($tache['statut']) {
                "terminée" => "success",
                "en cours" => "warning",
                default => "secondary"
            };
        ?>
        <div class="col-sm-12 col-md-6 col-lg-4 col-xl-3">
            <div class="card h-100 shadow task-card">
                <div class="card-top <?= $badgeColor ?>"></div>
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="fw-bold mb-0 text-dark task-title"><?= htmlspecialchars($tache['titre']) ?></h5>
                        <span class="badge bg-<?= $badgeColor ?> px-3 py-2 task-badge"><?= ucfirst($tache['statut']) ?></span>
                    </div>
                    <p class="text-muted small flex-grow-1"><?= htmlspecialchars($tache['description'] ?? '') ?></p>
                    <div class="d-flex justify-content-between mt-3">
                        <a href="modifierTache.php?id=<?= $tache['id'] ?>" 
                           class="btn btn-sm btn-outline-primary rounded-pill px-3">
                           <i class="fas fa-edit me-1"></i> Modifier
                        </a>

                        <a href="../traitements/action.php?action=supprimer&id=<?= $tache['id'] ?>" 
                           class="btn btn-sm btn-danger" 
                           onclick="return confirm('Supprimer cette tâche ?');">
                           Supprimer
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <!-- Carte “Nouvelle tâche” -->
        <div class="col-sm-12 col-md-6 col-lg-4 col-xl-3">
            <a href="ajoutTache.php" class="text-decoration-none text-white">
                <div class="card bg-danger new-task-card shadow h-100">
                    <div class="card-body d-flex flex-column justify-content-center align-items-center">
                        <h5 class="fw-bold">Nouvelle tâche</h5>
                        <div class="display-3">+</div>
                    </div>
                </div>
            </a>
        </div>

    </div>
</div>

<?php include_once __DIR__ . "/../includes/footer.php"; ?>
