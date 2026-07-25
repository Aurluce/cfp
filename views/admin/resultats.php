<?php
// =================================================================
// 1. LOGIQUE SERVEUR
// =================================================================
session_start();
require_once '../config/db.php'; // Inclure la connexion BDD

// function e($string) { return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8'); }
function require_login() { if (!isset($_SESSION['user_id'])) { header('Location: index'); exit(); } }
require_login();

$pageTitle = "Saisie des Résultats";
$evaluation_id = $_GET['evaluation_id'] ?? null;
$feedback = $_SESSION['feedback'] ?? null;
unset($_SESSION['feedback']);

// --- TRAITEMENT DU FORMULAIRE DE SAISIE DES NOTES ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_results'])) {
    $posted_evaluation_id = $_POST['evaluation_id'] ?? null;
    $notes = $_POST['notes'] ?? [];
    $appreciations = $_POST['appreciations'] ?? [];
    $validations = $_POST['validations'] ?? [];

    if ($posted_evaluation_id) {
        $pdo->beginTransaction();
        try {
            // Requête UPSERT (INSERT or UPDATE) optimisée
            $sql = "INSERT INTO resultat (candidat_id, evaluation_id, note, appreciation, valide, date_saisie)
                    VALUES (:candidat_id, :evaluation_id, :note, :appreciation, :valide, NOW())
                    ON DUPLICATE KEY UPDATE 
                        note = VALUES(note), 
                        appreciation = VALUES(appreciation), 
                        valide = VALUES(valide)";
            $stmt = $pdo->prepare($sql);

            // On ne parcourt que les candidats qui étaient affichés dans le formulaire
            if(isset($_POST['candidate_ids'])) {
                foreach ($_POST['candidate_ids'] as $candidat_id) {
                    $note = $notes[$candidat_id] ?? '';
                    // On n'insère/update que si une note est effectivement saisie
                    if ($note !== '') {
                        $stmt->execute([
                            ':candidat_id' => $candidat_id,
                            ':evaluation_id' => $posted_evaluation_id,
                            ':note' => empty($note) ? null : $note,
                            ':appreciation' => $appreciations[$candidat_id] ?? '',
                            ':valide' => isset($validations[$candidat_id]) ? 1 : 0
                        ]);
                    }
                }
            }
            $pdo->commit();
            $_SESSION['feedback'] = ['type' => 'success', 'message' => 'Résultats enregistrés avec succès !'];
        } catch (PDOException $e) {
            $pdo->rollBack();
            $_SESSION['feedback'] = ['type' => 'error', 'message' => 'Erreur lors de l\'enregistrement : ' . $e->getMessage()];
        }
        header("Location: resultats?evaluation_id=" . $posted_evaluation_id);
        exit();
    }
}

// --- RÉCUPÉRATION DES DONNÉES POUR L'AFFICHAGE ---
$evaluations_list = $pdo->query("
    SELECT e.id, e.intitule, sf.code_session 
    FROM evaluation e 
    JOIN session_module sm ON e.session_module_id = sm.id 
    JOIN session_formation sf ON sm.session_id = sf.id 
    ORDER BY e.date_evaluation DESC
")->fetchAll();

$selected_evaluation = null;
$candidates = [];
if ($evaluation_id) {
    // Infos sur l'évaluation sélectionnée
    $stmt = $pdo->prepare("SELECT e.*, m.intitule as module_intitule FROM evaluation e JOIN session_module sm ON e.session_module_id = sm.id JOIN module m ON sm.module_id = m.id WHERE e.id = ?");
    $stmt->execute([$evaluation_id]);
    $selected_evaluation = $stmt->fetch();

    if ($selected_evaluation) {
        // Trouver la session_id à partir de session_module_id
        $stmt_sm = $pdo->prepare("SELECT session_id FROM session_module WHERE id = ?");
        $stmt_sm->execute([$selected_evaluation['session_module_id']]);
        $session_id = $stmt_sm->fetchColumn();

        // Lister les candidats inscrits à cette session et leurs résultats existants
        // === CORRECTION ICI : c.photo a été retiré de la requête ===
        $stmt_candidates = $pdo->prepare("
            SELECT 
                c.id, c.nom, c.prenom,
                r.note, r.appreciation, r.valide
            FROM candidat c
            JOIN candidature cand ON c.id = cand.candidat_id
            LEFT JOIN resultat r ON c.id = r.candidat_id AND r.evaluation_id = :evaluation_id
            WHERE cand.session_id = :session_id AND cand.statut = 'Acceptée'
            ORDER BY c.nom, c.prenom
        ");
        $stmt_candidates->execute([':evaluation_id' => $evaluation_id, ':session_id' => $session_id]);
        $candidates = $stmt_candidates->fetchAll();
    }
}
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
        @keyframes gradient-animation { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
        body { background-size: 200% 200%; background-image: linear-gradient(-45deg, #e0e7ff, #c7d2fe, #e0e7ff); animation: gradient-animation 18s ease infinite; }
        .btn-primary { @apply inline-flex items-center justify-center font-bold text-sm rounded-lg shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-300; @apply px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white hover:shadow-xl hover:scale-105; }
        .custom-checkbox { width: 1.25rem; height: 1.25rem; appearance: none; border: 2px solid #cbd5e1; border-radius: 0.25rem; transition: all 0.2s; cursor: pointer; }
        .custom-checkbox:checked { background-color: #10b981; border-color: #10b981; background-image: url("data:image/svg+xml,%3csvg viewBox='0 0 16 16' fill='white' xmlns='http://www.w3.org/2000/svg'%3e%3cpath d='M12.207 4.793a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0l-2-2a1 1 0 011.414-1.414L6.5 9.086l4.293-4.293a1 1 0 011.414 0z'/%3e%3c/svg%3e"); }
    </style>
</head>
<body class="font-sans">
    <div class="container mx-auto px-6 py-8">
        
        <header class="mb-8">
            <h1 class="text-4xl font-bold text-gray-800 tracking-tight">Saisie des Résultats</h1>
            <p class="text-gray-500 mt-1">Sélectionnez une évaluation pour commencer à saisir les notes des candidats.</p>
        </header>

        <div class="mb-8 p-6 bg-white/70 backdrop-blur-md rounded-xl shadow-lg border border-white/30">
            <label for="evaluation-selector" class="block text-lg font-semibold text-gray-700 mb-2">Choisir une évaluation :</label>
            <select id="evaluation-selector" name="evaluation_id" class="w-full p-3 text-lg border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200" onchange="if(this.value) window.location.href='resultats?evaluation_id=' + this.value">
                <option value="">--- Sélectionnez une évaluation ---</option>
                <?php foreach ($evaluations_list as $eval): ?>
                    <option value="<?= $eval['id'] ?>" <?= ($evaluation_id == $eval['id']) ? 'selected' : '' ?>><?= e($eval['code_session'] . " / " . $eval['intitule']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <?php if ($feedback): ?>
            <div class="mb-6 p-4 rounded-lg font-semibold text-white <?= $feedback['type'] === 'success' ? 'bg-green-500' : 'bg-red-500' ?>"><?= e($feedback['message']) ?></div>
        <?php endif; ?>

        <?php if ($evaluation_id && $selected_evaluation): ?>
            <form action="resultats.php?evaluation_id=<?= e($evaluation_id) ?>" method="POST">
                <input type="hidden" name="evaluation_id" value="<?= e($evaluation_id) ?>">
                <div class="bg-white/70 backdrop-blur-md rounded-xl shadow-xl border border-white/30 overflow-hidden">
                    <div class="p-6 border-b border-gray-200/80">
                        <h2 class="text-2xl font-bold text-gray-800"><?= e($selected_evaluation['intitule']) ?></h2>
                        <p class="text-gray-500">Module: <?= e($selected_evaluation['module_intitule']) ?> | Note maximale: <?= e($selected_evaluation['max_points']) ?></p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-white/50 text-xs text-gray-500 uppercase font-semibold">
                                <tr>
                                    <th class="p-4 text-left">Candidat</th>
                                    <th class="p-4 text-center w-32">Note / <?= e($selected_evaluation['max_points']) ?></th>
                                    <th class="p-4 text-left">Appréciation</th>
                                    <th class="p-4 text-center w-24">Validé</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200/70">
                                <?php if (empty($candidates)): ?>
                                    <tr><td colspan="4" class="text-center py-10 text-gray-500">Aucun candidat inscrit à cette session.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($candidates as $candidate): ?>
                                    <tr class="hover:bg-indigo-50/50">
                                        <td class="p-4 flex items-center">
                                            <input type="hidden" name="candidate_ids[]" value="<?= $candidate['id'] ?>">
                                            <?php
                                                // Logique de génération de couleur pour l'avatar
                                                $name = e($candidate['nom']); $hash = 0;
                                                for ($i = 0; $i < strlen($name); $i++) { $hash = ord($name[$i]) + (($hash << 5) - $hash); }
                                                $color = '#' . substr(str_pad(dechex($hash & 0x00FFFFFF), 6, '0', STR_PAD_LEFT), 0, 6);
                                            ?>
                                            <div class="h-10 w-10 rounded-full flex items-center justify-center font-bold text-white mr-4 flex-shrink-0" style="background-color: <?= $color ?>;">
                                                <?= e(substr($candidate['prenom'], 0, 1) . substr($candidate['nom'], 0, 1)) ?>
                                            </div>
                                            <div>
                                                <div class="font-bold text-gray-800"><?= e($candidate['prenom'] . ' ' . $candidate['nom']) ?></div>
                                            </div>
                                        </td>
                                        <td class="p-4">
                                            <input type="number" step="0.01" min="0" max="<?= e($selected_evaluation['max_points']) ?>" name="notes[<?= $candidate['id'] ?>]" value="<?= e($candidate['note'] ?? '') ?>" class="w-full text-center font-bold text-lg p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                        </td>
                                        <td class="p-4">
                                            <input type="text" name="appreciations[<?= $candidate['id'] ?>]" value="<?= e($candidate['appreciation'] ?? '') ?>" class="w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400" placeholder="Ajouter une appréciation...">
                                        </td>
                                        <td class="p-4 text-center">
                                            <input type="checkbox" name="validations[<?= $candidate['id'] ?>]" value="1" <?= ($candidate['valide'] ?? 0) ? 'checked' : '' ?> class="custom-checkbox">
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if (!empty($candidates)): ?>
                    <div class="p-6 bg-gray-50/70 text-right">
                        <button type="submit" name="save_results" class="btn btn-primary"><i class="fas fa-save mr-2"></i> Enregistrer tous les résultats</button>
                    </div>
                    <?php endif; ?>
                </div>
            </form>
        <?php elseif ($evaluation_id): ?>
             <div class="text-center py-12 text-gray-500 bg-white/70 rounded-xl shadow-lg"><i class="fas fa-exclamation-circle fa-3x mb-3 text-gray-300"></i><p>L'évaluation sélectionnée n'a pas pu être trouvée ou chargée.</p></div>
        <?php else: ?>
            <div class="text-center py-20 text-gray-500 bg-white/70 rounded-xl shadow-lg"><i class="fas fa-arrow-up fa-3x mb-4 text-indigo-400"></i><h2 class="text-2xl font-bold text-gray-700">Commencez par sélectionner une évaluation</h2><p class="mt-2">Les notes des candidats apparaîtront ici.</p></div>
        <?php endif; ?>
    </div>
</body>
</html>