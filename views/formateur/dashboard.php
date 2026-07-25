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
    $sessions_en_cours = 0;
    $total_candidats = 0;
    $evaluations_attente = 0;
    $sessions_recentes = [];
} else {
    // Récupérer l'ID du formateur par email
    $stmt = $pdo->prepare("SELECT id FROM formateur WHERE email = ?");
    $stmt->execute([$user['email']]);
    $formateur = $stmt->fetch();

    if (!$formateur) {
        $error = "Aucun profil formateur trouvé pour cet utilisateur. Veuillez créer votre profil formateur.";
        $sessions_en_cours = 0;
        $total_candidats = 0;
        $evaluations_attente = 0;
        $sessions_recentes = [];
    } else {
        $formateur_id = $formateur['id'];

    // Récupération des statistiques du formateur
    try {
        // Sessions en cours
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as sessions_en_cours 
            FROM session_formation 
            WHERE formateur_principal_id = ? AND statut = 'En cours'
        ");
        $stmt->execute([$formateur_id]);
        $sessions_en_cours = $stmt->fetch()['sessions_en_cours'];

        // Total des candidats
        $stmt = $pdo->prepare("
            SELECT COUNT(DISTINCT c.candidat_id) as total_candidats
            FROM session_formation sf
            JOIN candidature c ON sf.id = c.session_id
            WHERE sf.formateur_principal_id = ?
        ");
        $stmt->execute([$formateur_id]);
        $total_candidats = $stmt->fetch()['total_candidats'];

        // Évaluations en attente
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as evaluations_attente
            FROM evaluation e
            JOIN session_module sm ON e.session_module_id = sm.id
            JOIN session_formation sf ON sm.session_id = sf.id
            WHERE sm.formateur_id = ? AND e.statut = 'en_attente'
        ");
        $stmt->execute([$formateur_id]);
        $evaluations_attente = $stmt->fetch()['evaluations_attente'];

        // Sessions récentes
        $stmt = $pdo->prepare("
            SELECT sf.*, f.nom as formation_nom, f.duree
            FROM session_formation sf
            JOIN formation f ON sf.formation_id = f.id
            WHERE sf.formateur_principal_id = ?
            ORDER BY sf.date_debut DESC
            LIMIT 5
        ");
        $stmt->execute([$formateur_id]);
        $sessions_recentes = $stmt->fetchAll();

    } catch (PDOException $e) {
        $error = "Erreur lors de la récupération des données: " . $e->getMessage();
        $sessions_en_cours = 0;
        $total_candidats = 0;
        $evaluations_attente = 0;
        $sessions_recentes = [];
    }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord - Formateur | CFP-MD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .dashboard-card {
            transition: transform 0.2s;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .dashboard-card:hover {
            transform: translateY(-5px);
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .stat-card.success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }
        .stat-card.warning {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        .stat-card.info {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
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
                            <a class="nav-link active" href="dashboard.php">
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
                    <h1 class="h2">Tableau de Bord</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary">Exporter</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary">Imprimer</button>
                        </div>
                    </div>
                </div>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <!-- Cartes de statistiques -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card dashboard-card stat-card h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-white-50 text-uppercase mb-1">
                                            Sessions en cours
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-white"><?php echo $sessions_en_cours; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-calendar fa-2x text-white-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card dashboard-card stat-card success h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-white-50 text-uppercase mb-1">
                                            Total Candidats
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-white"><?php echo $total_candidats; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-users fa-2x text-white-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card dashboard-card stat-card warning h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-white-50 text-uppercase mb-1">
                                            Évaluations en attente
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-white"><?php echo $evaluations_attente; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-clipboard-list fa-2x text-white-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card dashboard-card stat-card info h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-white-50 text-uppercase mb-1">
                                            Taux de réussite
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-white">85%</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-chart-pie fa-2x text-white-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sessions récentes -->
                <div class="row">
                    <div class="col-12">
                        <div class="card dashboard-card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-clock me-2"></i>
                                    Sessions Récentes
                                </h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($sessions_recentes)): ?>
                                    <p class="text-muted">Aucune session récente</p>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Formation</th>
                                                    <th>Date de début</th>
                                                    <th>Date de fin</th>
                                                    <th>Statut</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($sessions_recentes as $session): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($session['formation_nom']); ?></td>
                                                        <td><?php echo date('d/m/Y', strtotime($session['date_debut'])); ?></td>
                                                        <td><?php echo date('d/m/Y', strtotime($session['date_fin'])); ?></td>
                                                        <td>
                                                            <span class="badge bg-<?php echo $session['statut'] === 'en_cours' ? 'success' : ($session['statut'] === 'terminee' ? 'secondary' : 'warning'); ?>">
                                                                <?php echo ucfirst($session['statut']); ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <a href="session_detail.php?id=<?php echo $session['id']; ?>" class="btn btn-sm btn-primary">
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
</body>
</html> 