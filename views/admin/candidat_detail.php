<?php
session_start();
require_once '../config/db.php';
function require_login() { if (!isset($_SESSION['user_id'])) { header('Location: index'); exit(); } }
require_login();

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: candidats'); exit(); }

// Récupérer les infos du candidat
$stmt = $pdo->prepare("SELECT * FROM candidat WHERE id = ?");
$stmt->execute([$id]);
$candidat = $stmt->fetch();
if (!$candidat) { header('Location: candidats'); exit(); }

// Candidatures
$stmt = $pdo->prepare("SELECT c.*, sf.code_session, f.intitule FROM candidature c JOIN session_formation sf ON c.session_id = sf.id JOIN formation f ON sf.formation_id = f.id WHERE c.candidat_id = ?");
$stmt->execute([$id]);
$candidatures = $stmt->fetchAll();

// Documents
$stmt = $pdo->prepare("SELECT * FROM document_candidature WHERE candidature_id IN (SELECT id FROM candidature WHERE candidat_id = ?)");
$stmt->execute([$id]);
$documents = $stmt->fetchAll();

// Absences
$stmt = $pdo->prepare("SELECT a.*, m.intitule as module, sf.code_session FROM absence a JOIN session_module sm ON a.session_module_id = sm.id JOIN module m ON sm.module_id = m.id JOIN session_formation sf ON a.session_id = sf.id WHERE a.candidat_id = ?");
$stmt->execute([$id]);
$absences = $stmt->fetchAll();

// Résultats
$stmt = $pdo->prepare("SELECT r.*, e.intitule as evaluation, sf.code_session FROM resultat r JOIN evaluation e ON r.evaluation_id = e.id JOIN session_module sm ON e.session_module_id = sm.id JOIN session_formation sf ON sm.session_id = sf.id WHERE r.candidat_id = ?");
$stmt->execute([$id]);
$resultats = $stmt->fetchAll();

// Historique des modifications
$stmt = $pdo->prepare("SELECT h.*, u.nom, u.prenom FROM historique_modification h LEFT JOIN utilisateur u ON h.utilisateur_id = u.id WHERE h.table_modifiee = 'candidat' AND h.entite_id = ? ORDER BY h.date_modification DESC");
$stmt->execute([$id]);
$historiques = $stmt->fetchAll();

// Ajout de la fonction utilitaire si absente
if (!function_exists('enregistrer_historique_modification')) {
    function enregistrer_historique_modification($pdo, $table, $entite_id, $champ, $ancienne_valeur, $nouvelle_valeur, $utilisateur_id) {
        $sql = "INSERT INTO historique_modification (table_modifiee, entite_id, champ_modifie, ancienne_valeur, nouvelle_valeur, utilisateur_id) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$table, $entite_id, $champ, $ancienne_valeur, $nouvelle_valeur, $utilisateur_id]);
    }
}

// Gestion du changement de statut
if (isset($_POST['changer_statut']) && isset($_POST['nouveau_statut'])) {
    $nouveau_statut = $_POST['nouveau_statut'];
    $pdo->prepare("UPDATE candidat SET statut = ? WHERE id = ?")->execute([$nouveau_statut, $id]);
    // Historique
    enregistrer_historique_modification($pdo, 'candidat', $id, 'statut', $candidat['statut'] ?? '', $nouveau_statut, $_SESSION['user_id']);
    $_SESSION['feedback_statut'] = 'Statut mis à jour !';
    header("Location: candidat_detail?id=$id");
    exit();
}

// Gestion du changement de statut de candidature
if (isset($_POST['changer_statut_candidature'], $_POST['candidature_id'], $_POST['nouveau_statut_candidature'])) {
    $cid = (int)$_POST['candidature_id'];
    $new_statut = $_POST['nouveau_statut_candidature'];
    // Récupérer l'ancien statut
    $stmt = $pdo->prepare("SELECT statut FROM candidature WHERE id = ?");
    $stmt->execute([$cid]);
    $old_statut = $stmt->fetchColumn();
    $pdo->prepare("UPDATE candidature SET statut = ? WHERE id = ?")->execute([$new_statut, $cid]);
    // Historique
    enregistrer_historique_modification($pdo, 'candidature', $cid, 'statut', $old_statut, $new_statut, $_SESSION['user_id']);
    $_SESSION['feedback_statut_candidature'] = 'Statut de la candidature mis à jour !';
    header("Location: candidat_detail?id=$id");
    exit();
}
$feedback_statut_candidature = $_SESSION['feedback_statut_candidature'] ?? null;
unset($_SESSION['feedback_statut_candidature']);

require_once 'partials/header.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détail du candidat - CFP Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
</head>
<body class="font-sans bg-gray-50">
<div class="container mx-auto px-2 sm:px-4 md:px-6 py-6 sm:py-8">
    <a href="candidats" class="text-indigo-600 hover:underline mb-6 inline-block"><i class="fas fa-arrow-left mr-2"></i>Retour à la liste</a>
    <?php if (!empty($_SESSION['notification'])): ?>
      <div class="fixed top-4 right-4 z-50 bg-green-600 text-white px-6 py-3 rounded shadow-lg flex items-center gap-2">
        <i class="fas fa-bell"></i>
        <?= htmlspecialchars($_SESSION['notification']) ?>
      </div>
      <?php unset($_SESSION['notification']); ?>
    <?php endif; ?>
    <div class="bg-white rounded-xl shadow-lg p-4 sm:p-8 mb-8">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-2 break-words"><?= htmlspecialchars($candidat['prenom'] . ' ' . $candidat['nom']) ?></h1>
        <div class="text-gray-500 mb-4">ID #<?= $candidat['id'] ?></div>
        <?php if ($feedback_statut): ?>
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800 font-semibold flex items-center gap-2"><i class="fas fa-check-circle"></i><?= htmlspecialchars($feedback_statut) ?></div>
        <?php endif; ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-4">
            <div>
                <p><strong>Email :</strong> <?= htmlspecialchars($candidat['email']) ?></p>
                <p><strong>Téléphone :</strong> <?= htmlspecialchars($candidat['telephone']) ?></p>
                <p><strong>Sexe :</strong> <?= htmlspecialchars($candidat['sexe']) ?></p>
                <p><strong>Date de naissance :</strong> <?= htmlspecialchars($candidat['date_naissance']) ?></p>
                <p><strong>Ville :</strong> <?= htmlspecialchars($candidat['ville']) ?></p>
                <p><strong>Adresse :</strong> <?= htmlspecialchars($candidat['adresse']) ?></p>
            </div>
            <div>
                <p><strong>Nationalité :</strong> <?= htmlspecialchars($candidat['nationalite'] ?? '') ?></p>
                <p><strong>Profession :</strong> <?= htmlspecialchars($candidat['profession'] ?? '') ?></p>
                <p><strong>Niveau d'étude :</strong> <?= htmlspecialchars($candidat['niveau_etude'] ?? '') ?></p>
                <p><strong>Dernier diplôme :</strong> <?= htmlspecialchars($candidat['dernier_diplome'] ?? '') ?></p>
                <p><strong>Années d'expérience :</strong> <?= htmlspecialchars($candidat['annees_experience'] ?? '') ?></p>
            </div>
        </div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 mb-8">
        <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6">
            <h2 class="text-lg sm:text-xl font-bold mb-4">Candidatures</h2>
            <?php if ($feedback_statut_candidature): ?>
                <div class="mb-4 p-3 rounded bg-green-100 text-green-800 font-semibold flex items-center gap-2"><i class="fas fa-check-circle"></i><?= htmlspecialchars($feedback_statut_candidature) ?></div>
            <?php endif; ?>
            <?php if (empty($candidatures)): ?>
                <p class="text-gray-500">Aucune candidature.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                <ul class="divide-y divide-gray-200 min-w-[320px]">
                    <?php foreach($candidatures as $c): ?>
                        <li class="py-2 flex flex-col md:flex-row md:items-center md:gap-4">
                            <div class="flex-1">
                                <strong><?= htmlspecialchars($c['intitule']) ?></strong> (Session <?= htmlspecialchars($c['code_session']) ?>)
                            </div>
                            <div class="flex items-center gap-2 mt-2 md:mt-0">
                                <?php
                                $statut_c = $c['statut'];
                                $badge_classes = [
                                    'Reçue' => 'bg-blue-100 text-blue-800',
                                    'En évaluation' => 'bg-yellow-100 text-yellow-800',
                                    'Acceptée' => 'bg-green-100 text-green-800',
                                    'Liste attente' => 'bg-gray-200 text-gray-700',
                                    'Refusée' => 'bg-red-100 text-red-800',
                                    'Annulée' => 'bg-gray-300 text-gray-500',
                                ];
                                echo '<span class="px-3 py-1 rounded-full text-xs font-bold ' . ($badge_classes[$statut_c] ?? 'bg-gray-100 text-gray-700') . '">' . htmlspecialchars($statut_c) . '</span>';
                                ?>
                                <button onclick="document.getElementById('edit-candidature-<?= $c['id'] ?>').classList.toggle('hidden')" class="ml-2 px-2 py-1 rounded bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700 transition"><i class="fas fa-edit"></i></button>
                            </div>
                            <form id="edit-candidature-<?= $c['id'] ?>" method="post" class="mt-2 flex items-center gap-2 hidden">
                                <input type="hidden" name="candidature_id" value="<?= $c['id'] ?>">
                                <select name="nouveau_statut_candidature" class="form-select border border-gray-300 rounded px-2 py-1 text-sm">
                                    <?php
                                    $statuts_c = ['Reçue','En évaluation','Acceptée','Liste attente','Refusée','Annulée'];
                                    foreach ($statuts_c as $s) {
                                        echo '<option value="' . htmlspecialchars($s) . '"' . ($statut_c === $s ? ' selected' : '') . '>' . htmlspecialchars($s) . '</option>';
                                    }
                                    ?>
                                </select>
                                <button type="submit" name="changer_statut_candidature" class="px-3 py-1 rounded bg-green-600 text-white text-xs font-semibold hover:bg-green-700 transition"><i class="fas fa-check"></i></button>
                                <button type="button" onclick="document.getElementById('edit-candidature-<?= $c['id'] ?>').classList.add('hidden')" class="px-3 py-1 rounded bg-gray-300 text-gray-700 text-xs font-semibold hover:bg-gray-400 transition"><i class="fas fa-times"></i></button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>
                </div>
            <?php endif; ?>
        </div>
        <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6">
            <h2 class="text-lg sm:text-xl font-bold mb-4">Documents</h2>
            <?php if (empty($documents)): ?>
                <p class="text-gray-500">Aucun document.</p>
            <?php else: ?>
                <ul class="divide-y divide-gray-200">
                    <?php foreach($documents as $d): ?>
                        <li class="py-2 flex flex-col sm:flex-row items-center gap-4">
                            <div class="flex items-center gap-4">
                                <strong><?= htmlspecialchars($d['type_document']) ?></strong> :
                                <button type="button" onclick="openDocumentModal('<?= htmlspecialchars(addslashes($d['chemin'])) ?>')" class="text-indigo-600 hover:underline focus:outline-none">Voir</button>
                            </div>
                            <?php
                            $ext = strtolower(pathinfo($d['chemin'], PATHINFO_EXTENSION));
                            if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
                                echo '<img src="../../' . htmlspecialchars($d['chemin']) . '" alt="' . htmlspecialchars($d['type_document']) . '" class="h-16 max-w-full rounded shadow border">';
                            } elseif ($ext === 'pdf') {
                                echo '<span class="text-xs text-gray-400">PDF</span>';
                            }
                            ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <!-- Modale d'affichage du document -->
                <div id="document-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-70 hidden px-2">
                    <div class="relative bg-white rounded-lg shadow-xl max-w-2xl w-full p-2 sm:p-6 flex flex-col items-center">
                        <button onclick="closeDocumentModal()" class="absolute top-2 right-2 text-gray-600 hover:text-red-600 text-2xl font-bold">&times;</button>
                        <div id="document-modal-content" class="w-full flex justify-center items-center"></div>
                    </div>
                </div>
                <script>
                function openDocumentModal(path) {
                    const ext = path.split('.').pop().toLowerCase();
                    let content = '';
                    if (["jpg","jpeg","png","gif","webp"].includes(ext)) {
                        content = `<img src="../../${path}" alt="Document" class="max-h-[70vh] w-auto max-w-full rounded shadow">`;
                    } else if (ext === "pdf") {
                        content = `<embed src="../../${path}" type="application/pdf" class="w-full" style="height:70vh;" />`;
                    } else {
                        content = `<a href="../../${path}" target="_blank" class="text-indigo-600 underline">Télécharger le document</a>`;
                    }
                    document.getElementById('document-modal-content').innerHTML = content;
                    document.getElementById('document-modal').classList.remove('hidden');
                }
                function closeDocumentModal() {
                    document.getElementById('document-modal').classList.add('hidden');
                    document.getElementById('document-modal-content').innerHTML = '';
                }
                // Fermer la modale si on clique en dehors du contenu
                document.addEventListener('click', function(e) {
                    const modal = document.getElementById('document-modal');
                    if (!modal.classList.contains('hidden') && e.target === modal) {
                        closeDocumentModal();
                    }
                });
                </script>
            <?php endif; ?>
        </div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 mb-8">
        <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6">
            <h2 class="text-lg sm:text-xl font-bold mb-4">Absences</h2>
            <?php if (empty($absences)): ?>
                <p class="text-gray-500">Aucune absence.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                <ul class="divide-y divide-gray-200 min-w-[320px]">
                    <?php foreach($absences as $a): ?>
                        <li class="py-2">Module <strong><?= htmlspecialchars($a['module']) ?></strong> (Session <?= htmlspecialchars($a['code_session']) ?>) - <span class="text-gray-500">Date : <?= htmlspecialchars($a['date_absence']) ?><?= $a['justifiee'] ? ' (Justifiée)' : '' ?></span></li>
                    <?php endforeach; ?>
                </ul>
                </div>
            <?php endif; ?>
        </div>
        <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6">
            <h2 class="text-lg sm:text-xl font-bold mb-4">Résultats</h2>
            <?php if (empty($resultats)): ?>
                <p class="text-gray-500">Aucun résultat.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                <ul class="divide-y divide-gray-200 min-w-[320px]">
                    <?php foreach($resultats as $r): ?>
                        <li class="py-2">Évaluation <strong><?= htmlspecialchars($r['evaluation']) ?></strong> (Session <?= htmlspecialchars($r['code_session']) ?>) - <span class="text-gray-500">Note : <?= htmlspecialchars($r['note']) ?> / Appréciation : <?= htmlspecialchars($r['appreciation']) ?></span></li>
                    <?php endforeach; ?>
                </ul>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 mb-8">
        <h2 class="text-lg sm:text-xl font-bold mb-4">Historique des modifications</h2>
        <?php if (empty($historiques)): ?>
            <p class="text-gray-500">Aucune modification enregistrée.</p>
        <?php else: ?>
            <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600 min-w-[600px]">
                <thead class="bg-gray-100 text-xs text-gray-500 uppercase font-semibold">
                    <tr>
                        <th class="p-2">Date</th>
                        <th class="p-2">Utilisateur</th>
                        <th class="p-2">Champ</th>
                        <th class="p-2">Ancienne valeur</th>
                        <th class="p-2">Nouvelle valeur</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach($historiques as $h): ?>
                    <tr>
                        <td class="p-2 font-mono text-gray-500"><?= date('d/m/Y H:i:s', strtotime($h['date_modification'])) ?></td>
                        <td class="p-2"><?= htmlspecialchars($h['prenom'] . ' ' . $h['nom']) ?></td>
                        <td class="p-2"><?= htmlspecialchars($h['champ_modifie']) ?></td>
                        <td class="p-2"><?= htmlspecialchars($h['ancienne_valeur']) ?></td>
                        <td class="p-2"><?= htmlspecialchars($h['nouvelle_valeur']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<script>
// Affichage/masquage du formulaire de modification du statut
// (pour éviter le FOUC si JS est désactivé, le form est hidden par défaut)
</script>
</body>
</html> 