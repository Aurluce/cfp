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
            case 'update_profile':
                $nom = $_POST['nom'];
                $prenom = $_POST['prenom'];
                $email = $_POST['email'];
                $telephone = $_POST['telephone'];
                $specialite = $_POST['specialite'];
                $bio = $_POST['bio'];
                
                try {
                    $stmt = $pdo->prepare("
                        UPDATE formateur 
                        SET nom = ?, prenom = ?, email = ?, telephone = ?, specialite = ?, bio = ?, updated_at = NOW()
                        WHERE id = ?
                    ");
                    $stmt->execute([$nom, $prenom, $email, $telephone, $specialite, $bio, $formateur_id]);
                    $success = "Profil mis à jour avec succès";
                } catch (PDOException $e) {
                    $error = "Erreur lors de la mise à jour: " . $e->getMessage();
                }
                break;
                
            case 'change_password':
                $current_password = $_POST['current_password'];
                $new_password = $_POST['new_password'];
                $confirm_password = $_POST['confirm_password'];
                
                if ($new_password !== $confirm_password) {
                    $error = "Les mots de passe ne correspondent pas";
                } else {
                    try {
                        // Vérifier l'ancien mot de passe
                        $stmt = $pdo->prepare("SELECT mot_de_passe FROM formateur WHERE id = ?");
                        $stmt->execute([$formateur_id]);
                        $formateur = $stmt->fetch();
                        
                        if (password_verify($current_password, $formateur['mot_de_passe'])) {
                            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                            $stmt = $pdo->prepare("UPDATE formateur SET mot_de_passe = ?, updated_at = NOW() WHERE id = ?");
                            $stmt->execute([$hashed_password, $formateur_id]);
                            $success = "Mot de passe modifié avec succès";
                        } else {
                            $error = "Mot de passe actuel incorrect";
                        }
                    } catch (PDOException $e) {
                        $error = "Erreur lors du changement de mot de passe: " . $e->getMessage();
                    }
                }
                break;
        }
    }
}

// Récupération des données du formateur
try {
    $stmt = $pdo->prepare("
        SELECT f.*, 
               COUNT(DISTINCT sf.id) as sessions_count,
               COUNT(DISTINCT c.id) as candidats_count
        FROM formateur f
        LEFT JOIN session_formation sf ON f.id = sf.formateur_principal_id
        LEFT JOIN candidature cs ON sf.id = cs.session_id
        LEFT JOIN candidat c ON cs.candidat_id = c.id
        WHERE f.id = ?
        GROUP BY f.id
    ");
    $stmt->execute([$formateur_id]);
    $formateur = $stmt->fetch();
    
    // Sessions récentes
    $stmt = $pdo->prepare("
        SELECT sf.*, f.intitule as formation_nom
        FROM session_formation sf
        JOIN formation f ON sf.formation_id = f.id
        WHERE sf.formateur_principal_id = ?
        ORDER BY sf.date_debut DESC
        LIMIT 5
    ");
    $stmt->execute([$formateur_id]);
    $sessions_recentes = $stmt->fetchAll();
    
    // Évaluations récentes
    $stmt = $pdo->prepare("
        SELECT e.*, m.intitule as module_nom, f.intitule as formation_nom
        FROM evaluation e
        JOIN session_module sm ON e.session_module_id = sm.id
        JOIN module m ON sm.module_id = m.id
        JOIN session_formation sf ON sm.session_id = sf.id
        JOIN formation f ON sf.formation_id = f.id
        WHERE sf.formateur_principal_id = ?
        ORDER BY e.date_evaluation DESC
        LIMIT 5
    ");
    $stmt->execute([$formateur_id]);
    $evaluations_recentes = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $error = "Erreur lors de la récupération des données: " . $e->getMessage();
    // Initialiser les variables pour éviter les erreurs
    $formateur = null;
    $sessions_recentes = [];
    $evaluations_recentes = [];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - Formateur | CFP-MD</title>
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
        .profile-card {
            transition: transform 0.2s;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .profile-card:hover {
            transform: translateY(-5px);
        }
        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .stats-card {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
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
                            <a class="nav-link" href="presences.php">
                                <i class="fas fa-user-check me-2"></i>
                                Présences
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="profile.php">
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
                    <h1 class="h2">Mon Profil</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                            <i class="fas fa-edit me-1"></i>Modifier le profil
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

                <!-- Informations du profil -->
                <div class="row mb-4">
                    <div class="col-lg-8">
                        <div class="card profile-card">
                            <div class="card-header profile-header">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <img src="../../uploads/photos/default.jpg" alt="Photo de profil" class="rounded-circle" width="80" height="80">
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h4 class="mb-1"><?php echo $formateur ? htmlspecialchars($formateur['prenom'] . ' ' . $formateur['nom']) : 'Formateur'; ?></h4>
                                        <p class="mb-0">Formateur</p>
                                        <small>Membre depuis <?php echo $formateur ? date('d/m/Y', strtotime($formateur['created_at'])) : 'N/A'; ?></small>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="text-muted">Informations personnelles</h6>
                                        <ul class="list-unstyled">
                                            <li><i class="fas fa-envelope me-2"></i><?php echo $formateur ? htmlspecialchars($formateur['email']) : 'Non renseigné'; ?></li>
                                            <li><i class="fas fa-phone me-2"></i><?php echo $formateur ? htmlspecialchars($formateur['telephone'] ?? 'Non renseigné') : 'Non renseigné'; ?></li>
                                            <li><i class="fas fa-graduation-cap me-2"></i><?php echo $formateur ? htmlspecialchars($formateur['specialite'] ?? 'Non renseigné') : 'Non renseigné'; ?></li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="text-muted">Bio</h6>
                                        <p><?php echo $formateur ? htmlspecialchars($formateur['bio'] ?? 'Aucune bio renseignée') : 'Aucune bio renseignée'; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="card stats-card mb-3">
                            <div class="card-body text-center">
                                <h3 class="mb-2"><?php echo $formateur ? $formateur['sessions_count'] : 0; ?></h3>
                                <p class="mb-0">Sessions animées</p>
                            </div>
                        </div>
                        
                        <div class="card stats-card">
                            <div class="card-body text-center">
                                <h3 class="mb-2"><?php echo $formateur ? $formateur['candidats_count'] : 0; ?></h3>
                                <p class="mb-0">Candidats formés</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Activités récentes -->
                <div class="row">
                    <div class="col-lg-6">
                        <div class="card profile-card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-calendar me-2"></i>
                                    Sessions Récentes
                                </h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($sessions_recentes)): ?>
                                    <p class="text-muted">Aucune session récente</p>
                                <?php else: ?>
                                    <div class="list-group list-group-flush">
                                        <?php foreach ($sessions_recentes as $session): ?>
                                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="mb-1"><?php echo htmlspecialchars($session['formation_nom']); ?></h6>
                                                    <small class="text-muted">
                                                        <?php echo date('d/m/Y', strtotime($session['date_debut'])); ?> - 
                                                        <?php echo date('d/m/Y', strtotime($session['date_fin'])); ?>
                                                    </small>
                                                </div>
                                                <span class="badge bg-<?php echo $session['statut'] === 'en_cours' ? 'success' : 'secondary'; ?>">
                                                    <?php echo ucfirst($session['statut']); ?>
                                                </span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="card profile-card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-chart-line me-2"></i>
                                    Évaluations Récentes
                                </h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($evaluations_recentes)): ?>
                                    <p class="text-muted">Aucune évaluation récente</p>
                                <?php else: ?>
                                    <div class="list-group list-group-flush">
                                        <?php foreach ($evaluations_recentes as $evaluation): ?>
                                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="mb-1"><?php echo htmlspecialchars($evaluation['titre']); ?></h6>
                                                    <small class="text-muted">
                                                        <?php echo htmlspecialchars($evaluation['module_nom']); ?> - 
                                                        <?php echo htmlspecialchars($evaluation['formation_nom']); ?>
                                                    </small>
                                                </div>
                                                <span class="badge bg-info"><?php echo ucfirst($evaluation['type']); ?></span>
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

    <!-- Modal de modification du profil -->
    <div class="modal fade" id="editProfileModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modifier le Profil</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="update_profile">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="prenom" class="form-label">Prénom *</label>
                                    <input type="text" class="form-control" name="prenom" value="<?php echo $formateur ? htmlspecialchars($formateur['prenom']) : ''; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nom" class="form-label">Nom *</label>
                                    <input type="text" class="form-control" name="nom" value="<?php echo $formateur ? htmlspecialchars($formateur['nom']) : ''; ?>" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" class="form-control" name="email" value="<?php echo $formateur ? htmlspecialchars($formateur['email']) : ''; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="telephone" class="form-label">Téléphone</label>
                                    <input type="tel" class="form-control" name="telephone" value="<?php echo $formateur ? htmlspecialchars($formateur['telephone'] ?? '') : ''; ?>">
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="specialite" class="form-label">Spécialité</label>
                            <input type="text" class="form-control" name="specialite" value="<?php echo $formateur ? htmlspecialchars($formateur['specialite'] ?? '') : ''; ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="bio" class="form-label">Bio</label>
                            <textarea class="form-control" name="bio" rows="4"><?php echo $formateur ? htmlspecialchars($formateur['bio'] ?? '') : ''; ?></textarea>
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

    <!-- Modal de changement de mot de passe -->
    <div class="modal fade" id="changePasswordModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Changer le Mot de Passe</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="change_password">
                        
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Mot de passe actuel *</label>
                            <input type="password" class="form-control" name="current_password" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="new_password" class="form-label">Nouveau mot de passe *</label>
                            <input type="password" class="form-control" name="new_password" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirmer le nouveau mot de passe *</label>
                            <input type="password" class="form-control" name="confirm_password" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Changer le mot de passe</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</body>
</html> 