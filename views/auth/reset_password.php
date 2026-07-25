<?php
// reset_password.php

require '../config/db.php';

$token = $_GET['token'] ?? null;
$error = '';
$success = '';
$show_form = false;

if (!$token) {
    $error = "Le jeton est manquant. La page ne peut pas être affichée.";
} else {
    // Hasher le token reçu pour le comparer à celui dans la BDD
    $token_hash = hash("sha256", $token);
    
    // Vérifier si le token est valide ET n'a pas expiré
    $stmt = $pdo->prepare("SELECT id FROM utilisateur WHERE reset_token_hash = ? AND reset_token_expires_at > NOW()");
    $stmt->execute([$token_hash]);
    $user = $stmt->fetch();

    if (!$user) {
        $error = "Ce lien de réinitialisation est invalide ou a expiré. Veuillez faire une nouvelle demande.";
    } else {
        $show_form = true;
        // Le token est valide, on peut afficher le formulaire
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $show_form) {
    
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    $posted_token = $_POST['token']; // Récupérer le token du formulaire

    // Re-vérifier le token posté pour s'assurer qu'il correspond
    if ($token !== $posted_token) {
        $error = "Erreur de soumission du formulaire. Veuillez réessayer.";
    } elseif (strlen($password) < 8) {
        $error = "Le mot de passe doit contenir au moins 8 caractères.";
    } elseif ($password !== $password_confirm) {
        $error = "Les mots de passe ne correspondent pas.";
    } else {
        // Tout est bon, on met à jour le mot de passe
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        // Mettre à jour le mot de passe et effacer le token de réinitialisation
        $update_stmt = $pdo->prepare("UPDATE utilisateur SET mot_de_passe = ?, reset_token_hash = NULL, reset_token_expires_at = NULL WHERE id = ?");
        $update_stmt->execute([$password_hash, $user['id']]);

        $success = "Votre mot de passe a été réinitialisé avec succès ! Vous pouvez maintenant vous connecter.";
        $show_form = false; // Cacher le formulaire après succès
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialiser le mot de passe - CFP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5 mt-5">
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title text-center mb-4">Réinitialiser le mot de passe</h3>

                        <?php if ($error): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo htmlspecialchars($error); ?>
                                <?php if (!$show_form): ?>
                                    <div class="mt-2"><a href="forgot">Faire une nouvelle demande</a></div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($success): ?>
                            <div class="alert alert-success" role="alert">
                                <?php echo htmlspecialchars($success); ?>
                            </div>
                            <div class="d-grid">
                                <a href="login" class="btn btn-primary">Se connecter</a>
                            </div>
                        <?php endif; ?>

                        <?php if ($show_form): ?>
                        <form action="reset_password?token=<?php echo htmlspecialchars($token); ?>" method="post">
                            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                            <div class="mb-3">
                                <label for="password" class="form-label">Nouveau mot de passe</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="mb-3">
                                <label for="password_confirm" class="form-label">Confirmer le mot de passe</label>
                                <input type="password" class="form-control" id="password_confirm" name="password_confirm" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Mettre à jour le mot de passe</button>
                            </div>
                        </form>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>