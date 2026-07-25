<?php
// =================================================================
// 1. LOGIQUE SERVEUR & API ENDPOINT
// =================================================================
session_start();

// --- Connexion à la base de données (remplacez par votre require_once) ---
require '../config/db.php';
// --------------------------------------------------------------------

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
                $stmt = $pdo->prepare("SELECT * FROM domaine_formation WHERE id = ?");
                $stmt->execute([$_POST['id']]);
                $domaine = $stmt->fetch();
                echo json_encode($domaine ? ['success' => true, 'data' => $domaine] : ['success' => false, 'message' => 'Domaine non trouvé.']);
                break;
            
            case 'add':
                $sql = "INSERT INTO domaine_formation (nom, description, icone) VALUES (?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$_POST['nom'], $_POST['description'], $_POST['icone']]);
                $lastId = $pdo->lastInsertId();
                $stmt = $pdo->prepare("SELECT * FROM domaine_formation WHERE id = ?");
                $stmt->execute([$lastId]);
                echo json_encode(['success' => true, 'message' => 'Domaine ajouté avec succès !', 'domaine' => $stmt->fetch()]);
                break;

            case 'update':
                $sql = "UPDATE domaine_formation SET nom=?, description=?, icone=? WHERE id=?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$_POST['nom'], $_POST['description'], $_POST['icone'], $_POST['id']]);
                $stmt = $pdo->prepare("SELECT * FROM domaine_formation WHERE id = ?");
                $stmt->execute([$_POST['id']]);
                echo json_encode(['success' => true, 'message' => 'Domaine mis à jour avec succès !', 'domaine' => $stmt->fetch()]);
                break;

            case 'delete':
                $id = $_POST['id'];
                $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM formation WHERE domaine_id = ?");
                $stmt_check->execute([$id]);
                if ($stmt_check->fetchColumn() > 0) {
                    echo json_encode(['success' => false, 'message' => 'Impossible de supprimer, des formations sont liées à ce domaine.']);
                } else {
                    $pdo->prepare("DELETE FROM domaine_formation WHERE id = ?")->execute([$id]);
                    echo json_encode(['success' => true, 'message' => 'Domaine supprimé.']);
                }
                break;
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur serveur : ' . ($e->getCode() == 23000 ? 'Ce nom de domaine existe déjà.' : $e->getMessage())]);
    }
    exit();
}

// --- Logique de base pour le chargement initial de la page ---
if (!isset($_SESSION['user_id'])) { header('Location: index'); exit(); }

$pageTitle = "Gestion des Domaines de Formation";
$domaines = $pdo->query("SELECT * FROM domaine_formation ORDER BY nom")->fetchAll();
require_once 'partials/header.php';
?>
<!DOCTYPE html>
<html lang="fr" class="h-full">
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
        .btn { 
            @apply inline-flex items-center justify-center font-bold text-sm rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-300;
            transition-property: all;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 200ms;
        }
        .btn-primary { 
            @apply px-5 py-2.5 bg-gradient-to-r from-indigo-600 to-indigo-500 text-white hover:from-indigo-700 hover:to-indigo-600 focus:ring-indigo-500;
            box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.3), 0 2px 4px -1px rgba(79, 70, 229, 0.1);
        }
        .btn-secondary { 
            @apply px-4 py-2.5 bg-gray-100 text-gray-800 hover:bg-gray-200 focus:ring-gray-400;
        }
        .btn-danger { 
            @apply px-5 py-2.5 bg-gradient-to-r from-red-600 to-red-500 text-white hover:from-red-700 hover:to-red-600 focus:ring-red-500;
            box-shadow: 0 4px 6px -1px rgba(239, 68, 68, 0.3), 0 2px 4px -1px rgba(239, 68, 68, 0.1);
        }
        .form-label { @apply block text-sm font-semibold text-gray-700 mb-1; }
        .form-input, .form-textarea { 
            @apply mt-1 block w-full rounded-lg border-2 border-gray-200 bg-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-all duration-200 py-2.5 px-4;
        }
        .dropdown-item { 
            @apply block w-full text-left px-4 py-2.5 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 flex items-center transition-colors duration-150;
        }
        .dropdown-icon { @apply w-5 mr-3 text-gray-400; }
        .card-hover {
            transition: all 0.3s ease;
            transform: translateY(0);
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }
    </style>
</head>
<body class="font-sans antialiased text-gray-800">
    <div x-data="domainesPage(<?= htmlspecialchars(json_encode($domaines)) ?>)" class="min-h-full">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

            <!-- Header avec bouton flottant sur mobile -->
            <div class="flex flex-col md:flex-row justify-between items-center mb-12 gap-6">
                <div class="text-center md:text-left">
                    <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight">Domaines de Formation</h1>
                    <p class="text-gray-500 mt-2 max-w-lg">Organisez vos formations en catégories claires et distinctes pour une meilleure expérience utilisateur.</p>
                </div>
                <button @click="openAddModal()" class="btn btn-primary flex-shrink-0 shadow-lg">
                    <i class="fas fa-plus mr-2"></i> Nouveau Domaine
                </button>
            </div>

            <!-- GRILLE DES DOMAINES -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <template x-for="domaine in allDomaines" :key="domaine.id">
                    <div class="bg-white rounded-xl overflow-hidden border border-gray-200 flex flex-col card-hover transition-all duration-300">
                        <div class="p-6 flex-grow">
                            <div class="flex items-start justify-between mb-4">
                                <div class="w-14 h-14 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-2xl animate-float">
                                    <i :class="domaine.icone || 'fas fa-question-circle'"></i>
                                </div>
                                <div x-data="{ open: false }" @click.away="open = false" class="relative">
                                    <button @click.prevent.stop="open = !open" class="p-2 rounded-full text-gray-400 hover:bg-gray-100 transition-colors">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <div x-show="open" x-cloak 
                                         x-transition:enter="transition ease-out duration-100"
                                         x-transition:enter-start="transform opacity-0 scale-95"
                                         x-transition:enter-end="transform opacity-100 scale-100"
                                         x-transition:leave="transition ease-in duration-75"
                                         x-transition:leave-start="transform opacity-100 scale-100"
                                         x-transition:leave-end="transform opacity-0 scale-95"
                                         class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl z-10 border border-gray-200 overflow-hidden">
                                        <button @click="openEditModal(domaine)" class="dropdown-item">
                                            <i class="fas fa-edit dropdown-icon"></i>Modifier
                                        </button>
                                        <button @click="openDeleteModal(domaine.id, domaine.nom)" class="dropdown-item text-red-600 hover:bg-red-50">
                                            <i class="fas fa-trash dropdown-icon"></i>Supprimer
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <h3 class="font-bold text-xl text-gray-900 mb-2" x-text="domaine.nom"></h3>
                            <p class="text-gray-500 text-sm leading-relaxed" x-text="domaine.description || 'Aucune description fournie'"></p>
                        </div>
                        <div class="px-6 py-3 bg-gray-50 border-t border-gray-100 text-right">
                            <span class="text-xs font-semibold text-indigo-600">ID: <span x-text="domaine.id"></span></span>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Message vide -->
            <div x-show="allDomaines.length === 0" class="text-center py-16">
                <div class="max-w-md mx-auto">
                    <div class="w-24 h-24 mx-auto mb-6 rounded-full bg-gray-100 flex items-center justify-center text-gray-400">
                        <i class="fas fa-folder-open text-4xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-700 mb-2">Aucun domaine trouvé</h3>
                    <p class="text-gray-500 mb-6">Commencez par créer votre premier domaine de formation.</p>
                    <button @click="openAddModal()" class="btn btn-primary">
                        <i class="fas fa-plus mr-2"></i> Créer un domaine
                    </button>
                </div>
            </div>
        </div>

        <!-- MODALES -->
        <template x-teleport="body">
            <!-- Modale de formulaire (Ajout/Modif) -->
            <div x-show="isFormModalOpen" @keydown.escape.prevent.stop="isFormModalOpen = false" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div x-show="isFormModalOpen" 
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-black bg-opacity-70 backdrop-blur-sm"></div>
                
                <form @submit.prevent="saveDomaine()" 
                      x-show="isFormModalOpen"
                      x-transition:enter="transition ease-out duration-300"
                      x-transition:enter-start="opacity-0 scale-95"
                      x-transition:enter-end="opacity-100 scale-100"
                      x-transition:leave="transition ease-in duration-200"
                      x-transition:leave-start="opacity-100 scale-100"
                      x-transition:leave-end="opacity-0 scale-95"
                      class="relative w-full max-w-2xl bg-white rounded-2xl shadow-2xl flex flex-col max-h-[90vh] overflow-hidden">
                    
                    <!-- Header de la modale -->
                    <div class="px-8 py-6 border-b border-gray-200 flex justify-between items-center bg-gradient-to-r from-indigo-600 to-indigo-500">
                        <h2 class="text-xl font-bold text-white" x-text="modalTitle"></h2>
                        <button type="button" @click="isFormModalOpen = false" class="p-2 rounded-full hover:bg-indigo-700 text-white">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <!-- Contenu de la modale -->
                    <div class="p-8 space-y-6 overflow-y-auto">
                        <input type="hidden" name="id" x-model="formData.id">
                        
                        <!-- Champ Nom -->
                        <div>
                            <label class="form-label">Nom du domaine <span class="text-red-500">*</span></label>
                            <input type="text" name="nom" x-model="formData.nom" required 
                                   class="form-input" placeholder="Ex: Développement Web">
                        </div>
                        
                        <!-- Champ Icône -->
                        <div>
                            <label class="form-label">Icône (Font Awesome)</label>
                            <div class="flex items-center gap-4">
                                <input type="text" name="icone" x-model="formData.icone" 
                                       class="form-input flex-grow" placeholder="fas fa-laptop-code">
                                <div class="w-14 h-14 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-2xl">
                                    <i :class="formData.icone || 'fas fa-image'"></i>
                                </div>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">
                                Utilisez les classes Font Awesome (ex: fas fa-code, far fa-file, etc.)
                            </p>
                        </div>
                        
                        <!-- Champ Description -->
                        <div>
                            <label class="form-label">Description</label>
                            <textarea name="description" rows="4" x-model="formData.description" 
                                      class="form-textarea" placeholder="Décrivez ce domaine de formation..."></textarea>
                        </div>
                    </div>
                    
                    <!-- Footer de la modale -->
                    <div class="px-8 py-4 bg-gray-50 border-t border-gray-200 flex justify-end gap-4">
                        <button type="button" @click="isFormModalOpen = false" 
                                class="btn btn-secondary px-6 py-2.5">
                            Annuler
                        </button>
                        <button type="submit" class="btn btn-primary px-6 py-2.5" :disabled="isLoading">
                            <span x-show="!isLoading">
                                <i class="fas fa-save mr-2"></i>Enregistrer
                            </span>
                            <span x-show="isLoading">
                                <i class="fas fa-spinner fa-spin mr-2"></i>Enregistrement...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Modale de confirmation de suppression -->
            <div x-show="isDeleteModalOpen" @keydown.escape.prevent.stop="isDeleteModalOpen = false" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div x-show="isDeleteModalOpen" 
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-black bg-opacity-70 backdrop-blur-sm"></div>
                
                <div @click.away="isDeleteModalOpen = false" 
                     x-show="isDeleteModalOpen"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl p-8 text-center">
                    
                    <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-red-100 mb-6">
                        <i class="fas fa-exclamation-triangle text-4xl text-red-500"></i>
                    </div>
                    
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">Confirmer la suppression</h3>
                    <p class="text-gray-500 mb-8">
                        Êtes-vous sûr de vouloir supprimer définitivement le domaine 
                        <strong class="text-red-600" x-text="domaineToDelete.name"></strong> ?
                    </p>
                    
                    <div class="flex justify-center space-x-4">
                        <button @click="isDeleteModalOpen = false" type="button" 
                                class="btn btn-secondary px-8 py-2.5">
                            Annuler
                        </button>
                        <button @click="confirmDelete()" type="button" 
                                class="btn btn-danger px-8 py-2.5" :disabled="isLoading">
                            <span x-show="!isLoading">
                                <i class="fas fa-trash-alt mr-2"></i>Supprimer
                            </span>
                            <span x-show="isLoading">
                                <i class="fas fa-spinner fa-spin mr-2"></i>Suppression...
                            </span>
                        </button>
                    </div>
                </div>
            </div>

             <!-- Toast de feedback -->
            <div x-show="feedback.show" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="transform translate-y-8 opacity-0"
                 x-transition:enter-end="transform translate-y-0 opacity-100"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="transform translate-y-0 opacity-100"
                 x-transition:leave-end="transform translate-y-8 opacity-0"
                 class="fixed bottom-6 right-6 z-[100]">
                
                <div class="p-4 rounded-xl shadow-2xl text-white flex items-start gap-3 max-w-sm"
                     :class="feedback.type === 'success' ? 'bg-gradient-to-r from-green-600 to-green-500' : 'bg-gradient-to-r from-red-600 to-red-500'">
                    
                    <i :class="feedback.type === 'success' ? 'fas fa-check-circle text-xl mt-0.5' : 'fas fa-exclamation-triangle text-xl mt-0.5'"></i>
                    
                    <div>
                        <p class="font-semibold" x-text="feedback.message"></p>
                        <p class="text-xs opacity-80 mt-1" x-show="feedback.details" x-text="feedback.details"></p>
                    </div>
                    
                    <button @click="feedback.show = false" class="ml-4 opacity-70 hover:opacity-100">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </template>
    </div>

    <script>
        function domainesPage(initialDomaines) {
            return {
                allDomaines: initialDomaines, 
                isLoading: false,
                
                // Gestion des modales
                isFormModalOpen: false, 
                modalTitle: '', 
                formData: {},
                
                isDeleteModalOpen: false, 
                domaineToDelete: { id: null, name: '' },
                
                // Feedback utilisateur
                feedback: { show: false, message: '', details: '', type: '' },

                // Ouvrir la modale d'ajout
                openAddModal() { 
                    this.modalTitle = 'Ajouter un domaine'; 
                    this.formData = { id: '', nom: '', description: '', icone: 'fas fa-book' }; 
                    this.isFormModalOpen = true; 
                },
                
                // Ouvrir la modale d'édition
                openEditModal(domaine) { 
                    this.modalTitle = 'Modifier le domaine'; 
                    this.formData = { ...domaine }; 
                    this.isFormModalOpen = true; 
                },

                // Ouvrir la modale de suppression
                openDeleteModal(id, name) { 
                    this.domaineToDelete = { id, name }; 
                    this.isDeleteModalOpen = true; 
                },

                // Sauvegarder un domaine (ajout ou modification)
                async saveDomaine() {
                    this.isLoading = true;
                    const action = this.formData.id ? 'update' : 'add';
                    const body = new FormData();
                    body.append('action', action);
                    
                    // Ajouter les données du formulaire
                    for (const key in this.formData) { 
                        body.append(key, this.formData[key] || ''); 
                    }
                    
                    try {
                        const response = await fetch('domaines', { 
                            method: 'POST', 
                            body 
                        });
                        
                        const result = await response.json();
                        
                        if (result.success) {
                            this.showFeedback('success', action === 'add' ? 'Domaine créé avec succès !' : 'Domaine mis à jour !');
                            
                            if (action === 'add') { 
                                this.allDomaines.push(result.domaine); 
                            } else {
                                const index = this.allDomaines.findIndex(d => d.id == this.formData.id);
                                if (index !== -1) this.allDomaines[index] = result.domaine;
                            }
                            
                            this.isFormModalOpen = false;
                        } else { 
                            this.showFeedback('error', 'Erreur', result.message); 
                        }
                    } catch (error) { 
                        this.showFeedback('error', 'Erreur réseau', 'Une erreur de communication est survenue.'); 
                    } finally { 
                        this.isLoading = false; 
                    }
                },

                // Confirmer la suppression
                async confirmDelete() {
                    this.isLoading = true;
                    const body = new FormData();
                    body.append('action', 'delete');
                    body.append('id', this.domaineToDelete.id);
                    
                    try {
                        const response = await fetch('domaines', { 
                            method: 'POST', 
                            body 
                        });
                        
                        const result = await response.json();
                        
                        if (result.success) {
                            this.showFeedback('success', 'Domaine supprimé', 'Le domaine a été supprimé avec succès.');
                            this.allDomaines = this.allDomaines.filter(d => d.id != this.domaineToDelete.id);
                            this.isDeleteModalOpen = false;
                        } else { 
                            this.showFeedback('error', 'Erreur', result.message); 
                        }
                    } catch (error) { 
                        this.showFeedback('error', 'Erreur réseau', 'Une erreur de communication est survenue.'); 
                    } finally { 
                        this.isLoading = false; 
                    }
                },

                // Afficher un feedback à l'utilisateur
                showFeedback(type, message, details = '') {
                    this.feedback = { 
                        show: true, 
                        type, 
                        message, 
                        details 
                    };
                    
                    // Masquer automatiquement après 5 secondes
                    setTimeout(() => { 
                        this.feedback.show = false; 
                    }, 5000);
                }
            }
        }
    </script>
</body>
</html>