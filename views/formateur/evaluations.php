<?php
session_start();
require_once '../config/db.php';

// Vérification de l'authentification
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Formateur') {
    header('Location: ../auth/login.php');
    exit();
}

// Récupérer l'ID du formateur depuis la table formateur
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT email FROM utilisateur WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    $error = "Utilisateur non trouvé.";
    $evaluations = [];
    $modules = [];
} else {
    // Récupérer l'ID du formateur par email
    $stmt = $pdo->prepare("SELECT id FROM formateur WHERE email = ?");
    $stmt->execute([$user['email']]);
    $formateur = $stmt->fetch();

    if (!$formateur) {
        $error = "Aucun profil formateur trouvé pour cet utilisateur.";
        $evaluations = [];
        $modules = [];
    } else {
        $formateur_id = $formateur['id'];

        // Traitement des actions
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['action'])) {
                switch ($_POST['action']) {
                    case 'create_evaluation':
                        $session_module_id = $_POST['session_module_id'];
                        $type = $_POST['type'];
                        $titre = $_POST['titre'];
                        $description = $_POST['description'];
                        $date_evaluation = $_POST['date_evaluation'];
                        $coefficient = $_POST['coefficient'];
                        
                        try {
                            $stmt = $pdo->prepare("
                                INSERT INTO evaluation (session_module_id, type, titre, description, date_evaluation, coefficient, statut, created_at)
                                VALUES (?, ?, ?, ?, ?, ?, 'en_attente', NOW())
                            ");
                            $stmt->execute([$session_module_id, $type, $titre, $description, $date_evaluation, $coefficient]);
                            $success = "Évaluation créée avec succès";
                        } catch (PDOException $e) {
                            $error = "Erreur lors de la création: " . $e->getMessage();
                        }
                        break;
                        
                    case 'update_evaluation':
                        $evaluation_id = $_POST['evaluation_id'];
                        $titre = $_POST['titre'];
                        $description = $_POST['description'];
                        $date_evaluation = $_POST['date_evaluation'];
                        $coefficient = $_POST['coefficient'];
                        
                        try {
                            $stmt = $pdo->prepare("
                                UPDATE evaluation 
                                SET titre = ?, description = ?, date_evaluation = ?, coefficient = ?, updated_at = NOW()
                                WHERE id = ? AND session_module_id IN (
                                    SELECT sm.id FROM session_module sm 
                                    JOIN session_formation sf ON sm.session_id = sf.id 
                                    WHERE sf.formateur_principal_id = ?
                                )
                            ");
                            $stmt->execute([$titre, $description, $date_evaluation, $coefficient, $evaluation_id, $formateur_id]);
                            $success = "Évaluation mise à jour avec succès";
                        } catch (PDOException $e) {
                            $error = "Erreur lors de la mise à jour: " . $e->getMessage();
                        }
                        break;
                        
                    case 'delete_evaluation':
                        $evaluation_id = $_POST['evaluation_id'];
                        
                        try {
                            $stmt = $pdo->prepare("
                                DELETE FROM evaluation 
                                WHERE id = ? AND session_module_id IN (
                                    SELECT sm.id FROM session_module sm 
                                    JOIN session_formation sf ON sm.session_id = sf.id 
                                    WHERE sf.formateur_principal_id = ?
                                )
                            ");
                            $stmt->execute([$evaluation_id, $formateur_id]);
                            $success = "Évaluation supprimée avec succès";
                        } catch (PDOException $e) {
                            $error = "Erreur lors de la suppression: " . $e->getMessage();
                        }
                        break;
                }
            }
        }

        // Récupération des évaluations
        try {
            $stmt = $pdo->prepare("
                SELECT e.*, sm.intitule as module_nom, sf.code_session as session_nom, f.intitule as formation_nom,
                       COUNT(r.id) as resultats_count
                FROM evaluation e
                JOIN session_module sm ON e.session_module_id = sm.id
                JOIN session_formation sf ON sm.session_id = sf.id
                JOIN formation f ON sf.formation_id = f.id
                LEFT JOIN resultat r ON e.id = r.evaluation_id
                WHERE sf.formateur_principal_id = ?
                GROUP BY e.id
                ORDER BY e.date_evaluation DESC
            ");
            $stmt->execute([$formateur_id]);
            $evaluations = $stmt->fetchAll();
            
            // Récupération des modules pour le formulaire de création
            $stmt = $pdo->prepare("
                SELECT sm.id, sm.intitule as module_nom, sf.code_session as session_nom, f.intitule as formation_nom
                FROM session_module sm
                JOIN session_formation sf ON sm.session_id = sf.id
                JOIN formation f ON sf.formation_id = f.id
                WHERE sf.formateur_principal_id = ? AND sf.statut IN ('En cours', 'Planifiée')
                ORDER BY sf.date_debut DESC, sm.date_debut
            ");
            $stmt->execute([$formateur_id]);
            $modules = $stmt->fetchAll();
            
        } catch (PDOException $e) {
            $error = "Erreur lors de la récupération des données: " . $e->getMessage();
            $evaluations = [];
            $modules = [];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Évaluations - Formateur | CFP-MD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
        }
        .nav-link {
            color: #ecf0f1;
            transition: all 0.3s;
        }
        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff;
        }
        .nav-link.active {
            background-color: #3498db;
            color: #fff;
        }
        .evaluation-card {
            transition: transform 0.2s;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .evaluation-card:hover {
            transform: translateY(-5px);
        }
        .status-badge {
            font-size: 0.8rem;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <img src="../../assets/img/logo_blue.png" alt="CFP-MD" height="60">
                        <h5 class="text-white mt-2">Espace Formateur</h5>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-tachometer-alt me-2"></i>
                                Tableau de bord
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="sessions.php">
                                <i class="fas fa-calendar-alt me-2"></i>
                                Mes Sessions
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="planning.php">
                                <i class="fas fa-clock me-2"></i>
                                Planning
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="evaluations.php">
                                <i class="fas fa-chart-line me-2"></i>
                                Évaluations
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="resultats.php">
                                <i class="fas fa-graduation-cap me-2"></i>
                                Résultats
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="presences.php">
                                <i class="fas fa-user-check me-2"></i>
                                Présences
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="profile.php">
                                <i class="fas fa-user-cog me-2"></i>
                                Mon Profil
                            </a>
                        </li>
                        <li class="nav-item mt-4">
                            <a class="nav-link text-danger" href="../auth/logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>
                                Déconnexion
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Contenu principal -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Évaluations</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createEvaluationModal">
                            <i class="fas fa-plus me-1"></i>Nouvelle Évaluation
                        </button>
                    </div>
                </div>

                <?php if (isset($success)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Filtres -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label for="typeFilter" class="form-label">Type</label>
                                        <select class="form-select" id="typeFilter">
                                            <option value="">Tous</option>
                                            <option value="controle">Contrôle</option>
                                            <option value="examen">Examen</option>
                                            <option value="projet">Projet</option>
                                            <option value="oral">Oral</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="statusFilter" class="form-label">Statut</label>
                                        <select class="form-select" id="statusFilter">
                                            <option value="">Tous</option>
                                            <option value="en_attente">En attente</option>
                                            <option value="en_cours">En cours</option>
                                            <option value="terminee">Terminée</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="searchFilter" class="form-label">Recherche</label>
                                        <input type="text" class="form-control" id="searchFilter" placeholder="Rechercher une évaluation...">
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <button class="btn btn-primary w-100" onclick="applyFilters()">
                                            <i class="fas fa-search me-1"></i>Filtrer
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Évaluations -->
                <div class="row">
                    <?php if (empty($evaluations)): ?>
                        <div class="col-12">
                            <div class="alert alert-info text-center">
                                <i class="fas fa-info-circle me-2"></i>
                                Aucune évaluation trouvée
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($evaluations as $evaluation): ?>
                            <div class="col-lg-6 col-xl-4 mb-4 evaluation-item" 
                                 data-type="<?php echo $evaluation['type']; ?>"
                                 data-status="<?php echo $evaluation['statut']; ?>"
                                 data-titre="<?php echo strtolower($evaluation['titre']); ?>">
                                <div class="card evaluation-card h-100">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h6 class="card-title mb-0"><?php echo htmlspecialchars($evaluation['titre']); ?></h6>
                                        <span class="badge status-badge bg-<?php 
                                            echo $evaluation['statut'] === 'terminee' ? 'success' : 
                                                ($evaluation['statut'] === 'en_cours' ? 'warning' : 'secondary'); 
                                        ?>">
                                            <?php echo ucfirst($evaluation['statut']); ?>
                                        </span>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <small class="text-muted">Type</small>
                                            <div>
                                                <i class="fas fa-<?php 
                                                    echo $evaluation['type'] === 'controle' ? 'file-alt' : 
                                                        ($evaluation['type'] === 'examen' ? 'graduation-cap' : 
                                                        ($evaluation['type'] === 'projet' ? 'project-diagram' : 'microphone')); 
                                                ?> me-1"></i>
                                                <?php echo ucfirst($evaluation['type']); ?>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <small class="text-muted">Module</small>
                                            <div><?php echo htmlspecialchars($evaluation['module_nom']); ?></div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <small class="text-muted">Formation</small>
                                            <div><?php echo htmlspecialchars($evaluation['formation_nom']); ?></div>
                                        </div>
                                        
                                        <div class="row mb-3">
                                            <div class="col-6">
                                                <small class="text-muted">Date</small>
                                                <div><?php echo date('d/m/Y', strtotime($evaluation['date_evaluation'])); ?></div>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted">Coefficient</small>
                                                <div><?php echo $evaluation['coefficient']; ?></div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <small class="text-muted">Résultats</small>
                                            <div><i class="fas fa-users me-1"></i><?php echo $evaluation['resultats_count']; ?> candidats</div>
                                        </div>

                                        <div class="d-flex justify-content-between">
                                            <a href="evaluation_detail.php?id=<?php echo $evaluation['id']; ?>" class="btn btn-primary btn-sm">
                                                <i class="fas fa-eye me-1"></i>Détails
                                            </a>
                                            <div class="dropdown">
                                                <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                    <i class="fas fa-cog"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="#" onclick="editEvaluation(<?php echo $evaluation['id']; ?>)">
                                                        <i class="fas fa-edit me-2"></i>Modifier
                                                    </a></li>
                                                    <li><a class="dropdown-item" href="evaluation_resultats.php?id=<?php echo $evaluation['id']; ?>">
                                                        <i class="fas fa-chart-bar me-2"></i>Résultats
                                                    </a></li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li><a class="dropdown-item text-danger" href="#" onclick="deleteEvaluation(<?php echo $evaluation['id']; ?>)">
                                                        <i class="fas fa-trash me-2"></i>Supprimer
                                                    </a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal de création d'évaluation -->
    <div class="modal fade" id="createEvaluationModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Nouvelle Évaluation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="create_evaluation">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="session_module_id" class="form-label">Module *</label>
                                    <select class="form-select" name="session_module_id" required>
                                        <option value="">Sélectionner un module</option>
                                        <?php foreach ($modules as $module): ?>
                                            <option value="<?php echo $module['id']; ?>">
                                                <?php echo htmlspecialchars($module['module_nom'] . ' - ' . $module['formation_nom']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="type" class="form-label">Type *</label>
                                    <select class="form-select" name="type" required>
                                        <option value="">Sélectionner un type</option>
                                        <option value="controle">Contrôle</option>
                                        <option value="examen">Examen</option>
                                        <option value="projet">Projet</option>
                                        <option value="oral">Oral</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="titre" class="form-label">Titre *</label>
                            <input type="text" class="form-control" name="titre" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3"></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="date_evaluation" class="form-label">Date d'évaluation *</label>
                                    <input type="date" class="form-control" name="date_evaluation" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="coefficient" class="form-label">Coefficient *</label>
                                    <input type="number" class="form-control" name="coefficient" min="0.1" max="10" step="0.1" value="1" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Créer l'évaluation</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de modification d'évaluation -->
    <div class="modal fade" id="editEvaluationModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modifier l'Évaluation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="update_evaluation">
                        <input type="hidden" name="evaluation_id" id="edit_evaluation_id">
                        
                        <div class="mb-3">
                            <label for="edit_titre" class="form-label">Titre *</label>
                            <input type="text" class="form-control" name="titre" id="edit_titre" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="edit_description" class="form-label">Description</label>
                            <textarea class="form-control" name="description" id="edit_description" rows="3"></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_date_evaluation" class="form-label">Date d'évaluation *</label>
                                    <input type="date" class="form-control" name="date_evaluation" id="edit_date_evaluation" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_coefficient" class="form-label">Coefficient *</label>
                                    <input type="number" class="form-control" name="coefficient" id="edit_coefficient" min="0.1" max="10" step="0.1" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        function applyFilters() {
            const typeFilter = document.getElementById('typeFilter').value;
            const statusFilter = document.getElementById('statusFilter').value;
            const searchFilter = document.getElementById('searchFilter').value.toLowerCase();
            
            document.querySelectorAll('.evaluation-item').forEach(item => {
                let show = true;
                
                // Filtre par type
                if (typeFilter && item.dataset.type !== typeFilter) {
                    show = false;
                }
                
                // Filtre par statut
                if (statusFilter && item.dataset.status !== statusFilter) {
                    show = false;
                }
                
                // Filtre par recherche
                if (searchFilter && !item.dataset.titre.includes(searchFilter)) {
                    show = false;
                }
                
                item.style.display = show ? 'block' : 'none';
            });
        }

        function editEvaluation(evaluationId) {
            // Récupération des données de l'évaluation via AJAX
            fetch(`get_evaluation.php?id=${evaluationId}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('edit_evaluation_id').value = data.id;
                    document.getElementById('edit_titre').value = data.titre;
                    document.getElementById('edit_description').value = data.description;
                    document.getElementById('edit_date_evaluation').value = data.date_evaluation;
                    document.getElementById('edit_coefficient').value = data.coefficient;
                    
                    new bootstrap.Modal(document.getElementById('editEvaluationModal')).show();
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Erreur lors de la récupération des données');
                });
        }

        function deleteEvaluation(evaluationId) {
            if (confirm('Êtes-vous sûr de vouloir supprimer cette évaluation ?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="delete_evaluation">
                    <input type="hidden" name="evaluation_id" value="${evaluationId}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Initialisation des filtres
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('searchFilter').addEventListener('input', applyFilters);
            document.getElementById('typeFilter').addEventListener('change', applyFilters);
            document.getElementById('statusFilter').addEventListener('change', applyFilters);
        });
    </script>
</body>
</html> 