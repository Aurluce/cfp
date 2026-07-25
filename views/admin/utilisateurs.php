<?php
// =================================================================
// 1. LOGIQUE SERVEUR & API ENDPOINT
// =================================================================
session_start();

// --- Connexion à la base de données (remplacez par votre require_once) ---
require_once '../config/db.php'; // Assurez-vous que le chemin est correct
// --- Fonctions et sécurité ---
function require_login() { if (!isset($_SESSION['user_id'])) { header('Location: index'); exit(); } }
require_login();

// --- Récupérer les infos de l'utilisateur connecté pour les permissions ---
$currentUserStmt = $pdo->prepare("SELECT role, date_creation FROM utilisateur WHERE id = ?");
$currentUserStmt->execute([$_SESSION['user_id']]);
$currentUser = $currentUserStmt->fetch();
$isAdmin = ($currentUser && ($currentUser['role'] === 'Admin' || $currentUser['role'] === 'Direction'));

// --- API Endpoint pour toutes les actions CRUD via POST ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    if (!$isAdmin) { echo json_encode(['success' => false, 'message' => 'Action non autorisée.']); exit(); }
    
    $action = $_POST['action'];

    try {
        switch ($action) {
            case 'get':
                $stmt = $pdo->prepare("SELECT id, nom_utilisateur, nom, prenom, email, role, est_actif FROM utilisateur WHERE id = ?");
                $stmt->execute([$_POST['id']]);
                $user = $stmt->fetch();
                echo json_encode($user ? ['success' => true, 'data' => $user] : ['success' => false, 'message' => 'Utilisateur non trouvé.']);
                break;
            
            case 'add':
            case 'update':
                $id = $_POST['id'] ?? null;
                $nom = $_POST['nom']; $prenom = $_POST['prenom']; $email = $_POST['email']; $role = $_POST['role'];
                $est_actif = isset($_POST['est_actif']) && $_POST['est_actif'] == '1' ? 1 : 0;
                $mot_de_passe = $_POST['mot_de_passe'];

                if ($id) { // UPDATE
                    if (!empty($mot_de_passe)) {
                        $hashed_password = password_hash($mot_de_passe, PASSWORD_DEFAULT);
                        $sql = "UPDATE utilisateur SET nom=?, prenom=?, email=?, role=?, est_actif=?, mot_de_passe=? WHERE id=?";
                        $params = [$nom, $prenom, $email, $role, $est_actif, $hashed_password, $id];
                    } else {
                        $sql = "UPDATE utilisateur SET nom=?, prenom=?, email=?, role=?, est_actif=? WHERE id=?";
                        $params = [$nom, $prenom, $email, $role, $est_actif, $id];
                    }
                    $message = 'Utilisateur mis à jour !';
                } else { // ADD
                    if (empty($mot_de_passe)) { throw new Exception("Le mot de passe est obligatoire pour un nouvel utilisateur."); }
                    $hashed_password = password_hash($mot_de_passe, PASSWORD_DEFAULT);
                    $sql = "INSERT INTO utilisateur (nom, prenom, email, role, est_actif, mot_de_passe) VALUES (?, ?, ?, ?, ?, ?)";
                    $params = [$nom, $prenom, $email, $role, $est_actif, $hashed_password];
                    $message = 'Utilisateur ajouté !';
                }
                $pdo->prepare($sql)->execute($params);
                
                $targetId = $id ?: $pdo->lastInsertId();
                $stmt = $pdo->prepare("SELECT id, nom, prenom, email, role, est_actif FROM utilisateur WHERE id = ?");
                $stmt->execute([$targetId]);
                echo json_encode(['success' => true, 'message' => $message, 'user' => $stmt->fetch()]);
                break;

            case 'delete':
                $id_to_delete = $_POST['id'];
                if ($id_to_delete == $_SESSION['user_id']) { throw new Exception("Vous ne pouvez pas supprimer votre propre compte."); }

                $stmt_target = $pdo->prepare("SELECT role, date_creation FROM utilisateur WHERE id = ?");
                $stmt_target->execute([$id_to_delete]);
                $targetUser = $stmt_target->fetch();
                
                if (!$targetUser) { throw new Exception("Utilisateur cible non trouvé."); }
                
                if (($targetUser['role'] === 'Admin' || $targetUser['role'] === 'Direction') && strtotime($targetUser['date_creation']) < strtotime($currentUser['date_creation'])) {
                    throw new Exception("Action non autorisée : vous ne pouvez pas supprimer un administrateur plus ancien que vous.");
                }
                $pdo->prepare("DELETE FROM utilisateur WHERE id = ?")->execute([$id_to_delete]);
                echo json_encode(['success' => true, 'message' => 'Utilisateur supprimé.']);
                break;
        }
    } catch (Exception $e) { echo json_encode(['success' => false, 'message' => 'Erreur : ' . $e->getMessage()]); }
    exit();
}

// --- Logique de base pour le chargement initial de la page ---
$pageTitle = "Gestion des Utilisateurs";
$users = $pdo->query("SELECT id, nom, prenom, email, role, est_actif FROM utilisateur ORDER BY nom, prenom")->fetchAll();
$roles_list = ['User','Admin','Secrétariat','Finance','Formateur','Direction'];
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
    <div x-data="usersPage(<?= htmlspecialchars(json_encode($users)) ?>, <?= $isAdmin ? 'true' : 'false' ?>)" class="container mx-auto px-6 py-8">

        <header class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
            <div><h1 class="text-4xl font-extrabold text-gray-800 tracking-tight">Gestion des Utilisateurs</h1><p class="text-gray-500 mt-1">Gérez les accès et les rôles de votre équipe.</p></div>
            <template x-if="isAdmin"><button @click="openAddModal()" class="btn btn-primary flex-shrink-0"><i class="fas fa-plus mr-2"></i> Ajouter un utilisateur</button></template>
        </header>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            <template x-for="user in allUsers" :key="user.id">
                <div class="bg-white rounded-xl shadow-lg border border-gray-200 flex flex-col transition-all duration-300 hover:shadow-2xl hover:-translate-y-1">
                    <div class="p-6 flex-grow flex flex-col items-center text-center">
                        <div class="relative">
                             <div class="h-24 w-24 rounded-full flex items-center justify-center text-white text-4xl font-bold mb-4 border-4 border-white shadow-lg" :style="`background-color: ${getColorFromName(user.nom)}`">
                                <span x-text="`${user.prenom.charAt(0)}${user.nom.charAt(0)}`"></span>
                            </div>
                            <span class="absolute bottom-4 -right-2 px-2 py-1 text-xs font-bold rounded-full text-white shadow-md" :class="{'bg-red-500': user.role === 'Admin' || user.role === 'Direction', 'bg-blue-500': user.role === 'Formateur', 'bg-gray-500': user.role !== 'Admin' && user.role !== 'Direction' && user.role !== 'Formateur'}" x-text="user.role"></span>
                        </div>
                        <h3 class="font-bold text-xl text-gray-900" x-text="`${user.prenom} ${user.nom}`"></h3>
                        <p class="text-sm text-gray-500" x-text="user.email"></p>
                    </div>
                    <template x-if="isAdmin">
                        <div class="bg-gray-50 p-2 border-t border-gray-100 flex items-center justify-center space-x-2">
                            <button @click="openEditModal(user.id)" class="card-action-btn hover:bg-green-100 hover:text-green-700"><i class="fas fa-edit"></i> Modifier</button>
                            <button @click="openDeleteModal(user.id, `${user.prenom} ${user.nom}`)" class="card-action-btn hover:bg-red-100 hover:text-red-700"><i class="fas fa-trash"></i> Supprimer</button>
                        </div>
                    </template>
                </div>
            </template>
        </div>

        <!-- MODALES -->
        <template x-teleport="body">
            <!-- Modale de formulaire -->
            <div x-show="isFormModalOpen" @keydown.escape.prevent.stop="isFormModalOpen = false" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div x-show="isFormModalOpen" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-70 backdrop-blur-sm"></div>
                <form @submit.prevent="saveUser()" x-show="isFormModalOpen" x-transition class="relative w-full max-w-lg bg-white rounded-xl shadow-2xl flex flex-col">
                    <div class="px-8 py-5 border-b"><h2 class="text-xl font-bold text-gray-800" x-text="modalTitle"></h2></div>
                    <div class="p-8 space-y-4">
                        <input type="hidden" name="id" x-model="formData.id">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div><label class="form-label">Prénom <span class="text-red-500">*</span></label><input type="text" name="prenom" x-model="formData.prenom" required class="form-input"></div>
                            <div><label class="form-label">Nom <span class="text-red-500">*</span></label><input type="text" name="nom" x-model="formData.nom" required class="form-input"></div>
                        </div>
                        <div><label class="form-label">Email <span class="text-red-500">*</span></label><input type="email" name="email" x-model="formData.email" required class="form-input"></div>
                        <div><label class="form-label">Rôle <span class="text-red-500">*</span></label><select name="role" x-model="formData.role" required class="form-select"><?php foreach($roles_list as $r): ?><option value="<?= $r ?>"><?= $r ?></option><?php endforeach; ?></select></div>
                        <div><label class="form-label">Mot de passe</label><input type="password" name="mot_de_passe" x-model="formData.mot_de_passe" class="form-input" :placeholder="formData.id ? 'Laisser vide pour ne pas changer' : 'Obligatoire'"></div>
                        <div><label class="flex items-center"><input type="checkbox" name="est_actif" value="1" x-model="formData.est_actif" class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500"><span class="ml-2 text-sm text-gray-700">Compte actif</span></label></div>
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
                    <p class="text-gray-500 mb-8">Supprimer <strong x-text="userToDelete.name"></strong> ? Cette action est définitive.</p>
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
        function usersPage(initialUsers, isAdmin) {
            return {
                allUsers: initialUsers, searchQuery: '', isLoading: false, isAdmin: isAdmin,
                isFormModalOpen: false, modalTitle: '', formData: {},
                isDeleteModalOpen: false, userToDelete: { id: null, name: '' },
                feedback: { show: false, message: '', type: '' },

                get filteredUsers() {
                    if (this.searchQuery.trim() === '') return this.allUsers;
                    const search = this.searchQuery.toLowerCase();
                    return this.allUsers.filter(u => u.nom.toLowerCase().includes(search) || u.prenom.toLowerCase().includes(search) || u.email.toLowerCase().includes(search));
                },

                openAddModal() { this.modalTitle = 'Ajouter un utilisateur'; this.formData = { id: '', est_actif: true, role: 'User' }; this.isFormModalOpen = true; },
                
                async openEditModal(userId) {
                    this.modalTitle = 'Modifier l\'utilisateur';
                    const result = await this.fetchUser(userId);
                    if (result.success) { this.formData = result.data; this.formData.mot_de_passe = ''; this.isFormModalOpen = true; }
                },

                openDeleteModal(id, name) { this.userToDelete = { id, name }; this.isDeleteModalOpen = true; },

                async saveUser() {
                    this.isLoading = true;
                    const action = this.formData.id ? 'update' : 'add';
                    const body = new FormData();
                    body.append('action', action);
                    this.formData.est_actif = this.formData.est_actif ? '1' : '0';
                    for (const key in this.formData) { body.append(key, this.formData[key] || ''); }
                    
                    const result = await this.sendRequest('utilisateurs.php', body);
                    if (result && result.success) {
                        this.showFeedback('success', result.message);
                        if (action === 'add') { this.allUsers.unshift(result.user); } 
                        else {
                            const index = this.allUsers.findIndex(u => u.id == this.formData.id);
                            if (index !== -1) this.allUsers[index] = result.user;
                        }
                        this.isFormModalOpen = false;
                    }
                    this.isLoading = false;
                },
                
                async confirmDelete() {
                    this.isLoading = true;
                    const body = new FormData();
                    body.append('action', 'delete');
                    body.append('id', this.userToDelete.id);
                    const result = await this.sendRequest('utilisateurs.php', body);
                    if (result && result.success) {
                        this.showFeedback('success', result.message);
                        this.allUsers = this.allUsers.filter(u => u.id != this.userToDelete.id);
                        this.isDeleteModalOpen = false;
                    }
                    this.isLoading = false;
                },
                
                async fetchUser(id) {
                    const body = new FormData(); body.append('action', 'get'); body.append('id', id);
                    return await this.sendRequest('utilisateurs.php', body);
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
                },
                
                getColorFromName(name) {
                    if (!name) return '#60a5fa'; let hash = 0;
                    for (let i = 0; i < name.length; i++) { hash = name.charCodeAt(i) + ((hash << 5) - hash); }
                    const c = (hash & 0x00FFFFFF).toString(16).toUpperCase();
                    return "#" + "00000".substring(0, 6 - c.length) + c;
                }
            }
        }
    </script>
</body>
</html>