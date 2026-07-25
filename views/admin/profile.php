<?php
// =================================================================
// 1. LOGIQUE SERVEUR
// =================================================================
session_start();
require_once '../config/db.php'; // Assurez-vous que le chemin est correct


function require_login()
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: index');
        exit();
    }
}
require_login();

$user_id = $_SESSION['user_id'];
$feedback = $_SESSION['feedback'] ?? null;
unset($_SESSION['feedback']);

// --- TRAITEMENT DES ACTIONS ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->beginTransaction();
    try {
        // --- Mise à jour des informations du profil ---
        if (isset($_POST['update_profile'])) {
            $nom = trim($_POST['nom']);
            $prenom = trim($_POST['prenom']);
            $email = trim($_POST['email']);

            // Gestion de l'upload de la photo
            $photo_path = $_POST['current_photo']; // Garder l'ancienne par défaut
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = '../uploads/avatars/';
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0775, true);

                $tmp_name = $_FILES['photo']['tmp_name'];
                $file_info = getimagesize($tmp_name);
                if ($file_info === false) {
                    throw new Exception("Le fichier n'est pas une image valide.");
                }

                $file_name = 'user_' . $user_id . '_' . time() . '.' . pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
                $destination = $upload_dir . $file_name;

                if (move_uploaded_file($tmp_name, $destination)) {
                    $photo_path = 'uploads/avatars/' . $file_name; // Chemin relatif pour la BDD
                    // Optionnel: supprimer l'ancienne photo
                    if (!empty($_POST['current_photo']) && file_exists('../' . $_POST['current_photo'])) {
                        unlink('../' . $_POST['current_photo']);
                    }
                } else {
                    throw new Exception("Erreur lors du déplacement du fichier.");
                }
            }

            $sql = "UPDATE utilisateur SET nom = ?, prenom = ?, email = ?, photo = ? WHERE id = ?";
            $pdo->prepare($sql)->execute([$nom, $prenom, $email, $photo_path, $user_id]);
            $_SESSION['feedback'] = ['type' => 'success', 'message' => 'Profil mis à jour avec succès !'];
        }

        // --- Changement de mot de passe ---
        if (isset($_POST['change_password'])) {
            $current_password = $_POST['current_password'];
            $new_password = $_POST['new_password'];
            $confirm_password = $_POST['confirm_password'];

            if ($new_password !== $confirm_password) {
                throw new Exception("Les nouveaux mots de passe ne correspondent pas.");
            }
            if (strlen($new_password) < 8) {
                throw new Exception("Le nouveau mot de passe doit contenir au moins 8 caractères.");
            }

            $stmt = $pdo->prepare("SELECT mot_de_passe FROM utilisateur WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($current_password, $user['mot_de_passe'])) {
                throw new Exception("L'ancien mot de passe est incorrect.");
            }

            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $sql = "UPDATE utilisateur SET mot_de_passe = ? WHERE id = ?";
            $pdo->prepare($sql)->execute([$hashed_password, $user_id]);
            $_SESSION['feedback'] = ['type' => 'success', 'message' => 'Mot de passe changé avec succès !'];
        }

        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['feedback'] = ['type' => 'error', 'message' => $e->getMessage()];
    }
    header("Location: profile");
    exit();
}

// --- RÉCUPÉRATION DES DONNÉES POUR L'AFFICHAGE ---
$pageTitle = "Mon Profil";
$stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
if (!$user) {
    die("Utilisateur non trouvé.");
}
// Initialiser les initiales de l'utilisateur
$user_initials = strtoupper(substr($user['prenom'], 0, 1) . substr($user['nom'], 0, 1));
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
    <style>
        body {
            background-color: #f8fafc;
        }

        .btn {
            @apply inline-flex items-center justify-center font-bold text-sm rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-300;
        }

        .btn-primary {
            @apply px-5 py-2.5 bg-gray-800 text-white hover:bg-gray-700 focus:ring-gray-500 transform hover:-translate-y-0.5;
        }

        .form-label {
            @apply block text-sm font-semibold text-gray-700 mb-1;
        }

        .form-input {
            @apply mt-1 block w-full rounded-md border-2 border-gray-200 bg-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50 transition-all duration-200 py-2 px-3;
        }
    </style>
</head>

<body class="font-sans">
    <div class="container mx-auto px-6 py-8">

        <header class="mb-10">
            <h1 class="text-4xl font-extrabold text-gray-800 tracking-tight">Mon Profil</h1>
            <p class="text-gray-500 mt-1">Gérez vos informations personnelles et votre mot de passe.</p>
        </header>

        <?php if ($feedback): ?>
            <div class="p-4 mb-6 rounded-lg font-semibold text-white <?= $feedback['type'] === 'success' ? 'bg-green-500' : 'bg-red-500' ?>">
                <i class="fas <?= $feedback['type'] === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle' ?> mr-2"></i>
                <?= e($feedback['message']) ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Colonne 1: Formulaire d'informations -->
            <div class="lg:col-span-2 bg-white rounded-xl shadow-lg border border-gray-200">
                <form action="profile.php" method="POST" enctype="multipart/form-data">
                    <div class="p-8">
                        <h2 class="text-xl font-bold text-gray-800 mb-6">Informations du profil</h2>
                        <div class="flex items-center gap-6 mb-8">
                            <?php
                            $avatar_path = !empty($user['photo']) && file_exists('../' . $user['photo']) ? '../' . $user['photo'] : '';
                            ?>
                            <?php if ($avatar_path): ?>
                                <img src="<?= e($avatar_path) ?>" alt="Avatar" class="h-24 w-24 rounded-full object-cover border-4 border-white shadow-md">
                            <?php else: ?>
                                <div class="h-24 w-24 rounded-full flex items-center justify-center text-white text-4xl font-bold bg-indigo-500 border-4 border-white shadow-md">
                                    <?= e(substr($user['prenom'], 0, 1) . substr($user['nom'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                            <div>
                                <label for="photo" class="btn bg-gray-200 text-gray-800 hover:bg-gray-300 py-2 px-4 cursor-pointer">
                                    <i class="fas fa-upload mr-2"></i> Changer la photo
                                </label>
                                <input type="file" name="photo" id="photo" class="hidden">
                                <p class="text-xs text-gray-500 mt-2">JPG, PNG, GIF. Max 2MB.</p>
                                <input type="hidden" name="current_photo" value="<?= e($user['photo']) ?>">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div><label for="prenom" class="form-label">Prénom</label><input type="text" id="prenom" name="prenom" value="<?= e($user['prenom']) ?>" required class="form-input"></div>
                            <div><label for="nom" class="form-label">Nom</label><input type="text" id="nom" name="nom" value="<?= e($user['nom']) ?>" required class="form-input"></div>
                            <div class="md:col-span-2"><label for="email" class="form-label">Email</label><input type="email" id="email" name="email" value="<?= e($user['email']) ?>" required class="form-input"></div>
                            <div class="md:col-span-2"><label for="role" class="form-label">Rôle</label><input type="text" id="role" name="role" value="<?= e($user['role']) ?>" readonly class="form-input bg-gray-100 cursor-not-allowed"></div>
                        </div>
                    </div>
                    <div class="px-8 py-4 bg-gray-50 border-t text-right">
                        <button type="submit" name="update_profile" class="btn btn-primary">Enregistrer les modifications</button>
                    </div>
                </form>
            </div>

            <!-- Colonne 2: Formulaire de mot de passe -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-200">
                <form action="profile" method="POST">
                    <div class="p-8">
                        <h2 class="text-xl font-bold text-gray-800 mb-6">Changer le mot de passe</h2>
                        <div class="space-y-4">
                            <div><label for="current_password" class="form-label">Ancien mot de passe</label><input type="password" id="current_password" name="current_password" required class="form-input"></div>
                            <div><label for="new_password" class="form-label">Nouveau mot de passe</label><input type="password" id="new_password" name="new_password" required class="form-input"></div>
                            <div><label for="confirm_password" class="form-label">Confirmer le nouveau mot de passe</label><input type="password" id="confirm_password" name="confirm_password" required class="form-input"></div>
                        </div>
                    </div>
                    <div class="px-8 py-4 bg-gray-50 border-t text-right">
                        <button type="submit" name="change_password" class="btn btn-primary">Changer le mot de passe</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>