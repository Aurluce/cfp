<?php
// =================================================================
// 1. LOGIQUE SERVEUR
// =================================================================
session_start();
require_once '../config/db.php'; // Inclure la connexion BDD

// function e($string)
// {
//     return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
// }
function require_login()
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: index');
        exit();
    }
}
require_login();

$pageTitle = "Gestion des Paiements";
$feedback = $_SESSION['feedback'] ?? null;
unset($_SESSION['feedback']);

// --- TRAITEMENT DES ACTIONS ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // --- Enregistrement d'un nouveau paiement ---
    if (isset($_POST['add_paiement'])) {
        $data = [
            'candidature_id' => $_POST['candidature_id'],
            'montant' => $_POST['montant'],
            'methode' => $_POST['methode'],
            'date_paiement' => $_POST['date_paiement'],
            'reference' => $_POST['reference'],
            'notes' => $_POST['notes'],
            'statut' => 'Validé' // Par défaut, un paiement ajouté manuellement est considéré comme validé
        ];
        try {
            $sql = "INSERT INTO paiement (candidature_id, montant, methode, date_paiement, reference, notes, statut) VALUES (:candidature_id, :montant, :methode, :date_paiement, :reference, :notes, :statut)";
            $pdo->prepare($sql)->execute($data);
            $_SESSION['feedback'] = ['type' => 'success', 'message' => 'Paiement enregistré avec succès !'];
            // Ici, on pourrait ajouter une logique pour mettre à jour la facture associée
        } catch (PDOException $e) {
            $_SESSION['feedback'] = ['type' => 'error', 'message' => 'Erreur : ' . $e->getMessage()];
        }
        header("Location: paiements");
        exit();
    }

    // --- Mise à jour du statut d'un paiement ---
    if (isset($_POST['update_statut'])) {
        $paiement_id = $_POST['paiement_id'];
        $new_statut = $_POST['statut'];
        try {
            // Mettre à jour le statut et la date de validation
            $sql = "UPDATE paiement SET statut = ?, date_validation = " . ($new_statut === 'Validé' ? 'NOW()' : 'NULL') . " WHERE id = ?";
            $pdo->prepare($sql)->execute([$new_statut, $paiement_id]);

            // ** Logique avancée : Mettre à jour la facture associée si le paiement est validé ou refusé **
            // Cette partie est complexe et dépend de votre logique métier exacte

            $_SESSION['feedback'] = ['type' => 'success', 'message' => 'Statut du paiement mis à jour.'];
        } catch (PDOException $e) {
            $_SESSION['feedback'] = ['type' => 'error', 'message' => 'Erreur : ' . $e->getMessage()];
        }
        header("Location: paiements");
        exit();
    }
}


// --- RÉCUPÉRATION DES DONNÉES POUR L'AFFICHAGE ---
$paiements = $pdo->query("
    SELECT 
        p.id, p.montant, p.methode, p.reference, p.date_paiement, p.statut,
        c.nom, c.prenom,
        sf.code_session
    FROM paiement p
    JOIN candidature cand ON p.candidature_id = cand.id
    JOIN candidat c ON cand.candidat_id = c.id
    JOIN session_formation sf ON cand.session_id = sf.id
    ORDER BY p.date_paiement DESC
")->fetchAll();

// Données pour la modale d'ajout
$candidatures_list = $pdo->query("
    SELECT 
        cand.id, c.prenom, c.nom, sf.code_session 
    FROM candidature cand
    JOIN candidat c ON cand.candidat_id = c.id
    JOIN session_formation sf ON cand.session_id = sf.id
    WHERE cand.statut = 'Acceptée'
    ORDER BY c.nom, c.prenom
")->fetchAll();
$methodes_list = ['Espèces', 'Chèque', 'Virement', 'Mobile Money', 'Carte', 'Prise en charge'];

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
    </style>
</head>

<body class="font-sans">
    <div x-data="{ isFormModalOpen: false }" class="container mx-auto px-6 py-8">

        <header class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div>
                <h1 class="text-4xl font-extrabold text-gray-800 tracking-tight">Registre des Paiements</h1>
                <p class="text-gray-500 mt-1">Suivez, validez et enregistrez tous les paiements des candidats.</p>
            </div>
            <button @click="isFormModalOpen = true" class="btn btn-primary"><i class="fas fa-plus mr-2"></i> Enregistrer un paiement</button>
        </header>

        <?php if ($feedback): ?>
            <div class="p-4 mb-6 rounded-lg font-semibold text-white <?= $feedback['type'] === 'success' ? 'bg-green-500' : 'bg-red-500' ?>">
                <i class="fas <?= $feedback['type'] === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle' ?> mr-2"></i>
                <?= e($feedback['message']) ?>
            </div>
        <?php endif; ?>

        <!-- TABLEAU DES PAIEMENTS -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-600">
                    <thead class="bg-gray-100 text-xs text-gray-500 uppercase font-semibold">
                        <tr>
                            <th class="p-4">Date de Paiement</th>
                            <th class="p-4">Candidat / Session</th>
                            <th class="p-4">Méthode</th>
                            <th class="p-4 text-right">Montant (FCFA)</th>
                            <th class="p-4 text-center">Statut</th>
                            <th class="p-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if (empty($paiements)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-10 text-gray-500"><i class="fas fa-receipt fa-3x mb-3 text-gray-300"></i>
                                    <p>Aucun paiement n'a été enregistré.</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($paiements as $p):
                                $statut_color = [
                                    'En attente' => 'bg-yellow-100 text-yellow-800',
                                    'Validé' => 'bg-green-100 text-green-800',
                                    'Refusé' => 'bg-red-100 text-red-800',
                                    'Remboursé' => 'bg-gray-200 text-gray-800'
                                ][$p['statut']] ?? 'bg-gray-100';
                                $methode_icon = [
                                    'Espèces' => 'fas fa-money-bill-wave',
                                    'Chèque' => 'fas fa-money-check-alt',
                                    'Virement' => 'fas fa-university',
                                    'Mobile Money' => 'fas fa-mobile-alt',
                                    'Carte' => 'fas fa-credit-card'
                                ][$p['methode']] ?? 'fas fa-question-circle';
                            ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="p-4 font-medium text-gray-700"><?= date('d/m/Y H:i', strtotime($p['date_paiement'])) ?></td>
                                    <td class="p-4">
                                        <div class="font-bold text-gray-800"><?= e($p['prenom'] . ' ' . $p['nom']) ?></div>
                                        <div class="text-xs text-indigo-600"><?= e($p['code_session']) ?></div>
                                    </td>
                                    <td class="p-4 text-gray-500"><i class="<?= $methode_icon ?> mr-2" title="<?= e($p['methode']) ?>"></i><?= e($p['methode']) ?></td>
                                    <td class="p-4 text-right font-semibold text-gray-800"><?= number_format($p['montant'], 0, ',', ' ') ?></td>
                                    <td class="p-4 text-center"><span class="statut-badge <?= $statut_color ?>"><?= e($p['statut']) ?></span></td>
                                    <td class="p-4 text-center">
                                        <?php if ($p['statut'] === 'En attente'): ?>
                                            <div class="flex justify-center gap-2">
                                                <form action="paiements" method="POST" class="inline">
                                                    <input type="hidden" name="paiement_id" value="<?= $p['id'] ?>">
                                                    <input type="hidden" name="statut" value="Validé">
                                                    <button type="submit" name="update_statut" class="p-2 h-8 w-8 rounded-full bg-green-100 text-green-600 hover:bg-green-200" title="Valider le paiement"><i class="fas fa-check"></i></button>
                                                </form>
                                                <form action="paiements" method="POST" class="inline">
                                                    <input type="hidden" name="paiement_id" value="<?= $p['id'] ?>">
                                                    <input type="hidden" name="statut" value="Refusé">
                                                    <button type="submit" name="update_statut" class="p-2 h-8 w-8 rounded-full bg-red-100 text-red-600 hover:bg-red-200" title="Refuser le paiement"><i class="fas fa-times"></i></button>
                                                </form>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-xs text-gray-400">Traité</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MODALE D'AJOUT DE PAIEMENT -->
        <template x-teleport="body">
            <div x-show="isFormModalOpen" @keydown.escape.prevent.stop="isFormModalOpen = false" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div x-show="isFormModalOpen" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-70 backdrop-blur-sm"></div>
                <form method="POST" action="paiements" x-show="isFormModalOpen" x-transition class="relative w-full max-w-lg bg-white rounded-xl shadow-2xl">
                    <div class="px-8 py-5 border-b flex justify-between items-center">
                        <h2 class="text-xl font-bold text-gray-800">Enregistrer un nouveau paiement</h2><button type="button" @click="isFormModalOpen = false" class="p-2 rounded-full hover:bg-gray-200"><i class="fas fa-times"></i></button>
                    </div>
                    <div class="p-8 space-y-4">
                        <div>
                            <label class="font-semibold">Candidature <span class="text-red-500">*</span></label>
                            <select name="candidature_id" required class="w-full mt-1 p-2 border rounded-md">
                                <option value="">-- Sélectionner la candidature --</option>
                                <?php foreach ($candidatures_list as $cand): ?><option value="<?= $cand['id'] ?>"><?= e($cand['prenom'] . ' ' . $cand['nom'] . ' (' . $cand['code_session'] . ')') ?></option><?php endforeach; ?>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="font-semibold">Montant (FCFA) <span class="text-red-500">*</span></label><input type="number" step="1" name="montant" required class="w-full mt-1 p-2 border rounded-md"></div>
                            <div><label class="font-semibold">Méthode <span class="text-red-500">*</span></label><select name="methode" required class="w-full mt-1 p-2 border rounded-md"><?php foreach ($methodes_list as $m): ?><option><?= $m ?></option><?php endforeach; ?></select></div>
                        </div>
                        <div><label class="font-semibold">Date de paiement <span class="text-red-500">*</span></label><input type="datetime-local" name="date_paiement" required value="<?= date('Y-m-d\TH:i') ?>" class="w-full mt-1 p-2 border rounded-md"></div>
                        <div><label class="font-semibold">Référence / N° Transaction</label><input type="text" name="reference" class="w-full mt-1 p-2 border rounded-md"></div>
                        <div><label class="font-semibold">Notes</label><textarea name="notes" rows="2" class="w-full mt-1 p-2 border rounded-md"></textarea></div>
                    </div>
                    <div class="px-8 py-4 bg-gray-50 border-t flex justify-end gap-4">
                        <button type="button" @click="isFormModalOpen = false" class="btn btn-secondary py-2 px-4">Annuler</button>
                        <button type="submit" name="add_paiement" class="btn btn-primary py-2 px-4">Enregistrer le paiement</button>
                    </div>
                </form>
            </div>
        </template>
    </div>
</body>

</html>