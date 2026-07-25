
<?php
// =================================================================
// 1. LOGIQUE SERVEUR
// =================================================================
session_start();
require_once '../config/db.php'; // Assurez-vous que le chemin est correct
function require_login() { if (!isset($_SESSION['user_id'])) { header('Location: index'); exit(); } }
require_login();

// --- Sécurité : Seuls les Admins et la Direction peuvent voir les logs ---
$currentUserStmt = $pdo->prepare("SELECT role FROM utilisateur WHERE id = ?");
$currentUserStmt->execute([$_SESSION['user_id']]);
$currentUserRole = $currentUserStmt->fetchColumn();
if ($currentUserRole !== 'Admin' && $currentUserRole !== 'Direction') {
    // Rediriger ou afficher un message d'erreur
    die("Accès non autorisé à cette page.");
}

$pageTitle = "Journal d'Activité";

// --- GESTION DES FILTRES ET DE LA PAGINATION ---
$filter_user_id = $_GET['user_id'] ?? 'all';
$filter_date_start = $_GET['date_start'] ?? '';
$filter_date_end = $_GET['date_end'] ?? '';

$limit = 50; // Nombre de logs par page
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Construire la requête avec les filtres
$sql_count = "SELECT COUNT(*) FROM log_activite l";
$sql_data = "
    SELECT l.*, u.nom, u.prenom 
    FROM log_activite l 
    LEFT JOIN utilisateur u ON l.utilisateur_id = u.id
";

$conditions = [];
$params = [];

if ($filter_user_id !== 'all') {
    $conditions[] = "l.utilisateur_id = :user_id";
    $params[':user_id'] = $filter_user_id;
}
if (!empty($filter_date_start)) {
    $conditions[] = "l.date_action >= :date_start";
    $params[':date_start'] = $filter_date_start . ' 00:00:00';
}
if (!empty($filter_date_end)) {
    $conditions[] = "l.date_action <= :date_end";
    $params[':date_end'] = $filter_date_end . ' 23:59:59';
}

if (!empty($conditions)) {
    $sql_count .= " WHERE " . implode(" AND ", $conditions);
    $sql_data .= " WHERE " . implode(" AND ", $conditions);
}

// Compter le total pour la pagination
$stmt_count = $pdo->prepare($sql_count);
$stmt_count->execute($params);
$total_logs = $stmt_count->fetchColumn();
$total_pages = ceil($total_logs / $limit);

// Récupérer les données pour la page actuelle
$sql_data .= " ORDER BY l.date_action DESC LIMIT :limit OFFSET :offset";
$stmt_data = $pdo->prepare($sql_data);

// Binder les paramètres des conditions
foreach ($params as $key => &$val) {
    $stmt_data->bindParam($key, $val);
}
// Binder les paramètres de pagination
$stmt_data->bindParam(':limit', $limit, PDO::PARAM_INT);
$stmt_data->bindParam(':offset', $offset, PDO::PARAM_INT);
$stmt_data->execute();
$logs = $stmt_data->fetchAll();

// --- HISTORIQUE DES MODIFICATIONS ---
$filter_table = $_GET['table_modifiee'] ?? 'all';

$sql_hist = "
    SELECT h.*, u.nom, u.prenom
    FROM historique_modification h
    LEFT JOIN utilisateur u ON h.utilisateur_id = u.id
";
$hist_conditions = [];
$hist_params = [];

if ($filter_user_id !== 'all') {
    $hist_conditions[] = "h.utilisateur_id = :user_id";
    $hist_params[':user_id'] = $filter_user_id;
}
if (!empty($filter_date_start)) {
    $hist_conditions[] = "h.date_modification >= :date_start";
    $hist_params[':date_start'] = $filter_date_start . ' 00:00:00';
}
if (!empty($filter_date_end)) {
    $hist_conditions[] = "h.date_modification <= :date_end";
    $hist_params[':date_end'] = $filter_date_end . ' 23:59:59';
}
if ($filter_table !== 'all') {
    $hist_conditions[] = "h.table_modifiee = :table_modifiee";
    $hist_params[':table_modifiee'] = $filter_table;
}
if (!empty($hist_conditions)) {
    $sql_hist .= " WHERE " . implode(" AND ", $hist_conditions);
}
$sql_hist .= " ORDER BY h.date_modification DESC LIMIT :limit OFFSET :offset";
$stmt_hist = $pdo->prepare($sql_hist);
foreach ($hist_params as $key => &$val) {
    $stmt_hist->bindParam($key, $val);
}
$stmt_hist->bindParam(':limit', $limit, PDO::PARAM_INT);
$stmt_hist->bindParam(':offset', $offset, PDO::PARAM_INT);
$stmt_hist->execute();
$historiques = $stmt_hist->fetchAll();

// Données pour le filtre utilisateur
$users_list = $pdo->query("SELECT id, nom, prenom FROM utilisateur ORDER BY nom, prenom")->fetchAll();
require_once 'partials/header.php'; // Inclure la sidebar
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> - CFP Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <style>
        body { background-color: #f8fafc; }
        .btn { @apply inline-flex items-center justify-center font-bold text-sm rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-300; }
        .form-select-filter, .form-input-filter { @apply block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 py-2 px-3; }
    </style>
</head>
<body class="font-sans">
    <div class="container mx-auto px-6 py-8">

        <header class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div>
                <h1 class="text-4xl font-extrabold text-gray-800 tracking-tight">Journal d'Activité</h1>
                <p class="text-gray-500 mt-1">Suivez toutes les actions importantes effectuées sur la plateforme.</p>
            </div>
        </header>

        <!-- BARRE DE FILTRES -->
        <div class="mb-6 p-4 bg-white rounded-xl shadow-md border border-gray-200">
            <form action="logs" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <div>
                    <label for="user_id" class="block text-sm font-semibold text-gray-700 mb-1">Filtrer par utilisateur</label>
                    <select name="user_id" id="user_id" class="form-select-filter">
                        <option value="all">Tous les utilisateurs</option>
                        <?php foreach($users_list as $user): ?>
                            <option value="<?= $user['id'] ?>" <?= ($filter_user_id == $user['id']) ? 'selected' : '' ?>><?= e($user['prenom'] . ' ' . $user['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="date_start" class="block text-sm font-semibold text-gray-700 mb-1">Date de début</label>
                    <input type="date" name="date_start" id="date_start" value="<?= e($filter_date_start) ?>" class="form-input-filter">
                </div>
                <div>
                    <label for="date_end" class="block text-sm font-semibold text-gray-700 mb-1">Date de fin</label>
                    <input type="date" name="date_end" id="date_end" value="<?= e($filter_date_end) ?>" class="form-input-filter">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="w-full btn bg-gray-800 text-white hover:bg-gray-700 focus:ring-gray-500 py-2.5"><i class="fas fa-filter mr-2"></i>Filtrer</button>
                    <a href="logs" class="w-full btn bg-gray-200 text-gray-800 hover:bg-gray-300 focus:ring-gray-400 py-2.5 text-center">Reset</a>
                </div>
            </form>
        </div>

<!-- TABLEAU DES LOGS -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-600">
                    <thead class="bg-gray-100 text-xs text-gray-500 uppercase font-semibold">
                        <tr>
                            <th class="p-4">Date et Heure</th>
                            <th class="p-4">Utilisateur</th>
                            <th class="p-4">Action</th>
                            <th class="p-4">Détails</th>
                            <th class="p-4">Adresse IP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if (empty($logs)): ?>
                            <tr><td colspan="5" class="text-center py-10 text-gray-500"><i class="fas fa-history fa-3x mb-3 text-gray-300"></i><p>Aucun log ne correspond à ces critères.</p></td></tr>
                        <?php else: ?>
                            <?php foreach($logs as $log): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="p-4 font-mono text-gray-500"><?= date('d/m/Y H:i:s', strtotime($log['date_action'])) ?></td>
                                <td class="p-4">
                                    <?php if ($log['utilisateur_id']): ?>
                                        <div class="font-bold text-gray-800"><?= e($log['prenom'] . ' ' . $log['nom']) ?></div>
                                    <?php else: ?>
                                        <span class="text-gray-400">Système / Inconnu</span>
                                    <?php endif; ?>
                                </td>
                                <td class="p-4 font-semibold text-indigo-600"><?= e($log['action']) ?></td>
                                <td class="p-4 text-xs text-gray-500 line-clamp-2"><?= e($log['details']) ?></td>
                                <td class="p-4 font-mono text-gray-500"><?= e($log['ip_address']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <!-- PAGINATION -->
            <?php if ($total_pages > 1): ?>
            <div class="p-4 bg-gray-50 border-t flex justify-between items-center">
                <span class="text-sm text-gray-600">Page <?= $page ?> sur <?= $total_pages ?></span>
                <div class="flex gap-1">
                    <?php
                        // Construire l'URL de base pour la pagination en conservant les filtres
                        $query_params = $_GET;
                        unset($query_params['page']);
                        $base_url = 'logs?' . http_build_query($query_params);
                    ?>
                    <a href="<?= $base_url ?>&page=<?= max(1, $page - 1) ?>" class="px-3 py-1 text-sm rounded-md <?= $page <= 1 ? 'bg-gray-200 text-gray-400' : 'bg-white hover:bg-gray-100' ?>">« Préc.</a>
                    <a href="<?= $base_url ?>&page=<?= min($total_pages, $page + 1) ?>" class="px-3 py-1 text-sm rounded-md <?= $page >= $total_pages ? 'bg-gray-200 text-gray-400' : 'bg-white hover:bg-gray-100' ?>">Suiv. »</a>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <!-- HISTORIQUE DES MODIFICATIONS -->
        <div class="mt-10 bg-white rounded-xl shadow-lg overflow-hidden">
            <h2 class="text-2xl font-bold px-6 py-4 border-b bg-gray-100">Historique des modifications</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-600">
                    <thead class="bg-gray-100 text-xs text-gray-500 uppercase font-semibold">
                        <tr>
                            <th class="p-4">Date</th>
                            <th class="p-4">Utilisateur</th>
                            <th class="p-4">Table</th>
                            <th class="p-4">ID entité</th>
                            <th class="p-4">Champ</th>
                            <th class="p-4">Ancienne valeur</th>
                            <th class="p-4">Nouvelle valeur</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if (empty($historiques)): ?>
                            <tr><td colspan="7" class="text-center py-10 text-gray-500"><i class="fas fa-history fa-3x mb-3 text-gray-300"></i><p>Aucune modification trouvée.</p></td></tr>
                        <?php else: ?>
                            <?php foreach($historiques as $h): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="p-4 font-mono text-gray-500"><?= date('d/m/Y H:i:s', strtotime($h['date_modification'])) ?></td>
                                <td class="p-4"><?= e($h['prenom'] . ' ' . $h['nom']) ?></td>
                                <td class="p-4"><?= e($h['table_modifiee']) ?></td>
                                <td class="p-4"><?= e($h['entite_id']) ?></td>
                                <td class="p-4"><?= e($h['champ_modifie']) ?></td>
                                <td class="p-4"><?= e($h['ancienne_valeur']) ?></td>
                                <td class="p-4"><?= e($h['nouvelle_valeur']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>