<?php
// =================================================================
// 1. LOGIQUE SERVEUR (APPROCHE CLASSIQUE)
// =================================================================
session_start();
// Remplacez par votre fichier de connexion. Pour cet exemple, il est inclus.
require_once '../config/db.php';
function redirect($url) { header('Location: ' . $url); exit(); }
// function e($string) { return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8'); }
function require_login() { if (!isset($_SESSION['user_id'])) { redirect('index'); } }
require_login();

$pageTitle = "Gestion des Candidats";
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;
$feedback = $_SESSION['feedback'] ?? null;
unset($_SESSION['feedback']);

// --- TRAITEMENT DES ACTIONS ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nom' => trim($_POST['nom'] ?? ''), 'prenom' => trim($_POST['prenom'] ?? ''), 'sexe' => $_POST['sexe'] ?? 'Masculin',
        'date_naissance' => empty($_POST['date_naissance']) ? null : $_POST['date_naissance'], 'email' => trim($_POST['email'] ?? ''),
        'telephone' => trim($_POST['telephone'] ?? ''), 'ville' => trim($_POST['ville'] ?? ''), 'adresse' => trim($_POST['adresse'] ?? '')
    ];
    $current_id = $_POST['id'] ?? null;
    try {
        if ($current_id) {
            $sql = "UPDATE candidat SET nom=:nom, prenom=:prenom, sexe=:sexe, date_naissance=:date_naissance, email=:email, telephone=:telephone, ville=:ville, adresse=:adresse WHERE id=:id";
            $data['id'] = $current_id;
            $_SESSION['feedback'] = ['type' => 'success', 'message' => 'Candidat mis à jour avec succès !'];
        } else {
            $sql = "INSERT INTO candidat (nom, prenom, sexe, date_naissance, email, telephone, ville, adresse) VALUES (:nom, :prenom, :sexe, :date_naissance, :email, :telephone, :ville, :adresse)";
            $_SESSION['feedback'] = ['type' => 'success', 'message' => 'Candidat ajouté avec succès !'];
        }
        $pdo->prepare($sql)->execute($data);
        redirect('candidats');
    } catch (PDOException $e) {
        $_SESSION['feedback'] = ['type' => 'error', 'message' => 'Erreur : ' . ($e->getCode() == 23000 ? 'Email ou téléphone déjà utilisé.' : $e->getMessage())];
        redirect('candidats?action=' . ($current_id ? 'edit&id=' . $current_id : 'add'));
    }
}

if ($action === 'delete' && $id) {
    try {
        $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM candidature WHERE candidat_id = ?");
        $stmt_check->execute([$id]);
        if ($stmt_check->fetchColumn() > 0) {
            $_SESSION['feedback'] = ['type' => 'error', 'message' => 'Impossible de supprimer, des candidatures sont liées.'];
        } else {
            $pdo->prepare("DELETE FROM candidat WHERE id = ?")->execute([$id]);
            $_SESSION['feedback'] = ['type' => 'success', 'message' => 'Candidat supprimé.'];
        }
    } catch (PDOException $e) { $_SESSION['feedback'] = ['type' => 'error', 'message' => 'Erreur lors de la suppression.']; }
    redirect('candidats');
}
require_once 'partials/header.php'; // Inclure l'en-tête
require_once 'partials/sidebar.php'; // Inclure la barre latérale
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
        @keyframes gradient-animation { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
        body { background-size: 200% 200%; background-image: linear-gradient(-45deg, #f9fafb, #f3f4f6, #e5e7eb); animation: gradient-animation 15s ease infinite; }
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
    <?php // Incluez votre header/sidebar ici si nécessaire ?>
    <div class="container mx-auto px-6 py-8">

    <?php if ($action === 'list'): 
        $candidats = $pdo->query("SELECT id, nom, prenom, email, telephone, ville FROM candidat ORDER BY nom, prenom")->fetchAll();
    ?>
    <div x-data="candidatsPage(<?= htmlspecialchars(json_encode($candidats)) ?>)">
        <!-- HEADER -->
        <header class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
            <div>
                <h1 class="text-4xl font-extrabold text-gray-800 tracking-tight"><?= e($pageTitle) ?></h1>
                <p class="text-gray-500 mt-1">Gérez, recherchez et ajoutez de nouveaux candidats.</p>
            </div>
            <div class="w-full md:w-auto flex items-center gap-4">
                <div class="relative flex-grow">
                    <input type="search" x-model="searchQuery" placeholder="Rechercher par nom, email..." class="w-full pl-10 pr-4 py-2.5 border-2 border-gray-300 rounded-full bg-white shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none"><i class="fas fa-search text-gray-400"></i></div>
                </div>
                <a href="candidats?action=add" class="btn btn-primary flex-shrink-0"><i class="fas fa-user-plus mr-2"></i> Ajouter</a>
            </div>
        </header>

        <!-- FEEDBACK (notification) -->
        <?php if ($feedback): ?>
            <div class="p-4 mb-6 rounded-lg font-semibold text-white <?= $feedback['type'] === 'success' ? 'bg-green-500' : 'bg-red-500' ?>">
                <i class="fas <?= $feedback['type'] === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle' ?> mr-2"></i>
                <?= e($feedback['message']) ?>
            </div>
        <?php endif; ?>
        
        <!-- GRILLE DES CARTES DE CANDIDATS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            <template x-for="candidat in filteredCandidats" :key="candidat.id">
                <div class="bg-white rounded-xl shadow-lg transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 flex flex-col">
                    <div class="p-6 flex-grow flex flex-col items-center text-center">
                        <div class="h-24 w-24 rounded-full flex items-center justify-center text-white text-4xl font-bold mb-4 border-4 border-white shadow-lg" :style="`background-color: ${getColorFromName(candidat.nom)}`">
                            <span x-text="`${candidat.prenom.charAt(0)}${candidat.nom.charAt(0)}`"></span>
                        </div>
                        <h3 class="font-bold text-xl text-gray-900" x-text="`${candidat.prenom} ${candidat.nom}`"></h3>
                        <p class="text-sm text-gray-500 mt-1" x-text="candidat.ville || 'Ville non spécifiée'"></p>
                    </div>
                    <div class="bg-gray-50 p-2 border-t border-gray-100 flex items-center justify-center space-x-2">
                        <a :href="'candidatures?candidat_id=' + candidat.id" class="card-action-btn hover:bg-blue-100 hover:text-blue-700" title="Voir candidatures"><i class="fas fa-file-signature"></i></a>
                        <a :href="'candidats?action=edit&id=' + candidat.id" class="card-action-btn hover:bg-green-100 hover:text-green-700" title="Modifier"><i class="fas fa-edit"></i></a>
                        <a :href="'candidat_detail?id=' + candidat.id" class="card-action-btn hover:bg-indigo-100 hover:text-indigo-700" title="Voir le détail"><i class="fas fa-eye"></i></a>
                        <button @click="isDeleteModalOpen = true; candidateToDelete = { id: candidat.id, name: `${candidat.prenom} ${candidat.nom}` }" class="card-action-btn hover:bg-red-100 hover:text-red-700" title="Supprimer"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
            </template>
        </div>
        <div x-show="filteredCandidats.length === 0" class="text-center py-20 text-gray-500">
            <i class="fas fa-search-minus fa-3x mb-4"></i><p>Aucun candidat ne correspond à votre recherche.</p>
        </div>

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
    </div>
    <script>
        function candidatsPage(candidats) {
            return {
                allCandidats: candidats,
                searchQuery: '',
                isDeleteModalOpen: false,
                candidateToDelete: { id: null, name: '' },
                get filteredCandidats() {
                    if (this.searchQuery.trim() === '') return this.allCandidats;
                    const search = this.searchQuery.toLowerCase();
                    return this.allCandidats.filter(c => 
                        c.nom.toLowerCase().includes(search) || 
                        c.prenom.toLowerCase().includes(search) || 
                        c.email.toLowerCase().includes(search)
                    );
                },
                getColorFromName(name) {
                    if (!name) return '#60a5fa'; let hash = 0;
                    for (let i = 0; i < name.length; i++) hash = name.charCodeAt(i) + ((hash << 5) - hash);
                    const c = (hash & 0x00FFFFFF).toString(16).toUpperCase();
                    return "#" + "00000".substring(0, 6 - c.length) + c;
                }
            }
        }
    </script>
    <?php else: // action 'add' ou 'edit'
        $candidat = null;
        if ($action === 'edit' && $id) {
            $stmt = $pdo->prepare("SELECT * FROM candidat WHERE id = ?");
            $stmt->execute([$id]);
            $candidat = $stmt->fetch();
            if (!$candidat) { redirect('candidats'); }
        }
    ?>
    <div class="max-w-3xl mx-auto">
        <form action="candidats" method="POST" class="bg-white rounded-xl shadow-2xl overflow-hidden">
            <div class="px-8 py-6 bg-gray-800">
                <h2 class="text-2xl font-bold text-white"><?= $action === 'add' ? 'Ajouter un nouveau candidat' : 'Modifier le candidat' ?></h2>
            </div>
            <div class="p-8 space-y-6">
                <input type="hidden" name="id" value="<?= e($candidat['id'] ?? '') ?>">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div><label class="form-label">Prénom <span class="text-red-500">*</span></label><input type="text" name="prenom" value="<?= e($candidat['prenom'] ?? '') ?>" required class="form-input"></div>
                    <div><label class="form-label">Nom <span class="text-red-500">*</span></label><input type="text" name="nom" value="<?= e($candidat['nom'] ?? '') ?>" required class="form-input"></div>
                </div>
                <div><label class="form-label">Email <span class="text-red-500">*</span></label><input type="email" name="email" value="<?= e($candidat['email'] ?? '') ?>" required class="form-input"></div>
                <div><label class="form-label">Téléphone <span class="text-red-500">*</span></label><input type="tel" name="telephone" value="<?= e($candidat['telephone'] ?? '') ?>" required class="form-input"></div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div><label class="form-label">Sexe</label><select name="sexe" class="form-select"><option value="Masculin" <?= (($candidat['sexe'] ?? 'Masculin') == 'Masculin') ? 'selected' : '' ?>>Masculin</option><option value="Féminin" <?= (($candidat['sexe'] ?? '') == 'Féminin') ? 'selected' : '' ?>>Féminin</option></select></div>
                    <div><label class="form-label">Date de naissance</label><input type="date" name="date_naissance" value="<?= e($candidat['date_naissance'] ?? '') ?>" class="form-input"></div>
                </div>
                <div><label class="form-label">Ville</label><input type="text" name="ville" value="<?= e($candidat['ville'] ?? '') ?>" class="form-input"></div>
                <div><label class="form-label">Adresse</label><textarea name="adresse" rows="2" class="form-input"><?= e($candidat['adresse'] ?? '') ?></textarea></div>
            </div>
            <div class="px-8 py-4 bg-gray-50 border-t flex justify-end gap-4">
                <a href="candidats" class="btn btn-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-2"></i>Enregistrer</button>
            </div>
        </form>
    </div>
    <?php endif; ?>
    </div>
</body>
</html>