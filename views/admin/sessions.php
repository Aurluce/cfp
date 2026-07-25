<?php
// =================================================================
// 1. LOGIQUE SERVEUR (APPROCHE CLASSIQUE)
// =================================================================
session_start();
// Remplacez par votre fichier de connexion. Pour cet exemple, il est inclus.
require_once '../config/db.php'; // Inclure la connexion BDD
function redirect($url) { header('Location: ' . $url); exit(); }
function require_login() { if (!isset($_SESSION['user_id'])) { redirect('index'); } }
require_login();

$pageTitle = "Gestion des Sessions";
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;
$feedback = $_SESSION['feedback'] ?? null;
unset($_SESSION['feedback']);

// --- TRAITEMENT DES ACTIONS ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'formation_id' => $_POST['formation_id'], 'modalite_id' => $_POST['modalite_id'], 'code_session' => trim($_POST['code_session']),
        'date_debut' => $_POST['date_debut'], 'date_fin' => $_POST['date_fin'], 'places_max' => $_POST['places_max'],
        'statut' => $_POST['statut'], 'formateur_principal_id' => empty($_POST['formateur_principal_id']) ? null : $_POST['formateur_principal_id'],
        'salle_id' => empty($_POST['salle_id']) ? null : $_POST['salle_id'], 'cout_session' => empty($_POST['cout_session']) ? null : $_POST['cout_session'],
        'notes' => $_POST['notes'] ?? ''
    ];
    $current_id = $_POST['id'] ?? null;
    try {
        if ($current_id) {
            $sql = "UPDATE session_formation SET formation_id=:formation_id, modalite_id=:modalite_id, code_session=:code_session, date_debut=:date_debut, date_fin=:date_fin, places_max=:places_max, statut=:statut, formateur_principal_id=:formateur_principal_id, salle_id=:salle_id, cout_session=:cout_session, notes=:notes WHERE id=:id";
            $data['id'] = $current_id;
            $_SESSION['feedback'] = ['type' => 'success', 'message' => 'Session mise à jour avec succès !'];
        } else {
            $sql = "INSERT INTO session_formation (formation_id, modalite_id, code_session, date_debut, date_fin, places_max, statut, formateur_principal_id, salle_id, cout_session, notes) VALUES (:formation_id, :modalite_id, :code_session, :date_debut, :date_fin, :places_max, :statut, :formateur_principal_id, :salle_id, :cout_session, :notes)";
            $_SESSION['feedback'] = ['type' => 'success', 'message' => 'Session créée avec succès !'];
        }
        $pdo->prepare($sql)->execute($data);
        redirect('sessions');
    } catch (PDOException $e) {
        $_SESSION['feedback'] = ['type' => 'error', 'message' => 'Erreur : ' . ($e->getCode() == 23000 ? 'Ce code de session existe déjà.' : $e->getMessage())];
        redirect('sessions?action=' . ($current_id ? 'edit&id=' . $current_id : 'add'));
    }
}

if ($action === 'delete' && $id) {
    try {
        $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM candidature WHERE session_id = ?");
        $stmt_check->execute([$id]);
        if ($stmt_check->fetchColumn() > 0) {
            $_SESSION['feedback'] = ['type' => 'error', 'message' => 'Impossible de supprimer, des candidatures sont liées à cette session.'];
        } else {
            $pdo->prepare("DELETE FROM session_formation WHERE id = ?")->execute([$id]);
            $_SESSION['feedback'] = ['type' => 'success', 'message' => 'Session supprimée.'];
        }
    } catch (PDOException $e) { $_SESSION['feedback'] = ['type' => 'error', 'message' => 'Erreur lors de la suppression.']; }
    redirect('sessions');
}

// --- RÉCUPÉRATION DES DONNÉES POUR L'AFFICHAGE ---
$formateurs_list = $pdo->query("SELECT id, nom, prenom FROM formateur ORDER BY nom, prenom")->fetchAll();
$statuts_list = ['Planifiée', 'Ouverte', 'Complète', 'En cours', 'Terminée', 'Annulée'];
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
        .btn-primary { @apply px-5 py-2.5 bg-gray-800 text-white hover:bg-gray-700 focus:ring-gray-500 transform hover:-translate-y-0.5; }
        .btn-secondary { @apply px-4 py-2.5 bg-gray-200 text-gray-800 hover:bg-gray-300 focus:ring-gray-400; }
        .btn-danger { @apply px-5 py-2.5 bg-red-600 text-white hover:bg-red-700 focus:ring-red-500 transform hover:-translate-y-0.5; }
        .form-label { @apply block text-sm font-semibold text-gray-700 mb-1; }
        .form-input, .form-select { @apply mt-1 block w-full rounded-md border-2 border-gray-200 bg-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 transition-all duration-200 py-2 px-3; }
        .card-action-btn { @apply flex-1 text-xs font-semibold py-2.5 rounded-lg transition-colors duration-200 flex items-center justify-center gap-2; }
    </style>
</head>
<body class="font-sans">
    <div x-data="{ isDeleteModalOpen: false, sessionToDelete: { id: null, name: '' } }" class="container mx-auto px-6 py-8">

        <header class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
            <div><h1 class="text-4xl font-extrabold text-gray-800 tracking-tight"><?= e($pageTitle) ?></h1><p class="text-gray-500 mt-1">Planifiez, suivez et gérez toutes vos sessions de formation.</p></div>
            <?php if ($action === 'list'): ?><a href="sessions?action=add" class="btn btn-primary flex-shrink-0"><i class="fas fa-plus mr-2"></i> Créer une session</a><?php endif; ?>
        </header>

        <?php if ($feedback): ?>
            <div class="p-4 mb-6 rounded-lg font-semibold text-white <?= $feedback['type'] === 'success' ? 'bg-green-500' : 'bg-red-500' ?>"><i class="fas <?= $feedback['type'] === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle' ?> mr-2"></i><?= e($feedback['message']) ?></div>
        <?php endif; ?>

        <?php if ($action === 'list'):
            $filter_statut = $_GET['statut'] ?? 'all';
            $filter_formateur_id = $_GET['formateur_id'] ?? 'all';

            $sql = "SELECT sf.*, f.intitule as formation_intitule, fo.nom as formateur_nom, fo.prenom as formateur_prenom FROM session_formation sf JOIN formation f ON sf.formation_id = f.id LEFT JOIN formateur fo ON sf.formateur_principal_id = fo.id";
            $conditions = []; $params = [];
            if ($filter_statut !== 'all') { $conditions[] = "sf.statut = :statut"; $params[':statut'] = $filter_statut; }
            if ($filter_formateur_id !== 'all') { $conditions[] = "sf.formateur_principal_id = :formateur_id"; $params[':formateur_id'] = $filter_formateur_id; }
            if (!empty($conditions)) { $sql .= " WHERE " . implode(" AND ", $conditions); }
            $sql .= " ORDER BY sf.date_debut DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $sessions = $stmt->fetchAll();
        ?>
            <!-- BARRE DE FILTRES -->
            <div class="mb-6 p-4 bg-white rounded-xl shadow-md border border-gray-200">
                <form action="sessions" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Filtrer par statut</label>
                        <select name="statut" class="w-full form-input"><option value="all">Tous les statuts</option><?php foreach($statuts_list as $s): ?><option value="<?= e($s) ?>" <?= ($filter_statut == $s) ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?></select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Filtrer par formateur</label>
                        <select name="formateur_id" class="w-full form-input"><option value="all">Tous les formateurs</option><?php foreach($formateurs_list as $f): ?><option value="<?= $f['id'] ?>" <?= ($filter_formateur_id == $f['id']) ? 'selected' : '' ?>><?= e($f['prenom'] . ' ' . $f['nom']) ?></option><?php endforeach; ?></select>
                    </div>
                    <div class="flex gap-2"><button type="submit" class="w-full btn bg-gray-800 text-white hover:bg-gray-700 py-2.5">Filtrer</button><a href="sessions" class="w-full btn bg-gray-200 text-gray-800 hover:bg-gray-300 py-2.5 text-center">Reset</a></div>
                </form>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                <?php if (empty($sessions)): ?>
                    <div class="col-span-full text-center py-10 text-gray-500"><i class="fas fa-calendar-times fa-3x mb-3 text-gray-300"></i><p>Aucune session ne correspond à ces critères.</p></div>
                <?php else: ?>
                    <?php foreach($sessions as $s): 
                        $remplissage = ($s['places_max'] > 0) ? ($s['places_reservees'] / $s['places_max']) * 100 : 0;
                        $remplissage_color = $remplissage >= 90 ? 'bg-red-500' : ($remplissage >= 60 ? 'bg-yellow-500' : 'bg-green-500');
                        $statut_color = [ 'Planifiée' => 'bg-gray-200 text-gray-800', 'Ouverte' => 'bg-green-200 text-green-800', 'Complète' => 'bg-yellow-200 text-yellow-800', 'En cours' => 'bg-blue-200 text-blue-800', 'Terminée' => 'bg-purple-200 text-purple-800', 'Annulée' => 'bg-red-200 text-red-800' ][$s['statut']] ?? 'bg-gray-200';
                    ?>
                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 flex flex-col transition-all duration-300 hover:shadow-2xl hover:-translate-y-1">
                        <div class="p-6 border-b-4" style="border-color: <?= $s['statut'] === 'En cours' ? '#34d399' : '#6366f1' ?>;">
                            <div class="flex justify-between items-start mb-2">
                                <span class="px-3 py-1 text-xs font-bold rounded-full <?= $statut_color ?>"><?= e($s['statut']) ?></span>
                                <span class="font-mono text-xs text-gray-500"><?= e($s['code_session']) ?></span>
                            </div>
                            <h3 class="font-bold text-xl text-gray-900"><?= e($s['formation_intitule']) ?></h3>
                            <p class="text-sm text-gray-500 mt-2"><i class="fas fa-calendar-alt mr-2"></i>Du <?= date('d M Y', strtotime($s['date_debut'])) ?> au <?= date('d M Y', strtotime($s['date_fin'])) ?></p>
                        </div>
                        <div class="p-6 flex-grow space-y-4">
                            <div class="flex items-center gap-3">
                                <?php
                                    $name = e($s['formateur_nom'] ?? 'N'); $hash = 0;
                                    for ($i = 0; $i < strlen($name); $i++) { $hash = ord($name[$i]) + (($hash << 5) - $hash); }
                                    $color = '#' . substr(str_pad(dechex($hash & 0x00FFFFFF), 6, '0', STR_PAD_LEFT), 0, 6);
                                ?>
                                <div class="h-10 w-10 rounded-full flex-shrink-0 flex items-center justify-center text-white font-bold" style="background-color: <?= $color ?>;">
                                    <?= e(substr($s['formateur_prenom'] ?? 'N', 0, 1) . substr($s['formateur_nom'] ?? 'A', 0, 1)) ?>
                                </div>
                                <div><p class="text-sm font-semibold text-gray-700"><?= e($s['formateur_prenom'] . ' ' . $s['formateur_nom'] ?: 'Formateur non assigné') ?></p><p class="text-xs text-gray-500">Formateur Principal</p></div>
                            </div>
                            <div>
                                <label class="text-xs font-bold text-gray-500">Remplissage</label>
                                <div class="flex items-center mt-1">
                                    <span class="w-16 text-sm font-semibold mr-2"><?= e($s['places_reservees']) ?>/<?= e($s['places_max']) ?></span>
                                    <div class="w-full bg-gray-200 rounded-full h-2.5"><div class="<?= $remplissage_color ?> h-2.5 rounded-full" style="width: <?= $remplissage ?>%"></div></div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 p-2 border-t flex items-center justify-center space-x-2">
                            <a href="session_module?session_id=<?= $s['id'] ?>" class="card-action-btn hover:bg-indigo-100 hover:text-indigo-700"><i class="fas fa-sitemap"></i> Planifier</a>
                            <a href="candidatures?session_id=<?= $s['id'] ?>" class="card-action-btn hover:bg-blue-100 hover:text-blue-700"><i class="fas fa-users"></i> Inscrits</a>
                            <a href="sessions?action=edit&id=<?= $s['id'] ?>" class="card-action-btn hover:bg-green-100 hover:text-green-700"><i class="fas fa-edit"></i> Modifier</a>
                            <button @click="isDeleteModalOpen = true; sessionToDelete = { id: <?= $s['id'] ?>, name: '<?= e(addslashes($s['code_session'])) ?>' }" class="card-action-btn hover:bg-red-100 hover:text-red-700"><i class="fas fa-trash"></i> Supprimer</button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php else: // 'add' ou 'edit'
            $session = null;
            if ($action === 'edit' && $id) {
                $stmt = $pdo->prepare("SELECT * FROM session_formation WHERE id = ?");
                $stmt->execute([$id]);
                $session = $stmt->fetch();
                if (!$session) { redirect('sessions'); }
            }
            $formations = $pdo->query("SELECT id, intitule FROM formation WHERE est_active = 1 ORDER BY intitule")->fetchAll();
            $modalites = $pdo->query("SELECT id, type, horaire_type, horaire_detail FROM modalite_formation ORDER BY type, horaire_type")->fetchAll();
            $salles = $pdo->query("SELECT id, nom, capacite FROM salle WHERE est_active = 1 ORDER BY nom")->fetchAll();
        ?>
            <div class="max-w-4xl mx-auto">
                <form action="sessions" method="POST" class="bg-white rounded-xl shadow-2xl overflow-hidden">
                    <div class="px-8 py-6 bg-gray-800"><h2 class="text-2xl font-bold text-white"><?= $action === 'add' ? 'Créer une nouvelle session' : 'Modifier la session' ?></h2></div>
                    <div class="p-8 space-y-6">
                        <input type="hidden" name="id" value="<?= e($session['id'] ?? '') ?>">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div><label class="form-label">Formation <span class="text-red-500">*</span></label><select name="formation_id" required class="form-select"><option value="">Sélectionnez...</option><?php foreach ($formations as $f): ?><option value="<?= $f['id'] ?>" <?= (($session['formation_id'] ?? '') == $f['id']) ? 'selected' : '' ?>><?= e($f['intitule']) ?></option><?php endforeach; ?></select></div>
                            <div><label class="form-label">Modalité <span class="text-red-500">*</span></label><select name="modalite_id" required class="form-select"><option value="">Sélectionnez...</option><?php foreach ($modalites as $m): ?><option value="<?= $m['id'] ?>" <?= (($session['modalite_id'] ?? '') == $m['id']) ? 'selected' : '' ?>><?= e($m['type'] . ' - ' . $m['horaire_type']) ?></option><?php endforeach; ?></select></div>
                            <div><label class="form-label">Code Session <span class="text-red-500">*</span></label><input type="text" name="code_session" value="<?= e($session['code_session'] ?? '') ?>" required class="form-input"></div>
                            <div><label class="form-label">Statut <span class="text-red-500">*</span></label><select name="statut" required class="form-select"><?php foreach ($statuts_list as $s): ?><option value="<?= $s ?>" <?= (($session['statut'] ?? 'Planifiée') == $s) ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></div>
                            <div><label class="form-label">Date de début <span class="text-red-500">*</span></label><input type="date" name="date_debut" value="<?= e($session['date_debut'] ?? '') ?>" required class="form-input"></div>
                            <div><label class="form-label">Date de fin <span class="text-red-500">*</span></label><input type="date" name="date_fin" value="<?= e($session['date_fin'] ?? '') ?>" required class="form-input"></div>
                            <div><label class="form-label">Places max <span class="text-red-500">*</span></label><input type="number" min="1" name="places_max" value="<?= e($session['places_max'] ?? '') ?>" required class="form-input"></div>
                            <div><label class="form-label">Coût (FCFA)</label><input type="number" step="1" name="cout_session" value="<?= e($session['cout_session'] ?? '') ?>" class="form-input"></div>
                            <div><label class="form-label">Formateur Principal</label><select name="formateur_principal_id" class="form-select"><option value="">Aucun</option><?php foreach ($formateurs_list as $f): ?><option value="<?= $f['id'] ?>" <?= (($session['formateur_principal_id'] ?? '') == $f['id']) ? 'selected' : '' ?>><?= e($f['prenom'] . ' ' . $f['nom']) ?></option><?php endforeach; ?></select></div>
                            <div><label class="form-label">Salle Principale</label><select name="salle_id" class="form-select"><option value="">Aucune</option><?php foreach ($salles as $s): ?><option value="<?= $s['id'] ?>" <?= (($session['salle_id'] ?? '') == $s['id']) ? 'selected' : '' ?>><?= e($s['nom']) ?></option><?php endforeach; ?></select></div>
                            <div class="md:col-span-2"><label class="form-label">Notes</label><textarea name="notes" rows="3" class="form-input"><?= e($session['notes'] ?? '') ?></textarea></div>
                        </div>
                    </div>
                    <div class="px-8 py-4 bg-gray-50 border-t flex justify-end gap-4"><a href="sessions" class="btn btn-secondary">Annuler</a><button type="submit" class="btn btn-primary"><i class="fas fa-save mr-2"></i>Enregistrer</button></div>
                </form>
            </div>
        <?php endif; ?>

        <template x-teleport="body">
            <div x-show="isDeleteModalOpen" @keydown.escape.prevent.stop="isDeleteModalOpen = false" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div x-show="isDeleteModalOpen" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-70 backdrop-blur-sm"></div>
                <div @click.away="isDeleteModalOpen = false" x-show="isDeleteModalOpen" x-transition class="relative w-full max-w-md bg-white rounded-xl shadow-2xl p-8 text-center">
                    <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 mb-4"><i class="fas fa-exclamation-triangle text-4xl text-red-500"></i></div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Confirmer la suppression</h3>
                    <p class="text-gray-500 mb-8">Supprimer la session <strong x-text="sessionToDelete.name"></strong> ? Cette action est définitive.</p>
                    <div class="flex justify-center space-x-4">
                        <button @click="isDeleteModalOpen = false" type="button" class="btn btn-secondary px-8 py-2.5">Annuler</button>
                        <a :href="'sessions?action=delete&id=' + sessionToDelete.id" class="btn btn-danger"><i class="fas fa-trash-alt mr-2"></i>Supprimer</a>
                    </div>
                </div>
            </div>
        </template>
    </div>
</body>
</html>