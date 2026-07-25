<?php
// =================================================================
// 1. LOGIQUE SERVEUR
// =================================================================
session_start();
require_once '../config/db.php';

// function e($string) { 
//     return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8'); 
// }

function require_login() { 
    if (!isset($_SESSION['user_id'])) { 
        header('Location: index'); 
        exit(); 
    } 
}

require_login();

// Configuration de base
$pageTitle = "Gestion des Formations";
$action = $_GET['action'] ?? null;
$id = $_GET['id'] ?? null;

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'intitule' => $_POST['intitule'] ?? '',
        'description' => $_POST['description'] ?? '',
        'duree_semaines' => $_POST['duree_semaines'] ?? null,
        'heures_total' => $_POST['heures_total'] ?? null,
        'prerequis' => $_POST['prerequis'] ?? '',
        'objectifs' => $_POST['objectifs'] ?? '',
        'programme' => $_POST['programme'] ?? '',
        'cout_formation' => $_POST['cout_formation'] ?? null,
        'domaine_id' => $_POST['domaine_id'] ?? null,
        'niveau_sortie' => $_POST['niveau_sortie'] ?? 'Intermédiaire',
        'est_active' => isset($_POST['est_active']) ? 1 : 0
    ];

    try {
        if (isset($_POST['add'])) {
            $sql = "INSERT INTO formation (intitule, description, duree_semaines, heures_total, prerequis, objectifs, programme, cout_formation, domaine_id, niveau_sortie, est_active) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(array_values($data));
            $id = $pdo->lastInsertId();
            $_SESSION['feedback'] = ['type' => 'success', 'message' => 'Formation ajoutée avec succès'];
            header("Location: formations?action=edit&id=$id");
            exit();
            
        } elseif (isset($_POST['update']) && $id) {
            $sql = "UPDATE formation SET 
                    intitule=?, description=?, duree_semaines=?, heures_total=?, prerequis=?, 
                    objectifs=?, programme=?, cout_formation=?, domaine_id=?, niveau_sortie=?, est_active=? 
                    WHERE id=?";
            $stmt = $pdo->prepare($sql);
            $data['id'] = $id;
            $stmt->execute(array_values($data));
            $_SESSION['feedback'] = ['type' => 'success', 'message' => 'Formation mise à jour'];
            header("Location: formations?action=edit&id=$id");
            exit();
            
        } elseif (isset($_POST['delete']) && $id) {
            // Vérifier s'il y a des sessions ou modules liés
            $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM session_formation WHERE formation_id = ?");
            $stmt_check->execute([$id]);
            $has_sessions = $stmt_check->fetchColumn() > 0;
            
            $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM module WHERE formation_id = ?");
            $stmt_check->execute([$id]);
            $has_modules = $stmt_check->fetchColumn() > 0;
            
            if ($has_sessions || $has_modules) {
                $_SESSION['feedback'] = ['type' => 'error', 'message' => 'Impossible de supprimer : des sessions ou modules sont liés à cette formation'];
            } else {
                $stmt = $pdo->prepare("DELETE FROM formation WHERE id = ?");
                $stmt->execute([$id]);
                $_SESSION['feedback'] = ['type' => 'success', 'message' => 'Formation supprimée'];
            }
            header("Location: formations");
            exit();
        }
    } catch (PDOException $e) {
        $_SESSION['feedback'] = ['type' => 'error', 'message' => 'Erreur : ' . $e->getMessage()];
        header("Location: formations" . ($id ? "?action=edit&id=$id" : ""));
        exit();
    }
}

// Récupération des données
$formations = $pdo->query("
    SELECT f.*, d.nom as domaine_nom, d.icone as domaine_icone 
    FROM formation f 
    JOIN domaine_formation d ON f.domaine_id = d.id 
    ORDER BY f.intitule
")->fetchAll();

$domaines = $pdo->query("SELECT id, nom FROM domaine_formation ORDER BY nom")->fetchAll();
$niveaux_sortie = ['Débutant', 'Intermédiaire', 'Avancé', 'Expert'];

// Récupération d'une formation spécifique pour édition
$formation = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM formation WHERE id = ?");
    $stmt->execute([$id]);
    $formation = $stmt->fetch();
}

// Feedback
$feedback = $_SESSION['feedback'] ?? null;
unset($_SESSION['feedback']);

require_once 'partials/header.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> - CFP Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>
    <style>
        .card-hover {
            transition: all 0.3s ease;
            transform: translateY(0);
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        .badge-active {
            background-color: #10B981;
            color: white;
        }
        .badge-inactive {
            background-color: #EF4444;
            color: white;
        }
        .form-section {
            border-left: 4px solid #4F46E5;
            padding-left: 1rem;
            margin-bottom: 2rem;
        }
        .form-section-title {
            color: #4F46E5;
            font-weight: 600;
            margin-bottom: 1rem;
            padding-left: 0.5rem;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="container mx-auto px-4 py-8">
        <!-- En-tête -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Gestion des Formations</h1>
                <p class="text-gray-600">Créez et gérez votre catalogue de formations</p>
            </div>
            <a href="?action=add" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i> Nouvelle formation
            </a>
        </div>

        <?php if ($feedback): ?>
            <div class="mb-6 p-4 rounded-lg text-white font-medium <?= $feedback['type'] === 'success' ? 'bg-green-500' : 'bg-red-500' ?>">
                <?= e($feedback['message']) ?>
            </div>
        <?php endif; ?>

        <?php if ($action === 'add' || $action === 'edit'): ?>
            <!-- Formulaire d'édition/ajout -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-xl font-bold text-gray-800">
                        <?= $action === 'add' ? 'Créer une nouvelle formation' : 'Modifier la formation' ?>
                    </h2>
                </div>
                
                <form method="POST" class="p-6">
                    <input type="hidden" name="<?= $action === 'add' ? 'add' : 'update' ?>">
                    <?php if ($action === 'edit'): ?>
                        <input type="hidden" name="id" value="<?= e($formation['id']) ?>">
                    <?php endif; ?>

                    <div class="form-section">
                        <h3 class="form-section-title">Informations de base</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Intitulé *</label>
                                <input type="text" name="intitule" value="<?= e($formation['intitule'] ?? '') ?>" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Domaine *</label>
                                <select name="domaine_id" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">Sélectionnez un domaine</option>
                                    <?php foreach ($domaines as $domaine): ?>
                                        <option value="<?= e($domaine['id']) ?>" 
                                            <?= (($formation['domaine_id'] ?? '')) == $domaine['id'] ? 'selected' : '' ?>>
                                            <?= e($domaine['nom']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                <textarea name="description" rows="3"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"><?= e($formation['description'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title">Contenu pédagogique</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Prérequis</label>
                                <textarea name="prerequis" rows="4"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"><?= e($formation['prerequis'] ?? '') ?></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Objectifs</label>
                                <textarea name="objectifs" rows="4"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"><?= e($formation['objectifs'] ?? '') ?></textarea>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Programme détaillé</label>
                                <textarea name="programme" rows="6"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"><?= e($formation['programme'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="form-section-title">Paramètres</h3>
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Durée (semaines)</label>
                                <input type="number" name="duree_semaines" value="<?= e($formation['duree_semaines'] ?? '') ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Total (heures)</label>
                                <input type="number" name="heures_total" value="<?= e($formation['heures_total'] ?? '') ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Coût (FCFA)</label>
                                <input type="number" name="cout_formation" value="<?= e($formation['cout_formation'] ?? '') ?>"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Niveau de sortie</label>
                                <select name="niveau_sortie"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                                    <?php foreach ($niveaux_sortie as $niveau): ?>
                                        <option value="<?= e($niveau) ?>" 
                                            <?= (($formation['niveau_sortie'] ?? 'Intermédiaire')) == $niveau ? 'selected' : '' ?>>
                                            <?= e($niveau) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="mt-6 flex items-center">
                            <input type="checkbox" name="est_active" id="est_active" value="1" 
                                   <?= ($formation['est_active'] ?? 1) ? 'checked' : '' ?>
                                   class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                            <label for="est_active" class="ml-2 block text-sm text-gray-700">
                                Formation active (visible pour les candidatures)
                            </label>
                        </div>
                    </div>

                    <div class="flex justify-end gap-4 mt-8">
                        <a href="formations" class="btn btn-secondary">
                            <i class="fas fa-times mr-2"></i> Annuler
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-2"></i> Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        <?php else: ?>
            <!-- Liste des formations -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($formations as $formation): ?>
                    <div class="bg-white rounded-xl shadow-md overflow-hidden card-hover">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold <?= $formation['est_active'] ? 'badge-active' : 'badge-inactive' ?>">
                                    <?= $formation['est_active'] ? 'Active' : 'Inactive' ?>
                                </span>
                                <span class="text-xs text-gray-500">
                                    <i class="fas fa-clock mr-1"></i> <?= $formation['heures_total'] ?? 'N/A' ?> heures
                                </span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2"><?= e($formation['intitule']) ?></h3>
                            <p class="text-gray-600 text-sm line-clamp-2 mb-4"><?= e($formation['description']) ?></p>
                            <div class="flex items-center text-sm text-gray-500">
                                <i class="fas fa-tag mr-2"></i>
                                <span><?= e($formation['domaine_nom']) ?></span>
                            </div>
                        </div>
                        <div class="px-6 py-3 bg-gray-50 border-t border-gray-200 flex justify-between items-center">
                            <span class="text-sm font-medium text-gray-700">
                                <?= number_format($formation['cout_formation'] ?? 0, 0, ',', ' ') ?> FCFA
                            </span>
                            <div class="flex space-x-2">
                                <a href="?action=edit&id=<?= $formation['id'] ?>" class="p-2 text-gray-500 hover:text-indigo-600">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette formation ?');">
                                    <input type="hidden" name="delete">
                                    <input type="hidden" name="id" value="<?= $formation['id'] ?>">
                                    <button type="submit" class="p-2 text-gray-500 hover:text-red-600">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                <a href="modules?formation_id=<?= $formation['id'] ?>" class="p-2 text-gray-500 hover:text-blue-600">
                                    <i class="fas fa-cubes"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (empty($formations)): ?>
                <div class="text-center py-12 bg-white rounded-xl shadow-md">
                    <i class="fas fa-book-open text-4xl text-gray-300 mb-4"></i>
                    <h3 class="text-xl font-medium text-gray-700 mb-2">Aucune formation enregistrée</h3>
                    <p class="text-gray-500 mb-4">Commencez par créer votre première formation</p>
                    <a href="?action=add" class="btn btn-primary inline-flex items-center">
                        <i class="fas fa-plus mr-2"></i> Ajouter une formation
                    </a>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>