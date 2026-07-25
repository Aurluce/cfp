<?php
// =================================================================
// 1. LOGIQUE SERVEUR & API ENDPOINT
// =================================================================
session_start();

// --- Connexion à la base de données ---
require_once '../config/db.php';

function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: index');
        exit();
    }
}
require_login();

// --- API Endpoint pour toutes les actions CRUD via POST ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Accès non autorisé.']);
        exit();
    }

    $action = $_POST['action'];
    $pdo->beginTransaction();
    try {
        switch ($action) {
            case 'add_modules':
                $session_id = $_POST['session_id'];
                $module_ids = $_POST['module_ids'] ?? [];
                
                if (empty($module_ids)) {
                    throw new Exception("Aucun module sélectionné.");
                }
                
            // Vérifier si les modules existent déjà pour éviter les doublons
$stmt = $pdo->prepare("SELECT module_id FROM session_module WHERE session_id = ? AND module_id IN (".implode(',', array_fill(0, count($module_ids), '?')).")");
$stmt->execute(array_merge([$session_id], $module_ids));
$existing_modules = $stmt->fetchAll(PDO::FETCH_COLUMN);

                $new_module_ids = array_diff($module_ids, $existing_modules);
                
                if (empty($new_module_ids)) {
                    throw new Exception("Tous les modules sélectionnés sont déjà ajoutés à cette session.");
                }
                
                // Récupérer l'ordre maximum actuel
                $stmt_max = $pdo->prepare("SELECT MAX(ordre) FROM session_module WHERE session_id = ?");
                $stmt_max->execute([$session_id]);
                $ordre = ($stmt_max->fetchColumn() ?? 0) + 1;
                
                // Préparer la requête d'insertion
                $stmt = $pdo->prepare("INSERT INTO session_module (session_id, module_id, statut, ordre) VALUES (?, ?, 'Planifié', ?)");
                
                foreach ($new_module_ids as $module_id) {
                    $stmt->execute([$session_id, $module_id, $ordre++]);
                }
                
                echo json_encode([
                    'success' => true, 
                    'message' => count($new_module_ids) . ' module(s) ajouté(s) avec succès.',
                    'reload' => true
                ]);
                break;

            case 'update_assignment':
                $sql = "UPDATE session_module SET formateur_id=?, date_debut=?, date_fin=?, salle_id=? WHERE id=?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $_POST['formateur_id'] ?: null, 
                    $_POST['date_debut'] ?: null, 
                    $_POST['date_fin'] ?: null, 
                    $_POST['salle_id'] ?: null, 
                    $_POST['session_module_id']
                ]);
                echo json_encode([
                    'success' => true, 
                    'message' => 'Assignation mise à jour.',
                    'reload' => true
                ]);
                break;

            case 'update_order':
                $orderData = json_decode($_POST['order'], true);
                $sql = "UPDATE session_module SET ordre = ? WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                foreach ($orderData as $item) {
                    $stmt->execute([$item['order'], $item['id']]);
                }
                echo json_encode([
                    'success' => true, 
                    'message' => 'Ordre sauvegardé.'
                ]);
                break;

            case 'remove':
                $pdo->prepare("DELETE FROM session_module WHERE id = ?")->execute([$_POST['id']]);
                echo json_encode([
                    'success' => true, 
                    'message' => 'Module retiré de la session.',
                    'remove_id' => $_POST['id']
                ]);
                break;
                
            default:
                throw new Exception("Action non reconnue.");
        }
        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode([
            'success' => false, 
            'message' => 'Erreur serveur : ' . $e->getMessage()
        ]);
    }
    exit();
}

// --- Logique de base pour le chargement initial de la page ---
$pageTitle = "Planification des Sessions";
$session_id = $_GET['session_id'] ?? null;
$selected_session = null;
$session_modules = [];
$available_modules = [];
$formateurs = $pdo->query("SELECT id, nom, prenom FROM formateur ORDER BY nom, prenom")->fetchAll();
$salles = $pdo->query("SELECT id, nom FROM salle ORDER BY nom")->fetchAll();

if ($session_id) {
    $stmt = $pdo->prepare("SELECT s.*, f.intitule as formation_intitule, f.id as formation_id FROM session_formation s JOIN formation f ON s.formation_id = f.id WHERE s.id = ?");
    $stmt->execute([$session_id]);
    $selected_session = $stmt->fetch();
    
    if ($selected_session) {
        // Récupérer les modules de la session
        $stmt_modules = $pdo->prepare("
            SELECT sm.id, sm.ordre, sm.date_debut, sm.date_fin, sm.salle_id, 
                   m.intitule, m.duree_heures, 
                   f.id as formateur_id, f.nom as formateur_nom, f.prenom as formateur_prenom,
                   s.nom as salle_nom
            FROM session_module sm 
            JOIN module m ON sm.module_id = m.id 
            LEFT JOIN formateur f ON sm.formateur_id = f.id
            LEFT JOIN salle s ON sm.salle_id = s.id
            WHERE sm.session_id = ? 
            ORDER BY sm.ordre ASC, sm.id ASC
        ");
        $stmt_modules->execute([$session_id]);
        $session_modules = $stmt_modules->fetchAll();
        
        // Récupérer les modules disponibles non encore ajoutés
        $stmt_available = $pdo->prepare("
            SELECT id, intitule 
            FROM module 
            WHERE formation_id = ? 
            AND id NOT IN (
                SELECT module_id FROM session_module WHERE session_id = ?
            ) 
            ORDER BY ordre, intitule
        ");
        $stmt_available->execute([$selected_session['formation_id'], $session_id]);
        $available_modules = $stmt_available->fetchAll();
    }
}

$sessions_list = $pdo->query("
    SELECT id, code_session, (SELECT intitule FROM formation WHERE id=formation_id) as formation_intitule 
    FROM session_formation 
    WHERE statut IN ('Planifiée', 'En cours') 
    ORDER BY date_debut DESC
")->fetchAll();

require_once 'partials/header.php';
$currentPage = 'session_module';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - CFP Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <style>
        [data-cloak] { display: none !important; }
        .module-card { transition: all 0.3s ease; border-left: 4px solid transparent; }
        .module-card:hover { transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
        .module-card.assigned { border-left-color: #10b981; }
        .module-card.unassigned { border-left-color: #ef4444; }
        .badge { display: inline-flex; align-items: center; padding: 0.25rem 0.625rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 500; }
        .badge-success { background-color: #d1fae5; color: #065f46; }
        .badge-danger { background-color: #fee2e2; color: #b91c1c; }
        .modal-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background-color: rgba(0, 0, 0, 0.7); display: flex; justify-content: center; align-items: center; z-index: 1000; }
        .modal-content { background-color: white; border-radius: 0.5rem; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); width: 100%; max-width: 32rem; max-height: 90vh; overflow-y: auto; }
        .toast { position: fixed; bottom: 1.25rem; right: 1.25rem; padding: 1rem; border-radius: 0.5rem; color: white; display: flex; align-items: center; gap: 0.75rem; z-index: 1001; }
        .toast-success { background-color: #4f46e5; }
        .toast-error { background-color: #dc2626; }
        .sortable-ghost { background: #e0e7ff; opacity: 0.5; border: 2px dashed #6366f1; }
        .sortable-drag { opacity: 1 !important; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); transform: scale(1.02); }
    </style>
</head>
<body class="font-sans bg-gray-50">
    <div class="container mx-auto px-6 py-8" id="sessionModulesApp">
        <!-- En-tête -->
        <header class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
            <div>
                <h1 class="text-4xl font-extrabold text-gray-800 tracking-tight">Planification des Sessions</h1>
                <p class="text-gray-500 mt-1">Organisez les modules et assignez les formateurs pour chaque session.</p>
            </div>
            <form action="session_module" method="GET" class="relative w-full md:w-96">
                <select name="session_id" onchange="this.form.submit()" class="w-full pl-4 pr-10 py-2.5 border-2 border-gray-300 rounded-full bg-white shadow-sm appearance-none focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Sélectionner une session</option>
                    <?php foreach ($sessions_list as $s): ?>
                        <option value="<?= htmlspecialchars($s['id']) ?>" <?= ($session_id == $s['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($s['code_session'] . ' - ' . $s['formation_intitule']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none">
                    <i class="fas fa-chevron-down text-gray-400"></i>
                </div>
            </form>
        </header>

        <?php if ($session_id && $selected_session): ?>
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-700">Programme : <span class="text-indigo-600"><?= htmlspecialchars($selected_session['code_session']) ?></span></h2>
                    <p class="text-gray-500"><?= htmlspecialchars($selected_session['formation_intitule']) ?></p>
                </div>
                <button id="openAddModuleModal" class="btn-primary">
                    <i class="fas fa-plus mr-2"></i> Ajouter des modules
                </button>
            </div>

            <div id="moduleList" class="space-y-4">
                <?php if (empty($session_modules)): ?>
                    <div class="text-center py-10 text-gray-500 bg-white rounded-xl shadow-md">
                        <i class="fas fa-box-open fa-3x mb-3 text-gray-300"></i>
                        <p>Aucun module n'a été ajouté à cette session.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($session_modules as $module): ?>
                        <div data-id="<?= $module['id'] ?>" class="module-card <?= $module['formateur_id'] ? 'assigned' : 'unassigned' ?> bg-white rounded-lg shadow-md border border-gray-200 flex items-center p-4 transition-all">
                            <i class="fas fa-grip-vertical text-gray-300 mr-4 cursor-move"></i>
                            <div class="flex-grow">
                                <div class="flex items-center justify-between">
                                    <h3 class="font-bold text-gray-800"><?= htmlspecialchars($module['intitule']) ?></h3>
                                    <span class="badge <?= $module['formateur_id'] ? 'badge-success' : 'badge-danger' ?>">
                                        <?= $module['formateur_id'] ? 'Assigné' : 'Non assigné' ?>
                                    </span>
                                </div>
                                <div class="text-sm text-gray-600 flex items-center flex-wrap gap-x-4 gap-y-2 mt-2">
                                    <span class="flex items-center">
                                        <i class="fas fa-user-tie mr-2 text-indigo-400"></i>
                                        <span><?= $module['formateur_id'] ? htmlspecialchars($module['formateur_prenom'] . ' ' . $module['formateur_nom']) : 'Non assigné' ?></span>
                                    </span>
                                    <span class="flex items-center">
                                        <i class="fas fa-clock mr-2 text-green-400"></i>
                                        <span><?= htmlspecialchars($module['duree_heures'] ?? 'N/A') ?> heures</span>
                                    </span>
                                    <span class="flex items-center">
                                        <i class="fas fa-calendar-alt mr-2 text-blue-400"></i>
                                        <span>
                                            <?= $module['date_debut'] ? 'du ' . htmlspecialchars($module['date_debut']) . ' au ' . htmlspecialchars($module['date_fin']) : 'Dates non définies' ?>
                                        </span>
                                    </span>
                                    <?php if ($module['salle_id']): ?>
                                        <span class="flex items-center">
                                            <i class="fas fa-door-open mr-2 text-purple-400"></i>
                                            <span><?= htmlspecialchars($module['salle_nom'] ?? 'Salle non définie') ?></span>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 ml-4">
                                <button class="assign-module-btn px-4 py-2 text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-md transition-colors" 
                                        data-module-id="<?= $module['id'] ?>"
                                        data-module-intitule="<?= htmlspecialchars($module['intitule']) ?>"
                                        data-formateur-id="<?= $module['formateur_id'] ?? '' ?>"
                                        data-salle-id="<?= $module['salle_id'] ?? '' ?>"
                                        data-date-debut="<?= $module['date_debut'] ? htmlspecialchars($module['date_debut']) : '' ?>"
                                        data-date-fin="<?= $module['date_fin'] ? htmlspecialchars($module['date_fin']) : '' ?>">
                                    <i class="fas fa-edit mr-1"></i> Assigner
                                </button>
                                <button class="remove-module-btn px-4 py-2 text-sm font-bold text-white bg-red-600 hover:bg-red-700 rounded-md transition-colors" 
                                        data-module-id="<?= $module['id'] ?>">
                                    <i class="fas fa-trash-alt mr-1"></i> Retirer
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-20 text-gray-500 bg-white rounded-xl shadow-lg">
                <i class="fas fa-arrow-up fa-3x mb-4 text-indigo-400"></i>
                <h2 class="text-2xl font-bold text-gray-700">Commencez par sélectionner une session</h2>
                <p class="mt-2">Le programme des modules s'affichera ici.</p>
            </div>
        <?php endif; ?>

        <!-- Modale pour ajouter des modules -->
        <div id="addModuleModal" class="modal-overlay" style="display: none;">
            <div class="modal-content">
                <form id="addModulesForm">
                    <div class="p-6 border-b">
                        <h3 class="text-xl font-bold">Ajouter des modules à la session</h3>
                    </div>
                    <div class="p-6 max-h-96 overflow-y-auto space-y-2">
                        <?php if (empty($available_modules)): ?>
                            <p class="text-gray-500">Tous les modules de cette formation ont déjà été ajoutés.</p>
                        <?php else: ?>
                            <?php foreach ($available_modules as $mod): ?>
                                <label class="flex items-center p-3 rounded-md hover:bg-gray-50 border cursor-pointer transition-colors">
                                    <input type="checkbox" name="module_ids[]" value="<?= $mod['id'] ?>" class="mr-3 h-4 w-4 text-indigo-600 focus:ring-indigo-500">
                                    <span class="font-medium"><?= htmlspecialchars($mod['intitule']) ?></span>
                                </label>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <div class="p-4 bg-gray-50 border-t flex justify-end gap-4">
                        <button type="button" id="cancelAddModule" class="btn btn-secondary py-2 px-4">
                            Annuler
                        </button>
                        <button type="submit" class="btn btn-primary py-2 px-4" <?= empty($available_modules) ? 'disabled' : '' ?>>
                            Ajouter la sélection
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modale pour assigner un formateur et des dates -->
        <div id="assignmentModal" class="modal-overlay" style="display: none;">
            <div class="modal-content">
                <form id="assignmentForm">
                    <div class="p-6 border-b">
                        <h3 class="text-xl font-bold">Assigner le module: <span id="moduleTitle" class="text-indigo-600"></span></h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <input type="hidden" name="session_module_id" id="sessionModuleId">
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Formateur</label>
                            <select name="formateur_id" id="formateurSelect" class="w-full mt-1 p-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">-- Sélectionner un formateur --</option>
                                <?php foreach ($formateurs as $f): ?>
                                    <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['prenom'] . ' ' . $f['nom']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Salle (optionnel)</label>
                            <select name="salle_id" id="salleSelect" class="w-full mt-1 p-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">-- Sélectionner une salle --</option>
                                <?php foreach ($salles as $s): ?>
                                    <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['nom']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Date de début</label>
                                <input type="date" name="date_debut" id="dateDebut" class="w-full mt-1 p-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Date de fin</label>
                                <input type="date" name="date_fin" id="dateFin" class="w-full mt-1 p-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                        </div>
                    </div>
                    <div class="p-4 bg-gray-50 border-t flex justify-end gap-4">
                        <button type="button" id="cancelAssignment" class="btn btn-secondary py-2 px-4">
                            Annuler
                        </button>
                        <button type="submit" class="btn btn-primary py-2 px-4">
                            Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Toast de feedback -->
        <div id="toast" class="toast" style="display: none;">
            <i id="toastIcon" class="fas"></i>
            <span id="toastMessage"></span>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            const sessionId = <?= $session_id ? json_encode($session_id) : 'null' ?>;
            
            // Initialiser SortableJS
            if ($('#moduleList').length && $('#moduleList').children().length > 0) {
                new Sortable(document.getElementById('moduleList'), {
                    animation: 150,
                    ghostClass: 'sortable-ghost',
                    dragClass: 'sortable-drag',
                    handle: '.fa-grip-vertical',
                    onEnd: function() {
                        updateModuleOrder();
                    }
                });
            }
            
            // Gestion des modales
            $('#openAddModuleModal').click(function() {
                $('#addModuleModal').fadeIn();
            });
            
            $('#cancelAddModule').click(function() {
                $('#addModuleModal').fadeOut();
            });
            
            // Ouvrir la modale d'assignation
            $(document).on('click', '.assign-module-btn', function() {
                const moduleId = $(this).data('module-id');
                const moduleIntitule = $(this).data('module-intitule');
                const formateurId = $(this).data('formateur-id');
                const salleId = $(this).data('salle-id');
                const dateDebut = $(this).data('date-debut');
                const dateFin = $(this).data('date-fin');
                
                $('#sessionModuleId').val(moduleId);
                $('#moduleTitle').text(moduleIntitule);
                $('#formateurSelect').val(formateurId || '');
                $('#salleSelect').val(salleId || '');
                $('#dateDebut').val(dateDebut || '');
                $('#dateFin').val(dateFin || '');
                
                $('#assignmentModal').fadeIn();
            });
            
            // Fermer la modale d'assignation
            $('#cancelAssignment').click(function() {
                $('#assignmentModal').fadeOut();
            });
            
            // Soumettre le formulaire d'ajout de modules
            $('#addModulesForm').submit(function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                formData.append('action', 'add_modules');
                formData.append('session_id', sessionId);
                
                $.ajax({
                    url: 'session_module.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        try {
                            const data = typeof response === 'string' ? JSON.parse(response) : response;
                            showToast(data.success ? 'success' : 'error', data.message);
                            
                            if (data.success && data.reload) {
                                setTimeout(() => location.reload(), 1500);
                            }
                        } catch (e) {
                            showToast('error', 'Erreur lors du traitement de la réponse');
                            console.error(e);
                        }
                    },
                    error: function(xhr, status, error) {
                        showToast('error', 'Erreur de communication avec le serveur');
                        console.error(error);
                    }
                });
            });
            
            // Soumettre le formulaire d'assignation
            $('#assignmentForm').submit(function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                formData.append('action', 'update_assignment');
                
                $.ajax({
                    url: 'session_module.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        try {
                            const data = typeof response === 'string' ? JSON.parse(response) : response;
                            showToast(data.success ? 'success' : 'error', data.message);
                            
                            if (data.success && data.reload) {
                                setTimeout(() => location.reload(), 1500);
                            }
                        } catch (e) {
                            showToast('error', 'Erreur lors du traitement de la réponse');
                            console.error(e);
                        }
                    },
                    error: function(xhr, status, error) {
                        showToast('error', 'Erreur de communication avec le serveur');
                        console.error(error);
                    }
                });
            });
            
            // Gestion de la suppression de module
            $(document).on('click', '.remove-module-btn', function() {
                if (!confirm("Voulez-vous vraiment retirer ce module de la session ?")) return;
                
                const moduleId = $(this).data('module-id');
                const formData = new FormData();
                formData.append('action', 'remove');
                formData.append('id', moduleId);
                
                $.ajax({
                    url: 'session_module.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        try {
                            const data = typeof response === 'string' ? JSON.parse(response) : response;
                            showToast(data.success ? 'success' : 'error', data.message);
                            
                            if (data.success) {
                                if (data.remove_id) {
                                    $(`[data-id="${data.remove_id}"]`).fadeOut(300, function() {
                                        $(this).remove();
                                    });
                                } else if (data.reload) {
                                    setTimeout(() => location.reload(), 1500);
                                }
                            }
                        } catch (e) {
                            showToast('error', 'Erreur lors du traitement de la réponse');
                            console.error(e);
                        }
                    },
                    error: function(xhr, status, error) {
                        showToast('error', 'Erreur de communication avec le serveur');
                        console.error(error);
                    }
                });
            });
            
            // Mettre à jour l'ordre des modules
            function updateModuleOrder() {
                const orderData = [];
                $('#moduleList').children().each(function(index) {
                    orderData.push({
                        id: $(this).data('id'),
                        order: index + 1
                    });
                });
                
                const formData = new FormData();
                formData.append('action', 'update_order');
                formData.append('order', JSON.stringify(orderData));
                
                $.ajax({
                    url: 'session_module.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        try {
                            const data = typeof response === 'string' ? JSON.parse(response) : response;
                            if (!data.success) {
                                showToast('error', data.message || 'Erreur lors de la mise à jour de l\'ordre');
                            }
                        } catch (e) {
                            console.error(e);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            }
            
            // Afficher un toast
            function showToast(type, message) {
                const toast = $('#toast');
                const toastIcon = $('#toastIcon');
                const toastMessage = $('#toastMessage');
                
                toast.removeClass('toast-success toast-error');
                toast.addClass(type === 'success' ? 'toast-success' : 'toast-error');
                
                toastIcon.removeClass('fa-check-circle fa-exclamation-triangle');
                toastIcon.addClass(type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle');
                
                toastMessage.text(message);
                
                toast.fadeIn();
                setTimeout(() => toast.fadeOut(), 4000);
            }
        });
    </script>
</body>
</html>