<?php
// =================================================================
// 1. LOGIQUE SERVEUR
// =================================================================
session_start();
require_once '../config/db.php'; // Assurez-vous que le chemin est correct

// function e($string) { return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8'); }
function require_login() { if (!isset($_SESSION['user_id'])) { header('Location: index'); exit(); } }
require_login();

$pageTitle = "Gestion des Candidatures";
$feedback = $_SESSION['feedback'] ?? null;
unset($_SESSION['feedback']);

// --- GESTION DES FILTRES ---
$filter_session_id = $_GET['session_id'] ?? 'all';
$filter_statut = $_GET['statut'] ?? 'all';

// --- TRAITEMENT DES ACTIONS ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_statut'])) {
    $candidature_id = $_POST['candidature_id'];
    $new_statut = $_POST['statut'];
    $places_reservees_op = '';

    try {
        // Logique pour ajuster les places réservées
        $stmt_old = $pdo->prepare("SELECT statut, session_id FROM candidature WHERE id = ?");
        $stmt_old->execute([$candidature_id]);
        $old_data = $stmt_old->fetch();
        
        if ($old_data) {
            $session_id_to_update = $old_data['session_id'];
            // Si le statut passe à "Acceptée"
            if ($new_statut === 'Acceptée' && $old_data['statut'] !== 'Acceptée') {
                $places_reservees_op = 'places_reservees + 1';
            }
            // Si le statut quitte "Acceptée"
            elseif ($new_statut !== 'Acceptée' && $old_data['statut'] === 'Acceptée') {
                 $places_reservees_op = 'GREATEST(0, places_reservees - 1)';
            }
        }
        
        // Mettre à jour le statut de la candidature
        $stmt = $pdo->prepare("UPDATE candidature SET statut = ?, date_traitement = NOW() WHERE id = ?");
        $stmt->execute([$new_statut, $candidature_id]);

        // Mettre à jour les places réservées si nécessaire
        if ($places_reservees_op && isset($session_id_to_update)) {
            $pdo->query("UPDATE session_formation SET places_reservees = $places_reservees_op WHERE id = " . (int)$session_id_to_update);
        }

        $_SESSION['feedback'] = ['type' => 'success', 'message' => 'Statut de la candidature mis à jour.'];
    } catch (PDOException $e) {
        $_SESSION['feedback'] = ['type' => 'error', 'message' => 'Erreur : ' . $e->getMessage()];
    }
    header("Location: " . $_SERVER['HTTP_REFERER']); // Redirige vers la page précédente avec les filtres
    exit();
}

// --- RÉCUPÉRATION DES DONNÉES POUR L'AFFICHAGE ---
// Construire la requête avec les filtres
$sql = "
    SELECT 
        cand.id, cand.date_depot, cand.statut,
        c.id as candidat_id, c.nom, c.prenom, c.email,
        sf.id as session_id, sf.code_session,
        f.intitule as formation_intitule
    FROM candidature cand
    JOIN candidat c ON cand.candidat_id = c.id
    JOIN session_formation sf ON cand.session_id = sf.id
    JOIN formation f ON sf.formation_id = f.id
";
$conditions = [];
$params = [];
if ($filter_session_id !== 'all') {
    $conditions[] = "cand.session_id = :session_id";
    $params[':session_id'] = $filter_session_id;
}
if ($filter_statut !== 'all') {
    $conditions[] = "cand.statut = :statut";
    $params[':statut'] = $filter_statut;
}
if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}
$sql .= " ORDER BY cand.date_depot DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$candidatures = $stmt->fetchAll();

// Données pour les menus déroulants de filtre
$sessions_list = $pdo->query("SELECT id, code_session FROM session_formation ORDER BY date_debut DESC")->fetchAll();
$statuts_list = ['Reçue','En évaluation','Acceptée','Liste attente','Refusée','Annulée'];
require_once 'partials/header.php'; // Inclure la sidebar
// =================================================================
// 2. LOGIQUE AFFICHAGE
// =================================================================
$pageTitle = "Gestion des Candidatures";
$currentPage = 'candidatures';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> - CFP Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @keyframes gradient-animation { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
        body { background-size: 200% 200%; background-image: linear-gradient(-45deg, #f9fafb, #f3f4f6, #e5e7eb); animation: gradient-animation 15s ease infinite; }
        .btn { @apply inline-flex items-center justify-center font-bold text-sm rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-300; }
        .form-select-filter { @apply block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 py-2 px-3; }
        .statut-badge { @apply px-3 py-1 text-xs font-bold rounded-full transition-colors duration-200; }
    </style>
</head>
<body class="font-sans">
    <div class="container mx-auto px-6 py-8">

        <header class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div>
                <h1 class="text-4xl font-extrabold text-gray-800 tracking-tight"><?= e($pageTitle) ?></h1>
                <p class="text-gray-500 mt-1">Traitez, suivez et gérez toutes les candidatures.</p>
            </div>
        </header>

        <?php if ($feedback): ?>
            <div class="p-4 mb-6 rounded-lg font-semibold text-white <?= $feedback['type'] === 'success' ? 'bg-green-500' : 'bg-red-500' ?>">
                <i class="fas <?= $feedback['type'] === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle' ?> mr-2"></i>
                <?= e($feedback['message']) ?>
            </div>
        <?php endif; ?>

        <!-- BARRE DE FILTRES -->
        <div class="mb-6 p-4 bg-white rounded-xl shadow-md border border-gray-200">
            <form action="candidatures" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <div>
                    <label for="session_id" class="block text-sm font-semibold text-gray-700 mb-1">Filtrer par session</label>
                    <select name="session_id" id="session_id" class="form-select-filter">
                        <option value="all">Toutes les sessions</option>
                        <?php foreach($sessions_list as $session): ?>
                            <option value="<?= $session['id'] ?>" <?= ($filter_session_id == $session['id']) ? 'selected' : '' ?>><?= e($session['code_session']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="statut" class="block text-sm font-semibold text-gray-700 mb-1">Filtrer par statut</label>
                    <select name="statut" id="statut" class="form-select-filter">
                        <option value="all">Tous les statuts</option>
                        <?php foreach($statuts_list as $statut): ?>
                             <option value="<?= $statut ?>" <?= ($filter_statut == $statut) ? 'selected' : '' ?>><?= e($statut) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="w-full btn bg-gray-800 text-white hover:bg-gray-700 focus:ring-gray-500 py-2.5">
                        <i class="fas fa-filter mr-2"></i>Filtrer
                    </button>
                    <a href="candidatures" class="w-full btn bg-gray-200 text-gray-800 hover:bg-gray-300 focus:ring-gray-400 py-2.5 text-center">
                        Réinitialiser
                    </a>
                </div>
            </form>
        </div>

        <!-- TABLEAU DES CANDIDATURES -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-600">
                    <thead class="bg-gray-100 text-xs text-gray-500 uppercase font-semibold tracking-wider">
                        <tr>
                            <th class="p-4">Candidat</th>
                            <th class="p-4">Formation / Session</th>
                            <th class="p-4">Date de dépôt</th>
                            <th class="p-4 text-center">Statut</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if (empty($candidatures)): ?>
                            <tr><td colspan="5" class="text-center py-10 text-gray-500"><i class="fas fa-folder-open fa-3x mb-3 text-gray-300"></i><p>Aucune candidature ne correspond à ces critères.</p></td></tr>
                        <?php else: ?>
                            <?php foreach($candidatures as $cand): 
                                $statut_color = [
                                    'Reçue' => 'bg-blue-100 text-blue-800',
                                    'En évaluation' => 'bg-yellow-100 text-yellow-800',
                                    'Acceptée' => 'bg-green-100 text-green-800',
                                    'Liste attente' => 'bg-indigo-100 text-indigo-800',
                                    'Refusée' => 'bg-red-100 text-red-800',
                                    'Annulée' => 'bg-gray-200 text-gray-800'
                                ][$cand['statut']] ?? 'bg-gray-100';
                            ?>
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="p-4">
                                    <div class="flex items-center">
                                        <?php
                                            $name = e($cand['nom']); $hash = 0;
                                            for ($i = 0; $i < strlen($name); $i++) { $hash = ord($name[$i]) + (($hash << 5) - $hash); }
                                            $color = '#' . substr(str_pad(dechex($hash & 0x00FFFFFF), 6, '0', STR_PAD_LEFT), 0, 6);
                                        ?>
                                        <div class="h-10 w-10 rounded-full flex-shrink-0 flex items-center justify-center text-white font-bold text-lg" style="background-color: <?= $color ?>;">
                                            <?= e(substr($cand['prenom'], 0, 1) . substr($cand['nom'], 0, 1)) ?>
                                        </div>
                                        <div class="ml-4">
                                            <a href="candidats?action=edit&id=<?= $cand['candidat_id'] ?>" class="font-bold text-gray-800 hover:text-indigo-600"><?= e($cand['prenom'] . ' ' . $cand['nom']) ?></a>
                                            <div class="text-xs text-gray-500"><?= e($cand['email']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <div class="font-medium text-gray-800"><?= e($cand['formation_intitule']) ?></div>
                                    <a href="sessions?action=edit&id=<?= $cand['session_id'] ?>" class="text-xs text-indigo-600 hover:underline"><?= e($cand['code_session']) ?></a>
                                </td>
                                <td class="p-4 text-gray-500">
                                    <?= date('d/m/Y H:i', strtotime($cand['date_depot'])) ?>
                                </td>
                                <td class="p-4 text-center">
                                    <span class="statut-badge <?= $statut_color ?>"><?= e($cand['statut']) ?></span>
                                </td>
                                <td class="p-4 text-right">
                                    <form action="candidatures?<?= http_build_query($_GET) ?>" method="POST" class="flex items-center justify-end gap-2">
                                        <input type="hidden" name="candidature_id" value="<?= $cand['id'] ?>">
                                        <select name="statut" class="form-select-filter text-xs py-1">
                                            <?php foreach($statuts_list as $statut): ?>
                                                <option value="<?= $statut ?>" <?= ($cand['statut'] == $statut) ? 'selected' : '' ?>><?= e($statut) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" name="update_statut" class="p-2 bg-gray-800 text-white rounded-md hover:bg-gray-700" title="Enregistrer le statut">
                                            <i class="fas fa-save"></i>
                                        </button>
                                    </form>
                                </td>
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