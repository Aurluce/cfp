<?php
session_start();
require_once '../config/db.php';

// Vérification de l'authentification
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Formateur') {
    header('Location: ../auth/login.php');
    exit();
}

$formateur_id = $_SESSION['user_id'];

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update_status':
                $session_id = $_POST['session_id'];
                $new_status = $_POST['new_status'];
                
                try {
                    $stmt = $pdo->prepare("UPDATE session_formation SET statut = ? WHERE id = ? AND formateur_id = ?");
                    $stmt->execute([$new_status, $session_id, $formateur_id]);
                    $success = "Statut de la session mis à jour avec succès";
                } catch (PDOException $e) {
                    $error = "Erreur lors de la mise à jour: " . $e->getMessage();
                }
                break;
        }
    }
}

// Récupération des sessions
try {
    $stmt = $pdo->prepare("
        SELECT sf.*, f.nom as formation_nom, f.duree, f.description,
               COUNT(DISTINCT sm.id) as modules_count,
               COUNT(DISTINCT c.id) as candidats_count
        FROM session_formation sf
        JOIN formation f ON sf.formation_id = f.id
        LEFT JOIN session_module sm ON sf.id = sm.session_formation_id
        LEFT JOIN candidat_session cs ON sf.id = cs.session_formation_id
        LEFT JOIN candidat c ON cs.candidat_id = c.id
        WHERE sf.formateur_id = ?
        GROUP BY sf.id
        ORDER BY sf.date_debut DESC
    ");
    $stmt->execute([$formateur_id]);
    $sessions = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = "Erreur lors de la récupération des sessions: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Sessions - Formateur | CFP-MD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .session-card {
            transition: transform 0.2s;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .session-card:hover {
            transform: translateY(-5px);
        }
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
                            <a class="nav-link active" href="sessions.php">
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
                            <a class="nav-link" href="evaluations.php">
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
                    <h1 class="h2">Mes Sessions</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="exportSessions()">
                                <i class="fas fa-download me-1"></i>Exporter
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="printSessions()">
                                <i class="fas fa-print me-1"></i>Imprimer
                            </button>
                        </div>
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
                                        <label for="statusFilter" class="form-label">Statut</label>
                                        <select class="form-select" id="statusFilter">
                                            <option value="">Tous</option>
                                            <option value="planifiee">Planifiée</option>
                                            <option value="en_cours">En cours</option>
                                            <option value="terminee">Terminée</option>
                                            <option value="annulee">Annulée</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="dateFilter" class="form-label">Période</label>
                                        <select class="form-select" id="dateFilter">
                                            <option value="">Toutes</option>
                                            <option value="this_month">Ce mois</option>
                                            <option value="next_month">Mois prochain</option>
                                            <option value="past">Passées</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="searchFilter" class="form-label">Recherche</label>
                                        <input type="text" class="form-control" id="searchFilter" placeholder="Rechercher une formation...">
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

                <!-- Sessions -->
                <div class="row">
                    <?php if (empty($sessions)): ?>
                        <div class="col-12">
                            <div class="alert alert-info text-center">
                                <i class="fas fa-info-circle me-2"></i>
                                Aucune session trouvée
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($sessions as $session): ?>
                            <div class="col-lg-6 col-xl-4 mb-4 session-item" 
                                 data-status="<?php echo $session['statut']; ?>"
                                 data-formation="<?php echo strtolower($session['formation_nom']); ?>"
                                 data-date="<?php echo $session['date_debut']; ?>">
                                <div class="card session-card h-100">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h6 class="card-title mb-0"><?php echo htmlspecialchars($session['formation_nom']); ?></h6>
                                        <span class="badge status-badge bg-<?php 
                                            echo $session['statut'] === 'en_cours' ? 'success' : 
                                                ($session['statut'] === 'terminee' ? 'secondary' : 
                                                ($session['statut'] === 'annulee' ? 'danger' : 'warning')); 
                                        ?>">
                                            <?php echo ucfirst($session['statut']); ?>
                                        </span>
                                    </div>
                                    <div class="card-body">
                                        <div class="row mb-3">
                                            <div class="col-6">
                                                <small class="text-muted">Date de début</small>
                                                <div><?php echo date('d/m/Y', strtotime($session['date_debut'])); ?></div>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted">Date de fin</small>
                                                <div><?php echo date('d/m/Y', strtotime($session['date_fin'])); ?></div>
                                            </div>
                                        </div>
                                        
                                        <div class="row mb-3">
                                            <div class="col-6">
                                                <small class="text-muted">Modules</small>
                                                <div><i class="fas fa-book me-1"></i><?php echo $session['modules_count']; ?></div>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted">Candidats</small>
                                                <div><i class="fas fa-users me-1"></i><?php echo $session['candidats_count']; ?></div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <small class="text-muted">Description</small>
                                            <div class="text-truncate"><?php echo htmlspecialchars($session['description'] ?? 'Aucune description'); ?></div>
                                        </div>

                                        <div class="d-flex justify-content-between">
                                            <a href="session_detail.php?id=<?php echo $session['id']; ?>" class="btn btn-primary btn-sm">
                                                <i class="fas fa-eye me-1"></i>Détails
                                            </a>
                                            <div class="dropdown">
                                                <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                    <i class="fas fa-cog"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="session_edit.php?id=<?php echo $session['id']; ?>">
                                                        <i class="fas fa-edit me-2"></i>Modifier
                                                    </a></li>
                                                    <li><a class="dropdown-item" href="session_planning.php?id=<?php echo $session['id']; ?>">
                                                        <i class="fas fa-calendar me-2"></i>Planning
                                                    </a></li>
                                                    <li><a class="dropdown-item" href="session_evaluations.php?id=<?php echo $session['id']; ?>">
                                                        <i class="fas fa-chart-line me-2"></i>Évaluations
                                                    </a></li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li><a class="dropdown-item text-danger" href="#" onclick="updateSessionStatus(<?php echo $session['id']; ?>, 'annulee')">
                                                        <i class="fas fa-times me-2"></i>Annuler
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

    <!-- Modal de confirmation -->
    <div class="modal fade" id="confirmModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir modifier le statut de cette session ?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" id="confirmAction">Confirmer</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        function applyFilters() {
            const statusFilter = document.getElementById('statusFilter').value;
            const dateFilter = document.getElementById('dateFilter').value;
            const searchFilter = document.getElementById('searchFilter').value.toLowerCase();
            
            document.querySelectorAll('.session-item').forEach(item => {
                let show = true;
                
                // Filtre par statut
                if (statusFilter && item.dataset.status !== statusFilter) {
                    show = false;
                }
                
                // Filtre par recherche
                if (searchFilter && !item.dataset.formation.includes(searchFilter)) {
                    show = false;
                }
                
                // Filtre par date
                if (dateFilter) {
                    const sessionDate = new Date(item.dataset.date);
                    const now = new Date();
                    
                    switch (dateFilter) {
                        case 'this_month':
                            show = sessionDate.getMonth() === now.getMonth() && 
                                   sessionDate.getFullYear() === now.getFullYear();
                            break;
                        case 'next_month':
                            const nextMonth = new Date(now.getFullYear(), now.getMonth() + 1);
                            show = sessionDate.getMonth() === nextMonth.getMonth() && 
                                   sessionDate.getFullYear() === nextMonth.getFullYear();
                            break;
                        case 'past':
                            show = sessionDate < now;
                            break;
                    }
                }
                
                item.style.display = show ? 'block' : 'none';
            });
        }

        function updateSessionStatus(sessionId, newStatus) {
            if (confirm('Êtes-vous sûr de vouloir modifier le statut de cette session ?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="update_status">
                    <input type="hidden" name="session_id" value="${sessionId}">
                    <input type="hidden" name="new_status" value="${newStatus}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        function exportSessions() {
            // Implémentation de l'export
            alert('Fonctionnalité d\'export à implémenter');
        }

        function printSessions() {
            window.print();
        }

        // Initialisation des filtres
        document.addEventListener('DOMContentLoaded', function() {
            // Écouteurs d'événements pour les filtres
            document.getElementById('searchFilter').addEventListener('input', applyFilters);
            document.getElementById('statusFilter').addEventListener('change', applyFilters);
            document.getElementById('dateFilter').addEventListener('change', applyFilters);
        });
    </script>
</body>
</html> 