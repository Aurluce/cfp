<?php
// =================================================================
// 1. LOGIQUE SERVEUR
// =================================================================
session_start();
require_once '../config/db.php'; // Inclure la connexion BDD

// function e($string) { return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8'); }
function require_login() { if (!isset($_SESSION['user_id'])) { header('Location: index'); exit(); } }
require_login();

$pageTitle = "Gestion des Parrainages";
$feedback = $_SESSION['feedback'] ?? null;
unset($_SESSION['feedback']);

// --- TRAITEMENT DES ACTIONS ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_statut'])) {
    $parrainage_id = $_POST['parrainage_id'];
    $new_statut = $_POST['statut'];

    try {
        $pdo->beginTransaction();
        
        // Mettre à jour le statut et la date de validation
        $sql = "UPDATE parrainage SET statut = ?, date_validation = " . ($new_statut === 'Validé' ? 'NOW()' : 'date_validation') . " WHERE id = ?";
        $pdo->prepare($sql)->execute([$new_statut, $parrainage_id]);

        // Ici, vous pourriez ajouter une logique supplémentaire, par exemple :
        // - Si le statut passe à "Payé", enregistrer une transaction sortante.
        // - Envoyer une notification au parrain.

        $pdo->commit();
        $_SESSION['feedback'] = ['type' => 'success', 'message' => 'Statut du parrainage mis à jour.'];
    } catch (PDOException $e) {
        $pdo->rollBack();
        $_SESSION['feedback'] = ['type' => 'error', 'message' => 'Erreur : ' . $e->getMessage()];
    }
    header("Location: parrainage");
    exit();
}

// --- RÉCUPÉRATION DES DONNÉES POUR L'AFFICHAGE ---
$parrainages = $pdo->query("
    SELECT 
        p.id, p.code_utilise, p.montant_prime, p.statut, p.date_creation,
        parrain.nom as parrain_nom, parrain.prenom as parrain_prenom,
        filleul.nom as filleul_nom, filleul.prenom as filleul_prenom
    FROM parrainage p
    JOIN candidat parrain ON p.parrain_id = parrain.id
    JOIN candidat filleul ON p.filleul_id = filleul.id
    ORDER BY p.date_creation DESC
")->fetchAll();

$statuts_list = ['En attente', 'Validé', 'Payé'];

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
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        body { background-color: #f8fafc; }
        .btn { @apply inline-flex items-center justify-center font-bold text-sm rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-300; }
        .form-select-inline { @apply p-1 pr-7 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-xs; }
        .statut-badge { @apply px-3 py-1 text-xs font-bold rounded-full; }
    </style>
</head>
<body class="font-sans">
    <div class="container mx-auto px-6 py-8">

        <header class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div>
                <h1 class="text-4xl font-extrabold text-gray-800 tracking-tight">Suivi des Parrainages</h1>
                <p class="text-gray-500 mt-1">Validez et suivez les récompenses de parrainage.</p>
            </div>
        </header>

        <?php if ($feedback): ?>
            <div class="p-4 mb-6 rounded-lg font-semibold text-white <?= $feedback['type'] === 'success' ? 'bg-green-500' : 'bg-red-500' ?>">
                <i class="fas <?= $feedback['type'] === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle' ?> mr-2"></i>
                <?= e($feedback['message']) ?>
            </div>
        <?php endif; ?>

        <!-- TABLEAU DES PARRAINAGES -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-600">
                    <thead class="bg-gray-100 text-xs text-gray-500 uppercase font-semibold">
                        <tr>
                            <th class="p-4">Parrain</th>
                            <th class="p-4">Filleul</th>
                            <th class="p-4">Code Utilisé</th>
                            <th class="p-4 text-right">Montant Prime (FCFA)</th>
                            <th class="p-4 text-center">Statut</th>
                            <th class="p-4">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if (empty($parrainages)): ?>
                            <tr><td colspan="6" class="text-center py-10 text-gray-500"><i class="fas fa-users-slash fa-3x mb-3 text-gray-300"></i><p>Aucun parrainage enregistré pour le moment.</p></td></tr>
                        <?php else: ?>
                            <?php foreach($parrainages as $p): 
                                $statut_color = [
                                    'En attente' => 'bg-yellow-100 text-yellow-800',
                                    'Validé' => 'bg-blue-100 text-blue-800',
                                    'Payé' => 'bg-green-100 text-green-800'
                                ][$p['statut']] ?? 'bg-gray-100';
                            ?>
                            <tr class="hover:bg-gray-50">
                                <td class="p-4">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 rounded-full flex-shrink-0 flex items-center justify-center text-white font-bold bg-gray-700">
                                            <?= e(substr($p['parrain_prenom'], 0, 1) . substr($p['parrain_nom'], 0, 1)) ?>
                                        </div>
                                        <div class="ml-4">
                                            <div class="font-bold text-gray-800"><?= e($p['parrain_prenom'] . ' ' . $p['parrain_nom']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <div class="flex items-center">
                                         <div class="h-10 w-10 rounded-full flex-shrink-0 flex items-center justify-center text-white font-bold bg-indigo-500">
                                            <?= e(substr($p['filleul_prenom'], 0, 1) . substr($p['filleul_nom'], 0, 1)) ?>
                                        </div>
                                        <div class="ml-4">
                                            <div class="font-bold text-gray-800"><?= e($p['filleul_prenom'] . ' ' . $p['filleul_nom']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4 font-mono text-gray-500"><?= e($p['code_utilise']) ?></td>
                                <td class="p-4 text-right font-semibold text-green-600"><?= number_format($p['montant_prime'], 0, ',', ' ') ?></td>
                                <td class="p-4 text-center">
                                    <form action="parrainage" method="POST" class="inline-flex items-center" x-data="{ changed: false }">
                                        <input type="hidden" name="parrainage_id" value="<?= $p['id'] ?>">
                                        <select name="statut" @change="changed = true" class="form-select-inline">
                                            <?php foreach($statuts_list as $statut): ?>
                                                <option value="<?= $statut ?>" <?= ($p['statut'] == $statut) ? 'selected' : '' ?>><?= $statut ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button x-show="changed" x-transition type="submit" name="update_statut" class="ml-2 p-1 h-7 w-7 rounded-full bg-indigo-100 text-indigo-600 hover:bg-indigo-200" title="Enregistrer ce statut"><i class="fas fa-save"></i></button>
                                    </form>
                                </td>
                                <td class="p-4 text-sm text-gray-500"><?= date('d/m/Y', strtotime($p['date_creation'])) ?></td>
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