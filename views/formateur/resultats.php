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
    $resultats = [];
    $stats = ['total_resultats' => 0, 'moyenne_generale' => 0, 'reussites' => 0, 'echecs' => 0];
    $resultats_par_formation = [];
} else {
    // Récupérer l'ID du formateur par email
    $stmt = $pdo->prepare("SELECT id FROM formateur WHERE email = ?");
    $stmt->execute([$user['email']]);
    $formateur = $stmt->fetch();

    if (!$formateur) {
        $error = "Aucun profil formateur trouvé pour cet utilisateur.";
        $resultats = [];
        $stats = ['total_resultats' => 0, 'moyenne_generale' => 0, 'reussites' => 0, 'echecs' => 0];
        $resultats_par_formation = [];
    } else {
        $formateur_id = $formateur['id'];

        // Récupération des résultats
        try {
            $stmt = $pdo->prepare("
                SELECT r.*, e.titre as evaluation_titre, e.type as evaluation_type, e.coefficient,
                       c.nom as candidat_nom, c.prenom as candidat_prenom,
                       sm.intitule as module_nom, f.intitule as formation_nom,
                       sf.code_session as session_nom, sf.date_debut, sf.date_fin
                FROM resultat r
                JOIN evaluation e ON r.evaluation_id = e.id
                JOIN candidat c ON r.candidat_id = c.id
                JOIN session_module sm ON e.session_module_id = sm.id
                JOIN session_formation sf ON sm.session_id = sf.id
                JOIN formation f ON sf.formation_id = f.id
                WHERE sf.formateur_principal_id = ?
                ORDER BY r.date_saisie DESC
            ");
            $stmt->execute([$formateur_id]);
            $resultats = $stmt->fetchAll();
            
            // Statistiques
            $stmt = $pdo->prepare("
                SELECT 
                    COUNT(*) as total_resultats,
                    AVG(r.note) as moyenne_generale,
                    COUNT(CASE WHEN r.note >= 10 THEN 1 END) as reussites,
                    COUNT(CASE WHEN r.note < 10 THEN 1 END) as echecs
                FROM resultat r
                JOIN evaluation e ON r.evaluation_id = e.id
                JOIN session_module sm ON e.session_module_id = sm.id
                JOIN session_formation sf ON sm.session_id = sf.id
                WHERE sf.formateur_principal_id = ?
            ");
            $stmt->execute([$formateur_id]);
            $stats = $stmt->fetch();
            
            // Résultats par formation
            $stmt = $pdo->prepare("
                SELECT f.intitule as formation_nom,
                       COUNT(r.id) as total_resultats,
                       AVG(r.note) as moyenne,
                       COUNT(CASE WHEN r.note >= 10 THEN 1 END) as reussites
                FROM resultat r
                JOIN evaluation e ON r.evaluation_id = e.id
                JOIN session_module sm ON e.session_module_id = sm.id
                JOIN session_formation sf ON sm.session_id = sf.id
                JOIN formation f ON sf.formation_id = f.id
                WHERE sf.formateur_principal_id = ?
                GROUP BY f.id, f.intitule
                ORDER BY moyenne DESC
            ");
            $stmt->execute([$formateur_id]);
            $resultats_par_formation = $stmt->fetchAll();
            
        } catch (PDOException $e) {
            $error = "Erreur lors de la récupération des données: " . $e->getMessage();
            $resultats = [];
            $stats = ['total_resultats' => 0, 'moyenne_generale' => 0, 'reussites' => 0, 'echecs' => 0];
            $resultats_par_formation = [];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultats - Formateur | CFP-MD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        .stats-card {
            transition: transform 0.2s;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .stats-card:hover {
            transform: translateY(-5px);
        }
        .note-badge {
            font-size: 0.8rem;
        }
        .chart-container {
            position: relative;
            height: 300px;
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
                            <a class="nav-link" href="evaluations.php">
                                <i class="fas fa-chart-line me-2"></i>
                                Évaluations
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="resultats.php">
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
                    <h1 class="h2">Résultats</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="exportResultats()">
                                <i class="fas fa-download me-1"></i>Exporter
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="printResultats()">
                                <i class="fas fa-print me-1"></i>Imprimer
                            </button>
                        </div>
                    </div>
                </div>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Statistiques générales -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stats-card h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Total Résultats
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['total_resultats']; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stats-card h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Moyenne Générale
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($stats['moyenne_generale'], 2); ?>/20</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stats-card h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Réussites
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['reussites']; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stats-card h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                            Échecs
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats['echecs']; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Graphiques -->
                <div class="row mb-4">
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-chart-pie me-2"></i>
                                    Répartition des Notes
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="notesChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-chart-bar me-2"></i>
                                    Moyennes par Formation
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="formationsChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filtres -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label for="formationFilter" class="form-label">Formation</label>
                                        <select class="form-select" id="formationFilter">
                                            <option value="">Toutes</option>
                                            <?php
                                            $formations = array_unique(array_column($resultats, 'formation_nom'));
                                            foreach ($formations as $formation) {
                                                echo "<option value='" . htmlspecialchars($formation) . "'>" . htmlspecialchars($formation) . "</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="evaluationFilter" class="form-label">Type d'évaluation</label>
                                        <select class="form-select" id="evaluationFilter">
                                            <option value="">Tous</option>
                                            <option value="controle">Contrôle</option>
                                            <option value="examen">Examen</option>
                                            <option value="projet">Projet</option>
                                            <option value="oral">Oral</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="searchFilter" class="form-label">Recherche</label>
                                        <input type="text" class="form-control" id="searchFilter" placeholder="Rechercher un candidat...">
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

                <!-- Tableau des résultats -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-table me-2"></i>
                                    Détail des Résultats
                                </h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($resultats)): ?>
                                    <div class="alert alert-info text-center">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Aucun résultat trouvé
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover" id="resultatsTable">
                                            <thead>
                                                <tr>
                                                    <th>Candidat</th>
                                                    <th>Formation</th>
                                                    <th>Module</th>
                                                    <th>Évaluation</th>
                                                    <th>Note</th>
                                                    <th>Coefficient</th>
                                                    <th>Note pondérée</th>
                                                    <th>Date</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($resultats as $resultat): ?>
                                                    <tr class="resultat-item" 
                                                        data-formation="<?php echo strtolower($resultat['formation_nom']); ?>"
                                                        data-evaluation="<?php echo $resultat['evaluation_type']; ?>"
                                                        data-candidat="<?php echo strtolower($resultat['candidat_nom'] . ' ' . $resultat['candidat_prenom']); ?>">
                                                        <td>
                                                            <strong><?php echo htmlspecialchars($resultat['candidat_nom'] . ' ' . $resultat['candidat_prenom']); ?></strong>
                                                        </td>
                                                        <td><?php echo htmlspecialchars($resultat['formation_nom']); ?></td>
                                                        <td><?php echo htmlspecialchars($resultat['module_nom']); ?></td>
                                                        <td>
                                                            <span class="badge bg-info"><?php echo ucfirst($resultat['evaluation_type']); ?></span>
                                                            <br><small><?php echo htmlspecialchars($resultat['evaluation_titre']); ?></small>
                                                        </td>
                                                        <td>
                                                            <span class="badge note-badge bg-<?php echo $resultat['note'] >= 10 ? 'success' : 'danger'; ?>">
                                                                <?php echo $resultat['note']; ?>/20
                                                            </span>
                                                        </td>
                                                        <td><?php echo $resultat['coefficient']; ?></td>
                                                        <td>
                                                            <strong><?php echo number_format($resultat['note'] * $resultat['coefficient'], 2); ?></strong>
                                                        </td>
                                                        <td><?php echo date('d/m/Y', strtotime($resultat['created_at'])); ?></td>
                                                        <td>
                                                            <a href="resultat_detail.php?id=<?php echo $resultat['id']; ?>" class="btn btn-sm btn-primary">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="resultat_edit.php?id=<?php echo $resultat['id']; ?>" class="btn btn-sm btn-warning">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        // Données pour les graphiques
        const formationsData = <?php echo json_encode($resultats_par_formation); ?>;
        
        // Graphique des notes
        const notesCtx = document.getElementById('notesChart').getContext('2d');
        new Chart(notesCtx, {
            type: 'doughnut',
            data: {
                labels: ['0-5', '5-10', '10-15', '15-20'],
                datasets: [{
                    data: [12, 25, 45, 18],
                    backgroundColor: ['#dc3545', '#ffc107', '#28a745', '#17a2b8']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
        
        // Graphique des formations
        const formationsCtx = document.getElementById('formationsChart').getContext('2d');
        new Chart(formationsCtx, {
            type: 'bar',
            data: {
                labels: formationsData.map(item => item.formation_nom),
                datasets: [{
                    label: 'Moyenne',
                    data: formationsData.map(item => parseFloat(item.moyenne)),
                    backgroundColor: '#3498db'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 20
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        function applyFilters() {
            const formationFilter = document.getElementById('formationFilter').value;
            const evaluationFilter = document.getElementById('evaluationFilter').value;
            const searchFilter = document.getElementById('searchFilter').value.toLowerCase();
            
            document.querySelectorAll('.resultat-item').forEach(item => {
                let show = true;
                
                // Filtre par formation
                if (formationFilter && item.dataset.formation !== formationFilter.toLowerCase()) {
                    show = false;
                }
                
                // Filtre par type d'évaluation
                if (evaluationFilter && item.dataset.evaluation !== evaluationFilter) {
                    show = false;
                }
                
                // Filtre par recherche
                if (searchFilter && !item.dataset.candidat.includes(searchFilter)) {
                    show = false;
                }
                
                item.style.display = show ? 'table-row' : 'none';
            });
        }

        function exportResultats() {
            // Implémentation de l'export
            alert('Fonctionnalité d\'export à implémenter');
        }

        function printResultats() {
            window.print();
        }

        // Initialisation des filtres
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('searchFilter').addEventListener('input', applyFilters);
            document.getElementById('formationFilter').addEventListener('change', applyFilters);
            document.getElementById('evaluationFilter').addEventListener('change', applyFilters);
        });
    </script>
</body>
</html> 