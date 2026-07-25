<?php
// =================================================================
// 1. LOGIQUE SERVEUR & API ENDPOINT
// =================================================================
session_start();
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
                $stmt = $pdo->prepare("SELECT * FROM formateur WHERE id = ?");
                $stmt->execute([$_POST['id']]);
                $formateur = $stmt->fetch();
                echo json_encode($formateur ? ['success' => true, 'data' => $formateur] : ['success' => false, 'message' => 'Formateur non trouvé.']);
                break;
            
            case 'add':
                $sql = "INSERT INTO formateur (nom, prenom, specialite, email, telephone, statut) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$_POST['nom'], $_POST['prenom'], $_POST['specialite'], $_POST['email'], $_POST['telephone'], $_POST['statut']]);
                $lastId = $pdo->lastInsertId();
                $stmt = $pdo->prepare("SELECT * FROM formateur WHERE id = ?");
                $stmt->execute([$lastId]);
                echo json_encode(['success' => true, 'message' => 'Formateur ajouté !', 'formateur' => $stmt->fetch()]);
                break;

            case 'update':
                $sql = "UPDATE formateur SET nom=?, prenom=?, specialite=?, email=?, telephone=?, statut=? WHERE id=?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$_POST['nom'], $_POST['prenom'], $_POST['specialite'], $_POST['email'], $_POST['telephone'], $_POST['statut'], $_POST['id']]);
                $stmt = $pdo->prepare("SELECT * FROM formateur WHERE id = ?");
                $stmt->execute([$_POST['id']]);
                echo json_encode(['success' => true, 'message' => 'Formateur mis à jour !', 'formateur' => $stmt->fetch()]);
                break;

            case 'delete':
                $id = $_POST['id'];
                // Vérifier dans session_formation et session_module
                $stmt_check1 = $pdo->prepare("SELECT COUNT(*) FROM session_formation WHERE formateur_principal_id = ?");
                $stmt_check1->execute([$id]);
                $stmt_check2 = $pdo->prepare("SELECT COUNT(*) FROM session_module WHERE formateur_id = ?");
                $stmt_check2->execute([$id]);

                if ($stmt_check1->fetchColumn() > 0 || $stmt_check2->fetchColumn() > 0) {
                    echo json_encode(['success' => false, 'message' => 'Impossible de supprimer, ce formateur est assigné à des sessions.']);
                } else {
                    $pdo->prepare("DELETE FROM formateur WHERE id = ?")->execute([$id]);
                    echo json_encode(['success' => true, 'message' => 'Formateur supprimé.']);
                }
                break;
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur serveur : ' . ($e->getCode() == 23000 ? 'Cet email ou téléphone existe déjà.' : $e->getMessage())]);
    }
    exit();
}

// --- Logique de base pour le chargement initial de la page ---
if (!isset($_SESSION['user_id'])) { header('Location: index'); exit(); }

$pageTitle = "Gestion des Formateurs";
$formateurs = $pdo->query("SELECT * FROM formateur ORDER BY nom, prenom")->fetchAll();
$statuts_list = ['Interne', 'Externe', 'Vacataire'];
// function e($string) { return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8'); }
require_once 'partials/header.php'; // Inclure la sidebar
$currentPage = 'formateurs';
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
        .form-label { @apply block text-sm font-semibold text-gray-700 mb-1; }
        .form-input, .form-select { @apply mt-1 block w-full rounded-md border-2 border-gray-200 bg-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 transition-all duration-200 py-2 px-3; }
        .card-action-btn { @apply flex-1 text-xs font-semibold py-2.5 rounded-lg transition-colors duration-200 flex items-center justify-center gap-2; }
    </style>
</head>
<body class="font-sans">
    <div x-data="formateursPage(<?= htmlspecialchars(json_encode($formateurs)) ?>)" class="container mx-auto px-6 py-8">

        <header class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
            <div>
                <h1 class="text-4xl font-extrabold text-gray-800 tracking-tight">Équipe Pédagogique</h1>
                <p class="text-gray-500 mt-1">Gérez l'ensemble de vos formateurs et leurs spécialités.</p>
            </div>
            <div class="w-full md:w-auto flex items-center gap-4">
                <div class="relative flex-grow"><input type="search" x-model="searchQuery" placeholder="Rechercher un formateur..." class="w-full pl-10 pr-4 py-2.5 border-2 border-gray-300 rounded-full bg-white shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"><div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none"><i class="fas fa-search text-gray-400"></i></div></div>
                <button @click="openAddModal()" class="btn btn-primary flex-shrink-0"><i class="fas fa-plus mr-2"></i> Ajouter</button>
            </div>
        </header>

        <!-- GRILLE DES FORMATEURS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            <template x-for="formateur in filteredFormateurs" :key="formateur.id">
                <div class="bg-white rounded-xl shadow-lg border border-gray-200 flex flex-col transition-all duration-300 hover:shadow-2xl hover:-translate-y-1">
                    <div class="p-6 flex-grow flex flex-col items-center text-center">
                        <div class="relative">
                             <div class="h-24 w-24 rounded-full flex items-center justify-center text-white text-4xl font-bold mb-4 border-4 border-white shadow-lg" :style="`background-color: ${getColorFromName(formateur.nom)}`">
                                <span x-text="`${formateur.prenom.charAt(0)}${formateur.nom.charAt(0)}`"></span>
                            </div>
                            <span class="absolute bottom-4 -right-1 px-2 py-0.5 text-xs font-bold rounded-full text-white" :class="{'bg-green-500': formateur.statut === 'Interne', 'bg-blue-500': formateur.statut === 'Externe', 'bg-yellow-500': formateur.statut === 'Vacataire'}" x-text="formateur.statut"></span>
                        </div>
                        <h3 class="font-bold text-xl text-gray-900" x-text="`${formateur.prenom} ${formateur.nom}`"></h3>
                        <p class="text-sm font-semibold text-indigo-600" x-text="formateur.specialite || 'Spécialité non définie'"></p>
                        <div class="mt-4 pt-4 border-t border-gray-200 w-full text-xs text-gray-500 space-y-2">
                            <p><i class="fas fa-envelope fa-fw mr-2"></i><span x-text="formateur.email"></span></p>
                            <p><i class="fas fa-phone fa-fw mr-2"></i><span x-text="formateur.telephone"></span></p>
                        </div>
                    </div>
                    <div class="bg-gray-50 p-2 border-t border-gray-100 flex items-center justify-center space-x-2">
                        <button @click="openEditModal(formateur.id)" class="card-action-btn hover:bg-green-100 hover:text-green-700" title="Modifier"><i class="fas fa-edit"></i> Modifier</button>
                        <button @click="openDeleteModal(formateur.id, `${formateur.prenom} ${formateur.nom}`)" class="card-action-btn hover:bg-red-100 hover:text-red-700" title="Supprimer"><i class="fas fa-trash"></i> Supprimer</button>
                    </div>
                </div>
            </template>
        </div>

        <!-- MODALES -->
        <template x-teleport="body">
            <!-- Modale de formulaire (Ajout/Modif) -->
            <div x-show="isFormModalOpen" @keydown.escape.prevent.stop="isFormModalOpen = false" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div x-show="isFormModalOpen" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-70 backdrop-blur-sm"></div>
                <form @submit.prevent="saveFormateur()" x-show="isFormModalOpen" x-transition class="relative w-full max-w-lg bg-white rounded-xl shadow-2xl flex flex-col">
                    <div class="px-8 py-5 border-b"><h2 class="text-xl font-bold text-gray-800" x-text="modalTitle"></h2></div>
                    <div class="p-8 space-y-4">
                        <input type="hidden" name="id" x-model="formData.id">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div><label class="form-label">Prénom <span class="text-red-500">*</span></label><input type="text" name="prenom" x-model="formData.prenom" required class="form-input"></div>
                            <div><label class="form-label">Nom <span class="text-red-500">*</span></label><input type="text" name="nom" x-model="formData.nom" required class="form-input"></div>
                        </div>
                        <div><label class="form-label">Email <span class="text-red-500">*</span></label><input type="email" name="email" x-model="formData.email" required class="form-input"></div>
                        <div><label class="form-label">Téléphone <span class="text-red-500">*</span></label><input type="tel" name="telephone" x-model="formData.telephone" required class="form-input"></div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div><label class="form-label">Spécialité</label><input type="text" name="specialite" x-model="formData.specialite" class="form-input"></div>
                            <div><label class="form-label">Statut</label><select name="statut" x-model="formData.statut" class="form-select"><?php foreach($statuts_list as $s): ?><option value="<?= $s ?>"><?= $s ?></option><?php endforeach; ?></select></div>
                        </div>
                    </div>
                    <div class="px-8 py-4 bg-gray-50 border-t flex justify-end gap-4">
                        <button type="button" @click="isFormModalOpen = false" class="btn btn-secondary py-2 px-4">Annuler</button>
                        <button type="submit" class="btn btn-primary py-2 px-4" :disabled="isLoading"><span x-show="!isLoading"><i class="fas fa-save mr-2"></i>Enregistrer</span><span x-show="isLoading">Enregistrement...</span></button>
                    </div>
                </form>
            </div>
            <!-- ... (Modales de suppression et de feedback identiques aux autres pages) ... -->
              <!-- MODALE DE CONFIRMATION (gérée par Alpine.js) -->
        <template x-teleport="body">
            <div x-show="isDeleteModalOpen" @keydown.escape.prevent.stop="isDeleteModalOpen = false" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div x-show="isDeleteModalOpen" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-70 backdrop-blur-sm"></div>
                <div @click.away="isDeleteModalOpen = false" x-show="isDeleteModalOpen" x-transition class="relative w-full max-w-md bg-white rounded-xl shadow-2xl p-8 text-center">
                    <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 mb-4"><i class="fas fa-exclamation-triangle text-4xl text-red-500"></i></div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Confirmer la suppression</h3>
                    <p class="text-gray-500 mb-8">Supprimer <strong x-text="candidateToDelete.name"></strong> ? Cette action est définitive.</p>
                    <div class="flex justify-center space-x-4">
                        <button @click="isDeleteModalOpen = false" type="button" class="btn btn-secondary px-8 py-2.5">Annuler</button>
                        <a :href="'candidats?action=delete&id=' + candidateToDelete.id" class="btn btn-danger"><i class="fas fa-trash-alt mr-2"></i>Supprimer</a>
                    </div>
                </div>
            </div>
        </template>
        
        </template>
    </div>

  <script>
    function formateursPage(initialFormateurs) {
        return {
            // --- PROPRIÉTÉS (STATE) ---
            allFormateurs: initialFormateurs,
            searchQuery: '',
            isLoading: false,

            // Propriétés pour la modale de formulaire
            isFormModalOpen: false,
            modalTitle: '',
            formData: {},

            // Propriétés pour la modale de suppression
            isDeleteModalOpen: false,
            formateurToDelete: { id: null, name: '' },

            // Propriétés pour le feedback (toast)
            feedback: { show: false, message: '', type: '' },

            // --- GETTERS (PROPRIÉTÉS CALCULÉES) ---
            get filteredFormateurs() {
                if (this.searchQuery.trim() === '') {
                    return this.allFormateurs;
                }
                const search = this.searchQuery.toLowerCase();
                return this.allFormateurs.filter(f =>
                    f.nom.toLowerCase().includes(search) ||
                    f.prenom.toLowerCase().includes(search) ||
                    (f.specialite && f.specialite.toLowerCase().includes(search))
                );
            },

            // --- MÉTHODES (ACTIONS) ---

            // Ouvre la modale pour ajouter un nouveau formateur
            openAddModal() {
                this.modalTitle = 'Ajouter un nouveau formateur';
                // Réinitialise le formulaire avec des valeurs par défaut
                this.formData = { id: '', nom: '', prenom: '', email: '', telephone: '', specialite: '', statut: 'Interne' };
                this.isFormModalOpen = true;
            },

            // Ouvre la modale pour modifier un formateur existant
            async openEditModal(formateurId) {
                this.modalTitle = 'Modifier le formateur';
                const result = await this.fetchFormateur(formateurId);
                if (result.success) {
                    this.formData = result.data;
                    this.isFormModalOpen = true;
                }
            },
            
            // Ouvre la modale de confirmation pour la suppression
            openDeleteModal(id, name) {
                this.formateurToDelete = { id, name };
                this.isDeleteModalOpen = true;
            },

            // Sauvegarde (Ajout ou Modification) via AJAX
            async saveFormateur() {
                this.isLoading = true;
                const action = this.formData.id ? 'update' : 'add';
                
                const body = new FormData();
                body.append('action', action);
                for (const key in this.formData) {
                    body.append(key, this.formData[key] || '');
                }

                const result = await this.sendRequest('formateurs', body);
                
                if (result && result.success) {
                    this.showFeedback('success', result.message);
                    if (action === 'add') {
                        // Ajoute le nouveau formateur en haut de la liste
                        this.allFormateurs.unshift(result.formateur);
                    } else {
                        // Met à jour le formateur dans la liste
                        const index = this.allFormateurs.findIndex(f => f.id == this.formData.id);
                        if (index !== -1) {
                            this.allFormateurs[index] = result.formateur;
                        }
                    }
                    this.isFormModalOpen = false;
                }
                this.isLoading = false;
            },

            // Confirme et exécute la suppression via AJAX
            async confirmDelete() {
                this.isLoading = true;
                const body = new FormData();
                body.append('action', 'delete');
                body.append('id', this.formateurToDelete.id);

                const result = await this.sendRequest('formateurs', body);

                if (result && result.success) {
                    this.showFeedback('success', result.message);
                    // Retire le formateur de la liste sans recharger
                    this.allFormateurs = this.allFormateurs.filter(f => f.id != this.formateurToDelete.id);
                    this.isDeleteModalOpen = false;
                }
                this.isLoading = false;
            },
            
            // Récupère les données d'un formateur via AJAX
            async fetchFormateur(id) {
                const body = new FormData();
                body.append('action', 'get');
                body.append('id', id);
                return await this.sendRequest('formateurs', body);
            },
            
            // Fonction générique pour envoyer des requêtes et gérer les erreurs
            async sendRequest(url, body) {
                try {
                    const response = await fetch(url, { method: 'POST', body });
                    if (!response.ok) {
                        throw new Error('Erreur réseau ou serveur.');
                    }
                    const result = await response.json();
                    if (!result.success) {
                        this.showFeedback('error', result.message);
                    }
                    return result;
                } catch (error) {
                    this.showFeedback('error', 'Une erreur de communication est survenue.');
                    return { success: false, message: error.message };
                }
            },

            // Affiche un toast de feedback
            showFeedback(type, message) {
                this.feedback = { show: true, type, message };
                setTimeout(() => {
                    this.feedback.show = false;
                }, 4000);
            },
            
            // Génère une couleur unique basée sur un nom pour l'avatar
            getColorFromName(name) {
                if (!name) return '#60a5fa'; // Couleur par défaut
                let hash = 0;
                for (let i = 0; i < name.length; i++) {
                    hash = name.charCodeAt(i) + ((hash << 5) - hash);
                }
                const c = (hash & 0x00FFFFFF).toString(16).toUpperCase();
                return "#" + "00000".substring(0, 6 - c.length) + c;
            }
        }
    }
</script>
</body>
</html>