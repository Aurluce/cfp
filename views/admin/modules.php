<?php
// =================================================================
// 1. LOGIQUE SERVEUR & API ENDPOINT
// =================================================================
session_start();

// --- Connexion à la base de données (remplacez par votre require_once) ---
require_once '../config/db.php'; // Assurez-vous que le chemin est correct
// --------------------------------------------------------------------

// --- Fonctions utilitaires ---
// function e($string) { return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8'); }
function require_login() { if (!isset($_SESSION['user_id'])) { header('Location: index'); exit(); } }
require_login();

// --- API Endpoint pour toutes les actions CRUD via POST ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    $action = $_POST['action'];

    try {
        switch ($action) {
            case 'get':
                $stmt = $pdo->prepare("SELECT * FROM module WHERE id = ?");
                $stmt->execute([$_POST['id']]);
                $module = $stmt->fetch();
                echo json_encode($module ? ['success' => true, 'data' => $module] : ['success' => false, 'message' => 'Module non trouvé.']);
                break;
            
            case 'add':
            case 'update':
                $data = [
                    ':formation_id' => $_POST['formation_id'],
                    ':intitule' => $_POST['intitule'],
                    ':description' => $_POST['description'],
                    ':duree_heures' => $_POST['duree_heures'] ?: null,
                    ':ordre' => $_POST['ordre'] ?: null,
                    ':prerequis' => $_POST['prerequis']
                ];
                if ($action === 'add') {
                    $sql = "INSERT INTO module (formation_id, intitule, description, duree_heures, ordre, prerequis) VALUES (:formation_id, :intitule, :description, :duree_heures, :ordre, :prerequis)";
                    $_SESSION['feedback'] = ['type' => 'success', 'message' => 'Module ajouté avec succès !'];
                } else {
                    $sql = "UPDATE module SET formation_id=:formation_id, intitule=:intitule, description=:description, duree_heures=:duree_heures, ordre=:ordre, prerequis=:prerequis WHERE id=:id";
                    $data[':id'] = $_POST['id'];
                    $_SESSION['feedback'] = ['type' => 'success', 'message' => 'Module mis à jour avec succès !'];
                }
                $pdo->prepare($sql)->execute($data);
                echo json_encode(['success' => true]);
                break;

            case 'delete':
                $id = $_POST['id'];
                $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM session_module WHERE module_id = ?");
                $stmt_check->execute([$id]);
                if ($stmt_check->fetchColumn() > 0) {
                    echo json_encode(['success' => false, 'message' => 'Impossible de supprimer, ce module est utilisé dans des sessions.']);
                } else {
                    $pdo->prepare("DELETE FROM module WHERE id = ?")->execute([$id]);
                    echo json_encode(['success' => true, 'message' => 'Module supprimé.']);
                }
                break;
        }
    } catch (PDOException $e) {
        // Pour l'API, on renvoie une erreur JSON
        echo json_encode(['success' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()]);
    }
    exit();
}

// --- Logique de base pour le chargement initial de la page ---
$pageTitle = "Gestion des Modules";
$feedback = $_SESSION['feedback'] ?? null;
unset($_SESSION['feedback']);
$filter_formation_id = $_GET['formation_id'] ?? 'all';

$sql = "SELECT m.*, f.intitule as formation_intitule FROM module m JOIN formation f ON m.formation_id = f.id";
$params = [];
if ($filter_formation_id !== 'all') {
    $sql .= " WHERE m.formation_id = ?";
    $params[] = $filter_formation_id;
}
$sql .= " ORDER BY f.intitule, m.ordre, m.intitule";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$modules = $stmt->fetchAll();

$formations = $pdo->query("SELECT id, intitule FROM formation ORDER BY intitule")->fetchAll();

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
        .form-input, .form-textarea, .form-select { @apply mt-1 block w-full rounded-md border-2 border-gray-200 bg-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 transition-all duration-200 py-2 px-3; }
        .line-clamp-1 { overflow: hidden; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; }
    </style>
</head>
<body class="font-sans">
    <div x-data="modulesPage(<?= htmlspecialchars(json_encode($modules)) ?>, '<?= $filter_formation_id ?>')" class="container mx-auto px-6 py-8">

        <header class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
            <div>
                <h1 class="text-4xl font-extrabold text-gray-800 tracking-tight">Modules de Formation</h1>
                <p class="text-gray-500 mt-1">Structurez le contenu de chaque formation.</p>
            </div>
            <div class="w-full md:w-auto flex items-center gap-4">
                <form action="modules" method="GET" class="relative flex-grow">
                    <select name="formation_id" onchange="this.form.submit()" class="pl-4 pr-10 py-2.5 border-2 border-gray-300 rounded-full bg-white shadow-sm appearance-none focus:outline-none focus:ring-2 focus:ring-indigo-500 w-full">
                        <option value="all">Toutes les formations</option>
                        <?php foreach($formations as $f): ?>
                        <option value="<?= $f['id'] ?>" <?= ($filter_formation_id == $f['id']) ? 'selected' : '' ?>><?= e($f['intitule']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none"><i class="fas fa-chevron-down text-gray-400"></i></div>
                </form>
                <button @click="openAddModal()" class="btn btn-primary flex-shrink-0"><i class="fas fa-plus mr-2"></i> Ajouter</button>
            </div>
        </header>

        <!-- FEEDBACK (notification) -->
        <?php if ($feedback): ?>
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" x-transition.opacity class="p-4 mb-6 rounded-lg font-semibold text-white <?= $feedback['type'] === 'success' ? 'bg-green-500' : 'bg-red-500' ?>">
                <i class="fas <?= $feedback['type'] === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle' ?> mr-2"></i>
                <?= e($feedback['message']) ?>
            </div>
        <?php endif; ?>

        <!-- TABLEAU DES MODULES -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-600">
                    <thead class="bg-gray-100 text-xs text-gray-500 uppercase font-semibold">
                        <tr>
                            <th class="p-4 w-16 text-center">Ordre</th>
                            <th class="p-4">Module</th>
                            <th class="p-4">Formation Parente</th>
                            <th class="p-4 text-center">Durée (h)</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <template x-if="allModules.length === 0">
                            <tr><td colspan="5" class="text-center py-10 text-gray-500"><i class="fas fa-cubes fa-3x mb-3 text-gray-300"></i><p>Aucun module trouvé pour cette sélection.</p></td></tr>
                        </template>
                        <template x-for="module in allModules" :key="module.id">
                            <tr class="hover:bg-gray-50">
                                <td class="p-4 text-center"><span class="inline-block bg-gray-200 text-gray-700 font-bold rounded-md px-3 py-1" x-text="module.ordre || '-'"></span></td>
                                <td class="p-4"><div class="font-bold text-gray-800" x-text="module.intitule"></div><p class="text-xs text-gray-500 line-clamp-1" x-text="module.description"></p></td>
                                <td class="p-4"><a :href="'formations?action=edit&id=' + module.formation_id" class="text-indigo-600 hover:underline" x-text="module.formation_intitule"></a></td>
                                <td class="p-4 text-center font-semibold text-gray-700" x-text="module.duree_heures || 'N/A'"></td>
                                <td class="p-4 text-right space-x-2">
                                    <button @click="openEditModal(module.id)" class="px-3 py-2 text-xs font-bold text-gray-700 hover:bg-gray-200 rounded-md"><i class="fas fa-edit"></i> Modifier</button>
                                    <button @click="openDeleteModal(module.id, module.intitule)" class="px-3 py-2 text-xs font-bold text-red-600 hover:bg-red-100 rounded-md"><i class="fas fa-trash"></i> Supprimer</button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MODALES -->
        <template x-teleport="body">
            <!-- Modale de formulaire (Ajout/Modif) -->
            <div x-show="isFormModalOpen" @keydown.escape.prevent.stop="isFormModalOpen = false" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div x-show="isFormModalOpen" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-70 backdrop-blur-sm"></div>
                <form @submit.prevent="saveModule()" x-show="isFormModalOpen" x-transition class="relative w-full max-w-2xl bg-white rounded-xl shadow-2xl flex flex-col max-h-[95vh]">
                    <div class="px-8 py-5 border-b"><h2 class="text-xl font-bold text-gray-800" x-text="modalTitle"></h2></div>
                    <div class="p-8 space-y-4 overflow-y-auto">
                        <input type="hidden" name="id" x-model="formData.id">
                        <div><label class="form-label">Formation Parente <span class="text-red-500">*</span></label><select name="formation_id" required class="form-select" x-model="formData.formation_id"><option value="">Sélectionnez...</option><?php foreach($formations as $f): ?><option value="<?= $f['id'] ?>"><?= e($f['intitule']) ?></option><?php endforeach; ?></select></div>
                        <div><label class="form-label">Intitulé du module <span class="text-red-500">*</span></label><input type="text" name="intitule" x-model="formData.intitule" required class="form-input"></div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div><label class="form-label">Durée (heures)</label><input type="number" name="duree_heures" x-model="formData.duree_heures" class="form-input"></div>
                            <div><label class="form-label">Ordre d'apparition</label><input type="number" name="ordre" x-model="formData.ordre" class="form-input"></div>
                        </div>
                        <div><label class="form-label">Description</label><textarea name="description" rows="3" x-model="formData.description" class="form-textarea"></textarea></div>
                        <div><label class="form-label">Prérequis</label><textarea name="prerequis" rows="2" x-model="formData.prerequis" class="form-textarea"></textarea></div>
                    </div>
                    <div class="px-8 py-4 bg-gray-50 border-t flex justify-end gap-4">
                        <button type="button" @click="isFormModalOpen = false" class="btn btn-secondary py-2 px-4">Annuler</button>
                        <button type="submit" class="btn btn-primary py-2 px-4" :disabled="isLoading"><span x-show="!isLoading"><i class="fas fa-save mr-2"></i>Enregistrer</span><span x-show="isLoading">Enregistrement...</span></button>
                    </div>
                </form>
            </div>
            <!-- Modale de confirmation de suppression -->
            <div x-show="isDeleteModalOpen" @keydown.escape.prevent.stop="isDeleteModalOpen = false" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div x-show="isDeleteModalOpen" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-70 backdrop-blur-sm"></div>
                <div @click.away="isDeleteModalOpen = false" x-show="isDeleteModalOpen" x-transition class="relative w-full max-w-md bg-white rounded-xl shadow-2xl p-8 text-center">
                    <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 mb-4"><i class="fas fa-exclamation-triangle text-4xl text-red-500"></i></div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Confirmer la suppression</h3>
                    <p class="text-gray-500 mb-8">Supprimer le module <strong x-text="moduleToDelete.name"></strong> ? Cette action est définitive.</p>
                    <div class="flex justify-center space-x-4">
                        <button @click="isDeleteModalOpen = false" type="button" class="btn btn-secondary px-8 py-2.5">Annuler</button>
                        <button @click="confirmDelete()" type="button" class="btn btn-danger" :disabled="isLoading"><span x-show="!isLoading"><i class="fas fa-trash-alt mr-2"></i>Supprimer</span><span x-show="isLoading">Suppression...</span></button>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <script>
        function modulesPage(initialModules, initialFilter) {
            return {
                allModules: initialModules, isLoading: false,
                isFormModalOpen: false, modalTitle: '', formData: {},
                isDeleteModalOpen: false, moduleToDelete: { id: null, name: '' },
                
                openAddModal() { this.modalTitle = 'Ajouter un module'; this.formData = { id: '', formation_id: initialFilter !== 'all' ? initialFilter : '' }; this.isFormModalOpen = true; },
                async openEditModal(moduleId) {
                    this.modalTitle = 'Modifier le module';
                    const result = await this.fetchModule(moduleId);
                    if (result.success) { this.formData = result.data; this.isFormModalOpen = true; }
                },
                openDeleteModal(id, name) { this.moduleToDelete = { id, name }; this.isDeleteModalOpen = true; },

                async saveModule() {
                    this.isLoading = true;
                    const body = new FormData(event.target);
                    body.append('action', this.formData.id ? 'update' : 'add');
                    body.append('id', this.formData.id); // Assurer que l'id est bien envoyé
                    
                    try {
                        const response = await fetch('modules.php', { method: 'POST', body });
                        const result = await response.json();
                        if (result.success) {
                             window.location.reload(); // La solution la plus simple pour mettre à jour la liste filtrée
                        } else { alert('Erreur: ' + result.message); }
                    } catch (error) { alert('Une erreur de communication est survenue.'); }
                    finally { this.isLoading = false; this.isFormModalOpen = false; }
                },
                
                async confirmDelete() {
                    this.isLoading = true;
                    const body = new FormData(); body.append('action', 'delete'); body.append('id', this.moduleToDelete.id);
                    try {
                        const response = await fetch('modules.php', { method: 'POST', body });
                        const result = await response.json();
                        if (result.success) {
                            this.allModules = this.allModules.filter(m => m.id != this.moduleToDelete.id);
                            this.isDeleteModalOpen = false;
                        } else { alert('Erreur: ' + result.message); }
                    } catch (error) { alert('Une erreur est survenue.'); }
                    finally { this.isLoading = false; }
                },

                async fetchModule(id) {
                    try {
                        const body = new FormData(); body.append('action', 'get'); body.append('id', id);
                        const response = await fetch('modules.php', { method: 'POST', body });
                        return await response.json();
                    } catch (error) { alert('Erreur de chargement.'); return { success: false }; }
                }
            }
        }
    </script>
</body>
</html>