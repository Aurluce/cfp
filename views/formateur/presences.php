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
    $sessions_en_cours = [];
    $modules_semaine = [];
    $stats_presence = ['total_seances' => 0, 'presences' => 0, 'absences' => 0, 'retards' => 0];
} else {
    // Récupérer l'ID du formateur par email
    $stmt = $pdo->prepare("SELECT id FROM formateur WHERE email = ?");
    $stmt->execute([$user['email']]);
    $formateur = $stmt->fetch();

    if (!$formateur) {
        $error = "Aucun profil formateur trouvé pour cet utilisateur.";
        $sessions_en_cours = [];
        $modules_semaine = [];
        $stats_presence = ['total_seances' => 0, 'presences' => 0, 'absences' => 0, 'retards' => 0];
    } else {
        $formateur_id = $formateur['id'];

        // Traitement des actions
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['action'])) {
                switch ($_POST['action']) {
                    case 'mark_presence':
                        $candidat_id = $_POST['candidat_id'];
                        $session_module_id = $_POST['session_module_id'];
                        $date = $_POST['date'];
                        $statut = $_POST['statut'];
                        
                        try {
                            // Vérifier si une absence existe déjà
                            $stmt = $pdo->prepare("
                                SELECT id FROM absence 
                                WHERE candidat_id = ? AND session_module_id = ? AND date_absence = ?
                            ");
                            $stmt->execute([$candidat_id, $session_module_id, $date]);
                            $existing = $stmt->fetch();
                            
                            if ($existing) {
                                // Mettre à jour l'absence existante
                                $stmt = $pdo->prepare("
                                    UPDATE absence 
                                    SET justifiee = ?, notes = ?
                                    WHERE id = ?
                                ");
                                $stmt->execute([$statut === 'present' ? 1 : 0, $statut, $existing['id']]);
                            } else {
                                // Créer une nouvelle absence
                                $stmt = $pdo->prepare("
                                    INSERT INTO absence (candidat_id, session_module_id, date_absence, justifiee, notes)
                                    VALUES (?, ?, ?, ?, ?)
                                ");
                                $stmt->execute([$candidat_id, $session_module_id, $date, $statut === 'present' ? 1 : 0, $statut]);
                            }
                            $success = "Présence mise à jour avec succès";
                        } catch (PDOException $e) {
                            $error = "Erreur lors de la mise à jour: " . $e->getMessage();
                        }
                        break;
                }
            }
        }

        // Récupération des données
        try {
            // Sessions en cours
            $stmt = $pdo->prepare("
                SELECT sf.*, f.intitule as formation_nom,
                       COUNT(DISTINCT c.id) as candidats_count
                FROM session_formation sf
                JOIN formation f ON sf.formation_id = f.id
                LEFT JOIN candidature c ON sf.id = c.session_id
                WHERE sf.formateur_principal_id = ? AND sf.statut = 'En cours'
                GROUP BY sf.id
                ORDER BY sf.date_debut DESC
            ");
            $stmt->execute([$formateur_id]);
            $sessions_en_cours = $stmt->fetchAll();
            
            // Modules de la semaine
            $stmt = $pdo->prepare("
                SELECT sm.*, sf.code_session as session_nom, f.intitule as formation_nom,
                       COUNT(DISTINCT c.candidat_id) as candidats_count
                FROM session_module sm
                JOIN session_formation sf ON sm.session_id = sf.id
                JOIN formation f ON sf.formation_id = f.id
                LEFT JOIN candidature c ON sf.id = c.session_id
                WHERE sf.formateur_principal_id = ? AND sf.statut = 'En cours'
                AND sm.date_debut BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
                GROUP BY sm.id
                ORDER BY sm.date_debut, sm.heure_debut
            ");
            $stmt->execute([$formateur_id]);
            $modules_semaine = $stmt->fetchAll();
            
            // Statistiques de présence
            $stmt = $pdo->prepare("
                SELECT 
                    COUNT(*) as total_seances,
                    COUNT(CASE WHEN a.justifiee = 1 THEN 1 END) as presences,
                    COUNT(CASE WHEN a.justifiee = 0 THEN 1 END) as absences,
                    COUNT(CASE WHEN a.notes LIKE '%retard%' THEN 1 END) as retards
                FROM absence a
                JOIN session_module sm ON a.session_module_id = sm.id
                JOIN session_formation sf ON sm.session_id = sf.id
                WHERE sf.formateur_principal_id = ?
                AND a.date_absence >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
            ");
            $stmt->execute([$formateur_id]);
            $stats_presence = $stmt->fetch();
            
        } catch (PDOException $e) {
            $error = "Erreur lors de la récupération des données: " . $e->getMessage();
            $sessions_en_cours = [];
            $modules_semaine = [];
            $stats_presence = ['total_seances' => 0, 'presences' => 0, 'absences' => 0, 'retards' => 0];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Présences - Formateur | CFP-MD</title>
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
        .presence-card {
            transition: transform 0.2s;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .presence-card:hover {
            transform: translateY(-5px);
        }
        .presence-badge {
            font-size: 0.8rem;
        }
        .chart-container {
            position: relative;
            height: 250px;
        }
        .today-highlight {
            background-color: #e3f2fd;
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
                            <a class="nav-link" href="resultats.php">
                                <i class="fas fa-graduation-cap me-2"></i>
                                Résultats
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="presences.php">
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
                    <h1 class="h2">Gestion des Présences</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="exportPresences()">
                                <i class="fas fa-download me-1"></i>Exporter
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="printPresences()">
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

                <!-- Statistiques de présence -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card presence-card h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Total Séances
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats_presence['total_seances']; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card presence-card h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Présences
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats_presence['presences']; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card presence-card h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                            Absences
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats_presence['absences']; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card presence-card h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Retards
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $stats_presence['retards']; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-clock fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Graphique de présence -->
                <div class="row mb-4">
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-chart-pie me-2"></i>
                                    Répartition des Présences
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="presenceChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-chart-line me-2"></i>
                                    Évolution des Présences
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="evolutionChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modules de la semaine -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-calendar-week me-2"></i>
                                    Modules de la Semaine
                                </h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($modules_semaine)): ?>
                                    <div class="alert alert-info text-center">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Aucun module prévu cette semaine
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Heure</th>
                                                    <th>Module</th>
                                                    <th>Formation</th>
                                                    <th>Candidats</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($modules_semaine as $module): ?>
                                                    <tr class="<?php echo $module['date_debut'] === date('Y-m-d') ? 'today-highlight' : ''; ?>">
                                                        <td><?php echo date('l j/m/Y', strtotime($module['date_debut'])); ?></td>
                                                        <td><?php echo $module['heure_debut'] . ' - ' . $module['heure_fin']; ?></td>
                                                        <td><?php echo htmlspecialchars($module['nom']); ?></td>
                                                        <td><?php echo htmlspecialchars($module['formation_nom']); ?></td>
                                                        <td><?php echo $module['candidats_count']; ?> candidats</td>
                                                        <td>
                                                            <a href="module_presences.php?id=<?php echo $module['id']; ?>" class="btn btn-primary btn-sm">
                                                                <i class="fas fa-user-check me-1"></i>Présences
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

                <!-- Sessions en cours -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-users me-2"></i>
                                    Sessions en Cours
                                </h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($sessions_en_cours)): ?>
                                    <div class="alert alert-info text-center">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Aucune session en cours
                                    </div>
                                <?php else: ?>
                                    <div class="row">
                                        <?php foreach ($sessions_en_cours as $session): ?>
                                            <div class="col-lg-6 col-xl-4 mb-4">
                                                <div class="card presence-card h-100">
                                                    <div class="card-header">
                                                        <h6 class="card-title mb-0"><?php echo htmlspecialchars($session['formation_nom']); ?></h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="mb-3">
                                                            <small class="text-muted">Période</small>
                                                            <div><?php echo date('d/m/Y', strtotime($session['date_debut'])) . ' - ' . date('d/m/Y', strtotime($session['date_fin'])); ?></div>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <small class="text-muted">Candidats</small>
                                                            <div><i class="fas fa-users me-1"></i><?php echo $session['candidats_count']; ?></div>
                                                        </div>

                                                        <div class="d-flex justify-content-between">
                                                            <a href="session_presences.php?id=<?php echo $session['id']; ?>" class="btn btn-primary btn-sm">
                                                                <i class="fas fa-eye me-1"></i>Voir présences
                                                            </a>
                                                            <a href="session_presences_rapport.php?id=<?php echo $session['id']; ?>" class="btn btn-info btn-sm">
                                                                <i class="fas fa-chart-bar me-1"></i>Rapport
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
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
        // Graphique de répartition des présences
        const presenceCtx = document.getElementById('presenceChart').getContext('2d');
        new Chart(presenceCtx, {
            type: 'doughnut',
            data: {
                labels: ['Présents', 'Absents', 'Retards'],
                datasets: [{
                    data: [
                        <?php echo $stats_presence['presences']; ?>,
                        <?php echo $stats_presence['absences']; ?>,
                        <?php echo $stats_presence['retards']; ?>
                    ],
                    backgroundColor: ['#28a745', '#dc3545', '#ffc107']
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
        
        // Graphique d'évolution des présences
        const evolutionCtx = document.getElementById('evolutionChart').getContext('2d');
        new Chart(evolutionCtx, {
            type: 'line',
            data: {
                labels: ['Semaine 1', 'Semaine 2', 'Semaine 3', 'Semaine 4'],
                datasets: [{
                    label: 'Taux de présence (%)',
                    data: [85, 88, 92, 90],
                    borderColor: '#3498db',
                    backgroundColor: 'rgba(52, 152, 219, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            }
        });

        function exportPresences() {
            // Implémentation de l'export
            alert('Fonctionnalité d\'export à implémenter');
        }

        function printPresences() {
            window.print();
        }
    </script>
</body>
</html> 