<?php
// =================================================================
// 1. LOGIQUE SERVEUR & API ENDPOINT
// =================================================================
session_start();

// --- Connexion à la base de données (remplacez par votre require_once) ---
require_once '../config/db.php'; // Assurez-vous que le chemin est correct
// --- API Endpoint pour toutes les actions CRUD via POST ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!isset($_SESSION['user_id'])) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Accès non autorisé.']);
        exit();
    }
    
    $action = $_POST['action'];
    header('Content-Type: application/json');

    try {
        switch ($action) {
            case 'get':
                $stmt = $pdo->prepare("SELECT * FROM salle WHERE id = ?");
                $stmt->execute([$_POST['id']]);
                $salle = $stmt->fetch();
                echo json_encode($salle ? ['success' => true, 'data' => $salle] : ['success' => false, 'message' => 'Salle non trouvée.']);
                break;
            
            case 'add':
                $sql = "INSERT INTO salle (nom, capacite, equipements, localisation, est_active) VALUES (?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$_POST['nom'], $_POST['capacite'], $_POST['equipements'], $_POST['localisation'], isset($_POST['est_active']) && $_POST['est_active'] == '1' ? 1 : 0]);
                $lastId = $pdo->lastInsertId();
                $stmt = $pdo->prepare("SELECT * FROM salle WHERE id = ?");
                $stmt->execute([$lastId]);
                echo json_encode(['success' => true, 'message' => 'Salle ajoutée avec succès !', 'salle' => $stmt->fetch()]);
                break;

            case 'update':
                $sql = "UPDATE salle SET nom=?, capacite=?, equipements=?, localisation=?, est_active=? WHERE id=?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$_POST['nom'], $_POST['capacite'], $_POST['equipements'], $_POST['localisation'], isset($_POST['est_active']) && $_POST['est_active'] == '1' ? 1 : 0, $_POST['id']]);
                $stmt = $pdo->prepare("SELECT * FROM salle WHERE id = ?");
                $stmt->execute([$_POST['id']]);
                echo json_encode(['success' => true, 'message' => 'Salle mise à jour avec succès !', 'salle' => $stmt->fetch()]);
                break;

            case 'delete':
                $id = $_POST['id'];
                $stmt_check1 = $pdo->prepare("SELECT COUNT(*) FROM session_formation WHERE salle_id = ?");
                $stmt_check1->execute([$id]);
                $stmt_check2 = $pdo->prepare("SELECT COUNT(*) FROM session_module WHERE salle_id = ?");
                $stmt_check2->execute([$id]);

                if ($stmt_check1->fetchColumn() > 0 || $stmt_check2->fetchColumn() > 0) {
                    echo json_encode(['success' => false, 'message' => 'Impossible de supprimer, cette salle est utilisée dans des sessions.']);
                } else {
                    $pdo->prepare("DELETE FROM salle WHERE id = ?")->execute([$id]);
                    echo json_encode(['success' => true, 'message' => 'Salle supprimée.']);
                }
                break;
        }
    } catch (PDOException $e) { echo json_encode(['success' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()]); }
    exit();
}

// --- Logique de base pour le chargement initial de la page ---
if (!isset($_SESSION['user_id'])) { header('Location: index'); exit(); }

$pageTitle = "Gestion des Salles";
$salles = $pdo->query("SELECT * FROM salle ORDER BY nom")->fetchAll();
// function e($string) { return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8'); }
require_once 'partials/header.php'; // Inclure la sidebar
$pageTitle = "Gestion des Salles";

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
        .line-clamp-2 { overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
    </style>
</head>
<body class="font-sans">
    <div x-data="sallesPage(<?= htmlspecialchars(json_encode($salles)) ?>)" class="container mx-auto px-6 py-8">

        <header class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
            <div>
                <h1 class="text-4xl font-extrabold text-gray-800 tracking-tight">Gestion des Salles</h1>
                <p class="text-gray-500 mt-1">Gérez les espaces physiques pour vos formations.</p>
            </div>
            <button @click="openAddModal()" class="btn btn-primary flex-shrink-0"><i class="fas fa-plus mr-2"></i> Ajouter une salle</button>
        </header>

        <!-- GRILLE DES SALLES -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <template x-for="salle in allSalles" :key="salle.id">
                <div class="bg-white rounded-xl shadow-lg border border-gray-200 flex flex-col transition-all duration-300 hover:shadow-2xl hover:-translate-y-1">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div class="w-12 h-12 rounded-lg bg-green-100 text-green-600 flex items-center justify-center text-2xl">
                                <i class="fas fa-door-open"></i>
                            </div>
                             <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold" :class="salle.est_active == 1 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'">
                                <i class="fas fa-circle text-xs"></i> <span x-text="salle.est_active == 1 ? 'Active' : 'Inactive'"></span>
                            </span>
                        </div>
                        <h3 class="font-bold text-xl text-gray-900" x-text="salle.nom"></h3>
                        <p class="text-sm text-gray-500" x-text="salle.localisation || 'Localisation non définie'"></p>
                    </div>
                     <div class="px-6 pt-0 flex-grow text-sm text-gray-600 space-y-2">
                         <p><i class="fas fa-users fa-fw mr-2 text-gray-400"></i>Capacité de <strong x-text="salle.capacite"></strong> personnes</p>
                         <p class="line-clamp-2"><i class="fas fa-tv fa-fw mr-2 text-gray-400"></i><span x-text="salle.equipements || 'Aucun équipement listé'"></span></p>
                    </div>
                    <div class="p-2 mt-4 bg-gray-50 border-t flex items-center justify-center space-x-2">
                         <button @click="openEditModal(salle.id)" class="flex-1 py-2 px-4 text-xs font-bold text-gray-700 hover:bg-gray-200 rounded-md flex items-center justify-center gap-2"><i class="fas fa-edit"></i>Modifier</button>
                         <button @click="openDeleteModal(salle.id, salle.nom)" class="flex-1 py-2 px-4 text-xs font-bold text-red-600 hover:bg-red-100 rounded-md flex items-center justify-center gap-2"><i class="fas fa-trash"></i>Supprimer</button>
                    </div>
                </div>
            </template>
        </div>

        <!-- MODALES -->
        <template x-teleport="body">
            <!-- Modale de formulaire (Ajout/Modif) -->
            <div x-show="isFormModalOpen" @keydown.escape.prevent.stop="isFormModalOpen = false" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div x-show="isFormModalOpen" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-70 backdrop-blur-sm"></div>
                <form @submit.prevent="saveSalle()" x-show="isFormModalOpen" x-transition class="relative w-full max-w-lg bg-white rounded-xl shadow-2xl flex flex-col">
                    <div class="px-8 py-5 border-b"><h2 class="text-xl font-bold text-gray-800" x-text="modalTitle"></h2></div>
                    <div class="p-8 space-y-4">
                        <input type="hidden" name="id" x-model="formData.id">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div><label class="form-label">Nom de la salle <span class="text-red-500">*</span></label><input type="text" name="nom" x-model="formData.nom" required class="form-input"></div>
                            <div><label class="form-label">Capacité <span class="text-red-500">*</span></label><input type="number" name="capacite" x-model="formData.capacite" required min="1" class="form-input"></div>
                        </div>
                        <div><label class="form-label">Localisation</label><input type="text" name="localisation" x-model="formData.localisation" class="form-input" placeholder="ex: Bâtiment A, 1er étage"></div>
                        <div><label class="form-label">Équipements</label><textarea name="equipements" rows="3" x-model="formData.equipements" class="form-textarea" placeholder="ex: Vidéoprojecteur, Tableau blanc, PC..."></textarea></div>
                        <div><label class="flex items-center"><input type="checkbox" name="est_active" value="1" x-model="formData.est_active" class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500"><span class="ml-2 text-sm text-gray-700">Salle active et disponible</span></label></div>
                    </div>
                    <div class="px-8 py-4 bg-gray-50 border-t flex justify-end gap-4">
                        <button type="button" @click="isFormModalOpen = false" class="btn btn-secondary">Annuler</button>
                        <button type="submit" class="btn btn-primary" :disabled="isLoading"><span x-show="!isLoading"><i class="fas fa-save mr-2"></i>Enregistrer</span><span x-show="isLoading">Enregistrement...</span></button>
                    </div>
                </form>
            </div>
            
            <!-- Modale de confirmation de suppression -->
            <div x-show="isDeleteModalOpen" @keydown.escape.prevent.stop="isDeleteModalOpen = false" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div x-show="isDeleteModalOpen" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-70 backdrop-blur-sm"></div>
                <div @click.away="isDeleteModalOpen = false" x-show="isDeleteModalOpen" x-transition class="relative w-full max-w-md bg-white rounded-xl shadow-2xl p-8 text-center">
                    <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 mb-4"><i class="fas fa-exclamation-triangle text-4xl text-red-500"></i></div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Confirmer la suppression</h3>
                    <p class="text-gray-500 mb-8">Supprimer la salle <strong x-text="salleToDelete.name"></strong> ? Cette action est définitive.</p>
                    <div class="flex justify-center space-x-4">
                        <button @click="isDeleteModalOpen = false" type="button" class="btn btn-secondary px-8 py-2.5">Annuler</button>
                        <button @click="confirmDelete()" type="button" class="btn btn-danger" :disabled="isLoading"><span x-show="!isLoading"><i class="fas fa-trash-alt mr-2"></i>Supprimer</span><span x-show="isLoading">Suppression...</span></button>
                    </div>
                </div>
            </div>

             <!-- Modale de feedback (Toast) -->
            <div x-show="feedback.show" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="transform translate-y-full opacity-0" x-transition:enter-end="transform translate-y-0 opacity-100" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="transform translate-y-0 opacity-100" x-transition:leave-end="transform translate-y-full opacity-0" class="fixed bottom-5 right-5 z-[100]">
                <div class="p-4 rounded-lg shadow-2xl text-white flex items-center gap-3" :class="feedback.type === 'success' ? 'bg-gray-800' : 'bg-red-600'">
                    <i :class="feedback.type === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-triangle'"></i><span x-text="feedback.message" class="font-semibold"></span>
                </div>
            </div>
        </template>
    </div>

    <script>
        function sallesPage(initialSalles) {
            return {
                allSalles: initialSalles, isLoading: false,
                isFormModalOpen: false, modalTitle: '', formData: {},
                isDeleteModalOpen: false, salleToDelete: { id: null, name: '' },
                feedback: { show: false, message: '', type: '' },

                openAddModal() { this.modalTitle = 'Ajouter une salle'; this.formData = { id: '', est_active: true }; this.isFormModalOpen = true; },
                async openEditModal(salleId) {
                    this.modalTitle = 'Modifier la salle';
                    const result = await this.fetchSalle(salleId);
                    if (result.success) { this.formData = result.data; this.isFormModalOpen = true; }
                },
                openDeleteModal(id, name) { this.salleToDelete = { id, name }; this.isDeleteModalOpen = true; },

                async saveSalle() {
                    this.isLoading = true;
                    const action = this.formData.id ? 'update' : 'add';
                    const body = new FormData();
                    body.append('action', action);
                    // Conversion de la checkbox boolean/null en '1' ou '0'
                    this.formData.est_active = this.formData.est_active ? '1' : '0';
                    for (const key in this.formData) { body.append(key, this.formData[key] || ''); }
                    
                    const result = await this.sendRequest('salles.php', body);
                    if (result && result.success) {
                        this.showFeedback('success', result.message);
                        if (action === 'add') { this.allSalles.unshift(result.salle); } 
                        else {
                            const index = this.allSalles.findIndex(s => s.id == this.formData.id);
                            if (index !== -1) this.allSalles[index] = result.salle;
                        }
                        this.isFormModalOpen = false;
                    }
                    this.isLoading = false;
                },
                
                async confirmDelete() {
                    this.isLoading = true;
                    const body = new FormData(); body.append('action', 'delete'); body.append('id', this.salleToDelete.id);
                    const result = await this.sendRequest('salles.php', body);
                    if (result && result.success) {
                        this.showFeedback('success', result.message);
                        this.allSalles = this.allSalles.filter(s => s.id != this.salleToDelete.id);
                        this.isDeleteModalOpen = false;
                    }
                    this.isLoading = false;
                },

                async fetchSalle(id) {
                    const body = new FormData(); body.append('action', 'get'); body.append('id', id);
                    return await this.sendRequest('salles.php', body);
                },

                async sendRequest(url, body) {
                    try {
                        const response = await fetch(url, { method: 'POST', body });
                        if (!response.ok) throw new Error('Erreur réseau ou serveur.');
                        const result = await response.json();
                        if (!result.success) { this.showFeedback('error', result.message); }
                        return result;
                    } catch (error) { this.showFeedback('error', 'Erreur de communication.'); return { success: false }; }
                },

                showFeedback(type, message) {
                    this.feedback = { show: true, type, message };
                    setTimeout(() => { this.feedback.show = false; }, 4000);
                }
            }
        }
    </script>
</body>
</html>