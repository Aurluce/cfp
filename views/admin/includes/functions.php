<?php
/**
 * Fonctions utilitaires pour le panel admin
 */

/**
 * Vérifie si l'utilisateur est connecté et a les permissions admin
 */
function checkAdminAuth() {
    if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_role'])) {
        header("Location: auth/login.php");
        exit();
    }
    
    // Vérifier que le rôle est autorisé
    $allowed_roles = ['Admin', 'Direction', 'Secrétariat', 'Finance'];
    if (!in_array($_SESSION['admin_role'], $allowed_roles)) {
        header("Location: auth/login.php");
        exit();
    }
}

/**
 * Vérifie les permissions spécifiques
 */
function checkPermission($required_role = 'Admin') {
    checkAdminAuth();
    
    if ($_SESSION['admin_role'] !== $required_role && $_SESSION['admin_role'] !== 'Admin') {
        header("Location: dashboard.php?error=permission_denied");
        exit();
    }
}

/**
 * Formate une date pour l'affichage
 */
function formatDate($date, $format = 'd/m/Y') {
    if (!$date) return '-';
    return date($format, strtotime($date));
}

/**
 * Formate une date avec heure
 */
function formatDateTime($datetime, $format = 'd/m/Y H:i') {
    if (!$datetime) return '-';
    return date($format, strtotime($datetime));
}

/**
 * Formate un montant en FCFA
 */
function formatMoney($amount) {
    if (!$amount) return '0 FCFA';
    return number_format($amount, 0, ',', ' ') . ' FCFA';
}

/**
 * Génère un badge de statut
 */
function getStatusBadge($status, $type = 'default') {
    $badge_classes = [
        'Reçue' => 'bg-warning',
        'En évaluation' => 'bg-info',
        'Acceptée' => 'bg-success',
        'Liste attente' => 'bg-secondary',
        'Refusée' => 'bg-danger',
        'Annulée' => 'bg-dark',
        'Planifiée' => 'bg-secondary',
        'Ouverte' => 'bg-success',
        'Complète' => 'bg-warning',
        'En cours' => 'bg-primary',
        'Terminée' => 'bg-info',
        'En attente' => 'bg-warning',
        'Validé' => 'bg-success',
        'Refusé' => 'bg-danger',
        'Payé' => 'bg-success',
        'Emise' => 'bg-info',
        'Payée' => 'bg-success',
        'En retard' => 'bg-danger',
        'Brouillon' => 'bg-secondary'
    ];
    
    $class = $badge_classes[$status] ?? 'bg-secondary';
    return '<span class="badge ' . $class . '">' . htmlspecialchars($status) . '</span>';
}

/**
 * Tronque un texte
 */
function truncateText($text, $length = 100) {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . '...';
}

/**
 * Sécurise une sortie HTML
 */
function h($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * Génère un token CSRF
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Vérifie un token CSRF
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Logger une activité admin
 */
function logAdminActivity($action, $details = '') {
    global $pdo;
    
    if (!isset($_SESSION['admin_id'])) return;
    
    try {
        $stmt = $pdo->prepare("
            INSERT INTO log_activite (utilisateur_id, action, details, ip_address, date_activite) 
            VALUES (?, ?, ?, ?, NOW())
        ");
        $stmt->execute([
            $_SESSION['admin_id'],
            $action,
            $details,
            $_SERVER['REMOTE_ADDR']
        ]);
    } catch (PDOException $e) {
        error_log("Erreur lors du logging: " . $e->getMessage());
    }
}

/**
 * Génère un message d'alerte Bootstrap
 */
function showAlert($message, $type = 'info') {
    $icon = [
        'success' => 'check-circle',
        'danger' => 'exclamation-triangle',
        'warning' => 'exclamation-triangle',
        'info' => 'info-circle'
    ];
    
    $icon_class = $icon[$type] ?? 'info-circle';
    
    return '<div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert">
                <i class="fas fa-' . $icon_class . ' me-2"></i>
                ' . h($message) . '
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>';
}

/**
 * Génère un lien de pagination
 */
function generatePagination($current_page, $total_pages, $url_pattern) {
    if ($total_pages <= 1) return '';
    
    $html = '<nav aria-label="Pagination"><ul class="pagination justify-content-center">';
    
    // Bouton précédent
    if ($current_page > 1) {
        $html .= '<li class="page-item"><a class="page-link" href="' . sprintf($url_pattern, $current_page - 1) . '">Précédent</a></li>';
    }
    
    // Pages
    for ($i = max(1, $current_page - 2); $i <= min($total_pages, $current_page + 2); $i++) {
        $active = $i == $current_page ? 'active' : '';
        $html .= '<li class="page-item ' . $active . '"><a class="page-link" href="' . sprintf($url_pattern, $i) . '">' . $i . '</a></li>';
    }
    
    // Bouton suivant
    if ($current_page < $total_pages) {
        $html .= '<li class="page-item"><a class="page-link" href="' . sprintf($url_pattern, $current_page + 1) . '">Suivant</a></li>';
    }
    
    $html .= '</ul></nav>';
    return $html;
}

/**
 * Calcule les statistiques du dashboard
 */
function getDashboardStats($pdo) {
    $stats = [];
    
    try {
        // Total candidats
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM candidat");
        $stats['total_candidats'] = $stmt->fetch()['total'];
        
        // Candidatures récentes (7 derniers jours)
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM candidature WHERE date_depot >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
        $stats['candidatures_recentes'] = $stmt->fetch()['total'];
        
        // Sessions actives
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM session_formation WHERE statut IN ('Ouverte', 'En cours')");
        $stats['sessions_actives'] = $stmt->fetch()['total'];
        
        // Formateurs actifs
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM formateur WHERE statut = 'Interne'");
        $stats['formateurs_actifs'] = $stmt->fetch()['total'];
        
        // Paiements du mois
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM paiement WHERE MONTH(date_paiement) = MONTH(NOW()) AND YEAR(date_paiement) = YEAR(NOW())");
        $stats['paiements_mois'] = $stmt->fetch()['total'];
        
        // Montant total des paiements du mois
        $stmt = $pdo->query("SELECT SUM(montant) as total FROM paiement WHERE MONTH(date_paiement) = MONTH(NOW()) AND YEAR(date_paiement) = YEAR(NOW()) AND statut = 'Validé'");
        $result = $stmt->fetch();
        $stats['montant_mois'] = $result['total'] ?? 0;
        
    } catch (PDOException $e) {
        error_log("Erreur lors du calcul des statistiques: " . $e->getMessage());
        $stats = [
            'total_candidats' => 0,
            'candidatures_recentes' => 0,
            'sessions_actives' => 0,
            'formateurs_actifs' => 0,
            'paiements_mois' => 0,
            'montant_mois' => 0
        ];
    }
    
    return $stats;
}

/**
 * Vérifie si l'utilisateur peut accéder à une fonctionnalité
 */
function canAccess($feature) {
    $permissions = [
        'candidats' => ['Admin', 'Direction', 'Secrétariat'],
        'formations' => ['Admin', 'Direction'],
        'sessions' => ['Admin', 'Direction', 'Secrétariat'],
        'formateurs' => ['Admin', 'Direction'],
        'finances' => ['Admin', 'Direction', 'Finance'],
        'evaluations' => ['Admin', 'Direction'],
        'parametres' => ['Admin']
    ];
    
    if (!isset($permissions[$feature])) return false;
    
    return in_array($_SESSION['admin_role'], $permissions[$feature]);
}
?> 