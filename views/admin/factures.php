<?php
// =================================================================
// 1. LOGIQUE SERVEUR
// =================================================================
session_start();
// Remplacez par votre fichier de connexion. Pour cet exemple, il est inclus.
require_once '../config/db.php';
// function e($string) { return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8'); }
function require_login()
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: index');
        exit();
    }
}
require_login();

$pageTitle = "Gestion des Factures";
$feedback = $_SESSION['feedback'] ?? null;
unset($_SESSION['feedback']);

// --- TRAITEMENT DES ACTIONS ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->beginTransaction();
    try {
        if (isset($_POST['create_facture'])) {
            $candidature_id = $_POST['candidature_id'];

            $stmt_info = $pdo->prepare("SELECT cand.candidat_id, cand.session_id, sf.cout_session FROM candidature cand JOIN session_formation sf ON cand.session_id = sf.id WHERE cand.id = ?");
            $stmt_info->execute([$candidature_id]);
            $info = $stmt_info->fetch();

            if (!$info || $info['cout_session'] === null) {
                throw new Exception("Le coût de la session n'est pas défini.");
            }

            $year = date('Y');
            $stmt_count = $pdo->prepare("SELECT COUNT(*) FROM facture WHERE YEAR(date_emission) = ?");
            $stmt_count->execute([$year]);
            $numero = "FACT-" . $year . "-" . str_pad($stmt_count->fetchColumn() + 1, 5, '0', STR_PAD_LEFT);

            $sql = "INSERT INTO facture (numero, candidat_id, session_id, montant_total, date_emission, date_echeance, statut) VALUES (?, ?, ?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), 'Emise')";
            $pdo->prepare($sql)->execute([$numero, $info['candidat_id'], $info['session_id'], $info['cout_session']]);

            $_SESSION['feedback'] = ['type' => 'success', 'message' => 'Facture ' . $numero . ' créée avec succès !'];
        }
        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['feedback'] = ['type' => 'error', 'message' => 'Erreur : ' . $e->getMessage()];
    }
    header("Location: factures");
    exit();
}

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    // La logique de suppression ici (avec vérification des paiements liés)
    header("Location: factures");
    exit();
}

// --- RÉCUPÉRATION DES DONNÉES POUR L'AFFICHAGE ---
$factures = $pdo->query("SELECT f.*, c.nom, c.prenom FROM facture f JOIN candidat c ON f.candidat_id = c.id ORDER BY f.date_emission DESC")->fetchAll();
$candidatures_facturables = $pdo->query("SELECT cand.id, c.prenom, c.nom, sf.code_session FROM candidature cand JOIN candidat c ON cand.candidat_id = c.id JOIN session_formation sf ON cand.session_id = sf.id WHERE cand.statut = 'Acceptée' AND NOT EXISTS (SELECT 1 FROM facture fac WHERE fac.candidat_id = cand.candidat_id AND fac.session_id = cand.session_id) ORDER BY c.nom, c.prenom")->fetchAll();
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
        [x-cloak] {
            display: none !important;
        }

        body {
            background-color: #f8fafc;
        }

        .btn {
            @apply inline-flex items-center justify-center font-bold text-sm rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-300;
        }

        .btn-primary {
            @apply px-5 py-2.5 bg-gray-800 text-white hover:bg-gray-700 focus:ring-gray-500 transform hover:-translate-y-0.5;
        }

        .statut-badge {
            @apply px-3 py-1 text-xs font-bold rounded-full;
        }

        .dropdown-item {
            @apply block w-full text-left px-4 py-3 text-sm text-gray-700 hover:bg-gray-100 flex items-center transition-colors duration-150;
        }

        .dropdown-icon {
            @apply w-5 mr-3 text-gray-400;
        }
    </style>
</head>

<body class="font-sans">
    <div x-data="{ isFormModalOpen: false }" class="container mx-auto px-6 py-8">

        <header class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div>
                <h1 class="text-4xl font-extrabold text-gray-800 tracking-tight">Gestion des Factures</h1>
                <p class="text-gray-500 mt-1">Créez, suivez et gérez la facturation de vos candidats.</p>
            </div>
            <button @click="isFormModalOpen = true" class="btn btn-primary"><i class="fas fa-plus mr-2"></i> Créer une facture</button>
        </header>

        <?php if ($feedback): ?>
            <div class="p-4 mb-6 rounded-lg font-semibold text-white <?= $feedback['type'] === 'success' ? 'bg-green-500' : 'bg-red-500' ?>">
                <i class="fas <?= $feedback['type'] === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle' ?> mr-2"></i>
                <?= e($feedback['message']) ?>
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-600">
                    <thead class="bg-gray-100 text-xs text-gray-500 uppercase font-semibold">
                        <tr>
                            <th class="p-4">N° Facture</th>
                            <th class="p-4">Candidat</th>
                            <th class="p-4 text-right">Montant Total</th>
                            <th class="p-4">Paiement</th>
                            <th class="p-4 text-center">Statut</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if (empty($factures)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-10 text-gray-500"><i class="fas fa-file-invoice-dollar fa-3x mb-3 text-gray-300"></i>
                                    <p>Aucune facture n'a été générée.</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($factures as $facture):
                                $montant_paye = (float)($facture['montant_paye'] ?? 0);
                                $montant_total = (float)$facture['montant_total'];
                                $progression = $montant_total > 0 ? ($montant_paye / $montant_total) * 100 : 0;
                                $statut_color = ['Emise' => 'bg-blue-100 text-blue-800', 'En retard' => 'bg-yellow-100 text-yellow-800', 'Partielle' => 'bg-indigo-100 text-indigo-800', 'Payée' => 'bg-green-100 text-green-800', 'Annulée' => 'bg-red-100 text-red-800'][$facture['statut']] ?? 'bg-gray-100';
                            ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="p-4 font-mono text-indigo-600 font-semibold"><?= e($facture['numero']) ?></td>
                                    <td class="p-4">
                                        <div class="font-bold text-gray-800"><?= e($facture['prenom'] . ' ' . $facture['nom']) ?></div>
                                        <div class="text-xs text-gray-500">Émise le: <?= date('d/m/Y', strtotime($facture['date_emission'])) ?></div>
                                    </td>
                                    <td class="p-4 font-semibold text-gray-800 text-right"><?= number_format($montant_total, 0, ',', ' ') ?> FCFA</td>
                                    <td class="p-4">
                                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                                            <div class="bg-gradient-to-r from-green-400 to-blue-500 h-2.5 rounded-full" style="width: <?= $progression ?>%"></div>
                                        </div>
                                        <div class="text-xs mt-1 text-gray-500"><?= number_format($montant_paye, 0, ',', ' ') ?> payé</div>
                                    </td>
                                    <td class="p-4 text-center"><span class="statut-badge <?= $statut_color ?>"><?= e($facture['statut']) ?></span></td>
                                    <td class="p-4 text-right">
                                        <div x-data="{ open: false }" @click.away="open = false" class="relative inline-block">
                                           <!-- Bouton pour ouvrir la modale -->
<button onclick="document.getElementById('factureModal').classList.remove('hidden')" class="btn btn-primary">
   <i class="fas fa-ellipsis-v text-gray-500"></i>
</button>

<!-- Modale -->
<div id="factureModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
    <div class="bg-white w-full max-w-sm rounded-lg shadow-xl p-6 relative animate-fade-in">
        <!-- Bouton de fermeture -->
        <button onclick="document.getElementById('factureModal').classList.add('hidden')" class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 text-lg">
            &times;
        </button>

        <h2 class="text-xl font-bold text-gray-800 mb-4">Options de la facture</h2>

        <div class="space-y-3">
            <a href="facture_template?id=<?= $facture['id'] ?>" target="_blank"
               class="flex items-center text-blue-600 hover:text-blue-800 font-medium transition">
                <i class="fas fa-print mr-2 text-blue-500"></i> Voir / Imprimer
            </a>
            <a href="paiements"
               class="flex items-center text-green-600 hover:text-green-800 font-medium transition">
                <i class="fas fa-cash-register mr-2 text-green-500"></i> Gérer les paiements
            </a>
            <div class="border-t border-gray-200 my-2"></div>
            <a href="factures?action=delete&id=<?= $facture['id'] ?>"
               onclick="return confirm('Vraiment supprimer cette facture ?');"
               class="flex items-center text-red-600 hover:text-red-800 font-medium transition">
                <i class="fas fa-trash mr-2 text-red-500"></i> Supprimer
            </a>
        </div>
    </div>
</div>
<style>
@keyframes fade-in {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in {
    animation: fade-in 0.3s ease-out;
}
</style>

                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MODALE DE CRÉATION DE FACTURE -->
        <template x-teleport="body">
            <div x-show="isFormModalOpen" @keydown.escape.prevent.stop="isFormModalOpen = false" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div x-show="isFormModalOpen" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-70 backdrop-blur-sm"></div>
                <form method="POST" action="factures" x-show="isFormModalOpen" x-transition class="relative w-full max-w-lg bg-white rounded-xl shadow-2xl">
                    <div class="px-8 py-5 border-b flex justify-between items-center">
                        <h2 class="text-xl font-bold text-gray-800">Créer une nouvelle facture</h2><button type="button" @click="isFormModalOpen = false" class="p-2 rounded-full hover:bg-gray-200"><i class="fas fa-times"></i></button>
                    </div>
                    <div class="p-8 space-y-4">
                        <p class="text-sm text-gray-500">Sélectionnez une candidature acceptée. Le montant sera calculé automatiquement.</p>
                        <div>
                            <label class="font-semibold block mb-1">Candidature à facturer <span class="text-red-500">*</span></label>
                            <select name="candidature_id" required class="w-full mt-1 p-2 border rounded-md">
                                <?php if (empty($candidatures_facturables)): ?>
                                    <option value="" disabled>Aucune nouvelle candidature à facturer</option>
                                <?php else: ?>
                                    <option value="">-- Sélectionner une candidature --</option>
                                    <?php foreach ($candidatures_facturables as $cand): ?>
                                        <option value="<?= $cand['id'] ?>"><?= e($cand['prenom'] . ' ' . $cand['nom'] . ' (' . $cand['code_session'] . ')') ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>
                    <div class="px-8 py-4 bg-gray-50 border-t flex justify-end gap-4">
                        <button type="button" @click="isFormModalOpen = false" class="btn btn-secondary py-2 px-4">Annuler</button>
                        <button type="submit" name="create_facture" class="btn btn-primary py-2 px-4" <?= empty($candidatures_facturables) ? 'disabled' : '' ?>>Générer la facture</button>
                    </div>
                </form>
            </div>
        </template>
    </div>
</body>

</html>