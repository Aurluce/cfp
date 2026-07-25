<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/db.php';
require_once 'includes/functions.php';

// Vérification de l'authentification
checkAdminAuth();

// Récupération des notifications non lues
$notifications = [];
try {
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as count 
        FROM candidature 
        WHERE statut = 'Reçue' AND date_depot >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
    ");
    $stmt->execute();
    $new_candidatures = $stmt->fetch()['count'];
    
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as count 
        FROM paiement 
        WHERE statut = 'En attente' AND date_paiement >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
    ");
    $stmt->execute();
    $pending_payments = $stmt->fetch()['count'];
    
    $notifications = [
        'candidatures' => $new_candidatures,
        'paiements' => $pending_payments,
        'total' => $new_candidatures + $pending_payments
    ];
} catch (PDOException $e) {
    error_log("Erreur lors de la récupération des notifications: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Administration CFP-MD</title>
    
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #12368C;
            --secondary-color: #1a4a7a;
            --accent-color: #ff6b35;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --light-bg: #f8f9fa;
            --dark-bg: #343a40;
        }

        body {
            background-color: var(--light-bg);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Sidebar */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            margin: 2px 0;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .sidebar .nav-link:hover {
            color: white;
            background-color: rgba(255,255,255,0.1);
            transform: translateX(5px);
        }

        .sidebar .nav-link.active {
            background-color: rgba(255,255,255,0.2);
            color: white;
            font-weight: 600;
        }

        .sidebar .nav-link i {
            width: 20px;
            margin-right: 10px;
        }

        /* Header */
        .admin-header {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-bottom: 1px solid #e9ecef;
        }

        .navbar-brand img {
            height: 40px;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--danger-color);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Cards */
        .stat-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            border: none;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card .card-body {
            padding: 1.5rem;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }

        /* Content area */
        .main-content {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
            }
        }

        /* Buttons */
        .btn-admin {
            border-radius: 8px;
            font-weight: 600;
            padding: 8px 20px;
            transition: all 0.3s ease;
        }

        .btn-admin:hover {
            transform: translateY(-2px);
        }

        /* Tables */
        .table-admin {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .table-admin th {
            background: var(--primary-color);
            color: white;
            border: none;
            font-weight: 600;
        }

        /* Alerts */
        .alert-admin {
            border-radius: 10px;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        /* Dropdown */
        .dropdown-menu {
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            border: none;
        }

        .dropdown-item:hover {
            background-color: var(--light-bg);
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar position-fixed top-0 start-0 d-flex flex-column flex-shrink-0 p-3" style="width: 250px; z-index: 1000;">
        <div class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
            <img src="../../assets/img/logo_blue.png" alt="CFP-MD" height="40" class="me-2">
            <span class="fs-4 fw-bold">Admin CFP-MD</span>
        </div>
        
        <hr class="text-white">
        
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="dashboard.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i>
                    Tableau de bord
                </a>
            </li>
            
            <?php if (canAccess('candidats')): ?>
            <li class="nav-item">
                <a href="candidats/" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'candidats') !== false ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i>
                    Candidats
                    <?php if ($notifications['candidatures'] > 0): ?>
                        <span class="badge bg-danger ms-auto"><?php echo $notifications['candidatures']; ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <?php endif; ?>
            
            <?php if (canAccess('formations')): ?>
            <li class="nav-item">
                <a href="formations/" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'formations') !== false ? 'active' : ''; ?>">
                    <i class="fas fa-graduation-cap"></i>
                    Formations
                </a>
            </li>
            <?php endif; ?>
            
            <?php if (canAccess('sessions')): ?>
            <li class="nav-item">
                <a href="sessions/" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'sessions') !== false ? 'active' : ''; ?>">
                    <i class="fas fa-calendar-alt"></i>
                    Sessions
                </a>
            </li>
            <?php endif; ?>
            
            <?php if (canAccess('formateurs')): ?>
            <li class="nav-item">
                <a href="formateurs/" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'formateurs') !== false ? 'active' : ''; ?>">
                    <i class="fas fa-chalkboard-teacher"></i>
                    Formateurs
                </a>
            </li>
            <?php endif; ?>
            
            <?php if (canAccess('finances')): ?>
            <li class="nav-item">
                <a href="finances/" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'finances') !== false ? 'active' : ''; ?>">
                    <i class="fas fa-money-bill-wave"></i>
                    Finances
                    <?php if ($notifications['paiements'] > 0): ?>
                        <span class="badge bg-warning ms-auto"><?php echo $notifications['paiements']; ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <?php endif; ?>
            
            <?php if (canAccess('evaluations')): ?>
            <li class="nav-item">
                <a href="evaluations/" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'evaluations') !== false ? 'active' : ''; ?>">
                    <i class="fas fa-chart-line"></i>
                    Évaluations
                </a>
            </li>
            <?php endif; ?>
            
            <?php if (canAccess('parametres')): ?>
            <li class="nav-item">
                <a href="parametres/" class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'parametres') !== false ? 'active' : ''; ?>">
                    <i class="fas fa-cog"></i>
                    Paramètres
                </a>
            </li>
            <?php endif; ?>
        </ul>
        
        <hr class="text-white">
        
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                <img src="https://github.com/mdo.png" alt="" width="32" height="32" class="rounded-circle me-2">
                <strong><?php echo h($_SESSION['admin_prenom'] . ' ' . $_SESSION['admin_nom']); ?></strong>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
                <li><a class="dropdown-item" href="parametres/profile.php">
                    <i class="fas fa-user me-2"></i>Mon profil
                </a></li>
                <li><a class="dropdown-item" href="parametres/password.php">
                    <i class="fas fa-key me-2"></i>Changer mot de passe
                </a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="auth/logout.php">
                    <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                </a></li>
            </ul>
        </div>
    </nav>

    <!-- Main content -->
    <div class="main-content">
        <!-- Header -->
        <header class="admin-header py-3 px-4 mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-dark"><?php echo isset($page_title) ? $page_title : 'Administration'; ?></h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="dashboard.php">Admin</a></li>
                            <?php if (isset($breadcrumb)): ?>
                                <?php foreach ($breadcrumb as $item): ?>
                                    <li class="breadcrumb-item <?php echo $item['active'] ? 'active' : ''; ?>">
                                        <?php if (!$item['active']): ?>
                                            <a href="<?php echo $item['url']; ?>"><?php echo $item['text']; ?></a>
                                        <?php else: ?>
                                            <?php echo $item['text']; ?>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </ol>
                    </nav>
                </div>
                
                <div class="d-flex align-items-center">
                    <!-- Notifications -->
                    <div class="dropdown me-3">
                        <a href="#" class="btn btn-outline-primary position-relative" data-bs-toggle="dropdown">
                            <i class="fas fa-bell"></i>
                            <?php if ($notifications['total'] > 0): ?>
                                <span class="notification-badge"><?php echo $notifications['total']; ?></span>
                            <?php endif; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><h6 class="dropdown-header">Notifications</h6></li>
                            <?php if ($notifications['candidatures'] > 0): ?>
                                <li><a class="dropdown-item" href="candidats/">
                                    <i class="fas fa-users text-primary me-2"></i>
                                    <?php echo $notifications['candidatures']; ?> nouvelle(s) candidature(s)
                                </a></li>
                            <?php endif; ?>
                            <?php if ($notifications['paiements'] > 0): ?>
                                <li><a class="dropdown-item" href="finances/">
                                    <i class="fas fa-money-bill text-warning me-2"></i>
                                    <?php echo $notifications['paiements']; ?> paiement(s) en attente
                                </a></li>
                            <?php endif; ?>
                            <?php if ($notifications['total'] == 0): ?>
                                <li><span class="dropdown-item-text text-muted">Aucune notification</span></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    
                    <!-- User menu -->
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                            <img src="https://github.com/mdo.png" alt="" width="32" height="32" class="rounded-circle me-2">
                            <span class="d-none d-sm-inline"><?php echo h($_SESSION['admin_prenom']); ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li><span class="dropdown-item-text">
                                <strong><?php echo h($_SESSION['admin_prenom'] . ' ' . $_SESSION['admin_nom']); ?></strong><br>
                                <small class="text-muted"><?php echo h($_SESSION['admin_role']); ?></small>
                            </span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="parametres/profile.php">
                                <i class="fas fa-user me-2"></i>Mon profil
                            </a></li>
                            <li><a class="dropdown-item" href="parametres/password.php">
                                <i class="fas fa-key me-2"></i>Changer mot de passe
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="auth/logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                            </a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </header>

        <!-- Messages d'alerte -->
        <?php if (isset($_GET['success'])): ?>
            <?php echo showAlert($_GET['success'], 'success'); ?>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            <?php echo showAlert($_GET['error'], 'danger'); ?>
        <?php endif; ?>
        
        <?php if (isset($_GET['warning'])): ?>
            <?php echo showAlert($_GET['warning'], 'warning'); ?>
        <?php endif; ?>
        
        <?php if (isset($_GET['info'])): ?>
            <?php echo showAlert($_GET['info'], 'info'); ?>
        <?php endif; ?> 