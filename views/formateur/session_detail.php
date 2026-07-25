<?php
session_start();
require_once '../config/db.php';

// Vérification de l'authentification
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Formateur') {
    header('Location: ../auth/login.php');
    exit();
}

$formateur_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header('Location: sessions.php');
    exit();
}

$session_id = $_GET['id'];

try {
    // Récupération des détails de la session
    $stmt = $pdo->prepare("
        SELECT sf.*, f.nom as formation_nom, f.description as formation_description, f.duree,
               COUNT(DISTINCT c.id) as candidats_count
        FROM session_formation sf
        JOIN formation f ON sf.formation_id = f.id
        LEFT JOIN candidat_session cs ON sf.id = cs.session_formation_id
        LEFT JOIN candidat c ON cs.candidat_id = c.id
        WHERE sf.id = ? AND sf.formateur_id = ?
        GROUP BY sf.id
    ");
    $stmt->execute([$session_id, $formateur_id]);
    $session = $stmt->fetch();
    
    if (!$session) {
        header('Location: sessions.php');
        exit();
    }
    
    // Modules de la session
    $stmt = $pdo->prepare("
        SELECT sm.*, COUNT(DISTINCT e.id) as evaluations_count
        FROM session_module sm
        LEFT JOIN evaluation e ON sm.id = e.session_module_id
        WHERE sm.session_formation_id = ?
        GROUP BY sm.id
        ORDER BY sm.date_debut
    ");
    $stmt->execute([$session_id]);
    $modules = $stmt->fetchAll();
    
    // Candidats de la session
    $stmt = $pdo->prepare("
        SELECT c.*, 
               COUNT(DISTINCT a.id) as absences_count,
               AVG(r.note) as moyenne_generale
        FROM candidat c
        JOIN candidat_session cs ON c.id = cs.candidat_id
        LEFT JOIN absence a ON c.id = a.candidat_id
        LEFT JOIN resultat r ON c.id = r.candidat_id
        WHERE cs.session_formation_id = ?
        GROUP BY c.id
        ORDER BY c.nom, c.prenom
    ");
    $stmt->execute([$session_id]);
    $candidats = $stmt->fetchAll();
    
    // Évaluations de la session
    $stmt = $pdo->prepare("
        SELECT e.*, sm.nom as module_nom,
               COUNT(r.id) as resultats_count,
               AVG(r.note) as moyenne_evaluation
        FROM evaluation e
        JOIN session_module sm ON e.session_module_id = sm.id
        LEFT JOIN resultat r ON e.id = r.evaluation_id
        WHERE sm.session_formation_id = ?
        GROUP BY e.id
        ORDER BY e.date_evaluation
    ");
    $stmt->execute([$session_id]);
    $evaluations = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $error = "Erreur lors de la récupération des données: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détail Session - Formateur | CFP-MD</title>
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
        .detail-card {
            transition: transform 0.2s;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .detail-card:hover {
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
                    <h1 class="h2">Détail de la Session</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="sessions.php" class="btn btn-secondary me-2">
                            <i class="fas fa-arrow-left me-1"></i>Retour
                        </a>
                        <div class="btn-group">
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="exportSession()">
                                <i class="fas fa-download me-1"></i>Exporter
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="printSession()">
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

                <!-- Informations de la session -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card detail-card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Informations Générales
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="text-muted">Formation</h6>
                                        <h4><?php echo htmlspecialchars($session['formation_nom']); ?></h4>
                                        <p class="text-muted"><?php echo htmlspecialchars($session['formation_description']); ?></p>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-6">
                                                <h6 class="text-muted">Statut</h6>
                                                <span class="badge status-badge bg-<?php 
                                                    echo $session['statut'] === 'en_cours' ? 'success' : 
                                                        ($session['statut'] === 'terminee' ? 'secondary' : 'warning'); 
                                                ?>">
                                                    <?php echo ucfirst($session['statut']); ?>
                                                </span>
                                            </div>
                                            <div class="col-6">
                                                <h6 class="text-muted">Candidats</h6>
                                                <h5><?php echo $session['candidats_count']; ?></h5>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-6">
                                                <h6 class="text-muted">Date de début</h6>
                                                <p><?php echo date('d/m/Y', strtotime($session['date_debut'])); ?></p>
                                            </div>
                                            <div class="col-6">
                                                <h6 class="text-muted">Date de fin</h6>
                                                <p><?php echo date('d/m/Y', strtotime($session['date_fin'])); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modules -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card detail-card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-book me-2"></i>
                                    Modules
                                </h5>
                                <a href="session_modules.php?id=<?php echo $session_id; ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus me-1"></i>Gérer les modules
                                </a>
                            </div>
                            <div class="card-body">
                                <?php if (empty($modules)): ?>
                                    <div class="alert alert-info text-center">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Aucun module défini pour cette session
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Module</th>
                                                    <th>Date de début</th>
                                                    <th>Date de fin</th>
                                                    <th>Heures</th>
                                                    <th>Évaluations</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($modules as $module): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($module['nom']); ?></td>
                                                        <td><?php echo date('d/m/Y', strtotime($module['date_debut'])); ?></td>
                                                        <td><?php echo date('d/m/Y', strtotime($module['date_fin'])); ?></td>
                                                        <td><?php echo $module['heure_debut'] . ' - ' . $module['heure_fin']; ?></td>
                                                        <td><?php echo $module['evaluations_count']; ?> évaluation(s)</td>
                                                        <td>
                                                            <a href="module_detail.php?id=<?php echo $module['id']; ?>" class="btn btn-sm btn-primary">
                                                                <i class="fas fa-eye"></i>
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

                <!-- Candidats -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card detail-card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-users me-2"></i>
                                    Candidats
                                </h5>
                                <a href="session_candidats.php?id=<?php echo $session_id; ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-user-plus me-1"></i>Gérer les candidats
                                </a>
                            </div>
                            <div class="card-body">
                                <?php if (empty($candidats)): ?>
                                    <div class="alert alert-info text-center">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Aucun candidat inscrit à cette session
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Nom</th>
                                                    <th>Prénom</th>
                                                    <th>Email</th>
                                                    <th>Absences</th>
                                                    <th>Moyenne</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($candidats as $candidat): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($candidat['nom']); ?></td>
                                                        <td><?php echo htmlspecialchars($candidat['prenom']); ?></td>
                                                        <td><?php echo htmlspecialchars($candidat['email']); ?></td>
                                                        <td>
                                                            <span class="badge bg-<?php echo $candidat['absences_count'] > 0 ? 'warning' : 'success'; ?>">
                                                                <?php echo $candidat['absences_count']; ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <?php if ($candidat['moyenne_generale']): ?>
                                                                <span class="badge bg-<?php echo $candidat['moyenne_generale'] >= 10 ? 'success' : 'danger'; ?>">
                                                                    <?php echo number_format($candidat['moyenne_generale'], 2); ?>/20
                                                                </span>
                                                            <?php else: ?>
                                                                <span class="text-muted">-</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <a href="candidat_detail.php?id=<?php echo $candidat['id']; ?>" class="btn btn-sm btn-primary">
                                                                <i class="fas fa-eye"></i>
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

                <!-- Évaluations -->
                <div class="row">
                    <div class="col-12">
                        <div class="card detail-card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-chart-line me-2"></i>
                                    Évaluations
                                </h5>
                                <a href="session_evaluations.php?id=<?php echo $session_id; ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus me-1"></i>Gérer les évaluations
                                </a>
                            </div>
                            <div class="card-body">
                                <?php if (empty($evaluations)): ?>
                                    <div class="alert alert-info text-center">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Aucune évaluation définie pour cette session
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Évaluation</th>
                                                    <th>Module</th>
                                                    <th>Type</th>
                                                    <th>Date</th>
                                                    <th>Résultats</th>
                                                    <th>Moyenne</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($evaluations as $evaluation): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($evaluation['titre']); ?></td>
                                                        <td><?php echo htmlspecialchars($evaluation['module_nom']); ?></td>
                                                        <td>
                                                            <span class="badge bg-info"><?php echo ucfirst($evaluation['type']); ?></span>
                                                        </td>
                                                        <td><?php echo date('d/m/Y', strtotime($evaluation['date_evaluation'])); ?></td>
                                                        <td><?php echo $evaluation['resultats_count']; ?> résultat(s)</td>
                                                        <td>
                                                            <?php if ($evaluation['moyenne_evaluation']): ?>
                                                                <span class="badge bg-<?php echo $evaluation['moyenne_evaluation'] >= 10 ? 'success' : 'danger'; ?>">
                                                                    <?php echo number_format($evaluation['moyenne_evaluation'], 2); ?>/20
                                                                </span>
                                                            <?php else: ?>
                                                                <span class="text-muted">-</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <a href="evaluation_detail.php?id=<?php echo $evaluation['id']; ?>" class="btn btn-sm btn-primary">
                                                                <i class="fas fa-eye"></i>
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
        function exportSession() {
            // Implémentation de l'export
            alert('Fonctionnalité d\'export à implémenter');
        }

        function printSession() {
            window.print();
        }
    </script>
</body>
</html> 