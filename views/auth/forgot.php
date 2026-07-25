<?php
// forgot.php

// Inclure PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../../vendor/autoload.php';

$message = '';
$message_type = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    require '../config/db.php';
    
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);

    if ($email) {
        // Préparer la requête pour trouver l'utilisateur par email
        $stmt = $pdo->prepare("SELECT id FROM utilisateur WHERE email = ? AND est_actif = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // IMPORTANT : Pour des raisons de sécurité, nous affichons le même message
        // que l'email existe ou non, pour éviter "l'énumération d'utilisateurs".
        // Le traitement (génération de token, envoi d'email) ne se fait que si l'utilisateur existe.

        if ($user) {
            // Générer un jeton de réinitialisation sécurisé
            $token = bin2hex(random_bytes(32));
            $token_hash = hash("sha256", $token);

            // Définir une date d'expiration (ex: 1 heure)
            $expiry_date = date("Y-m-d H:i:s", time() + 3600);

            // Mettre à jour l'utilisateur avec le jeton et la date d'expiration
            try {
                $update_stmt = $pdo->prepare("UPDATE utilisateur SET reset_token_hash = ?, reset_token_expires_at = ? WHERE id = ?");
                $update_stmt->execute([$token_hash, $expiry_date, $user['id']]);

                // Préparer et envoyer l'email avec PHPMailer
                $mail = new PHPMailer(true);
                
                try {
                    // --- CONFIGURATION SMTP ---
                    // À personnaliser avec vos informations de serveur d'envoi
                    $mail->isSMTP();
                    $mail->Host       = 'smtp.gmail.com'; // Ex: smtp.gmail.com, smtp.mailgun.org
                    $mail->SMTPAuth   = true;
                    $mail->Username   = 'aurlucefeudjio8@gmail.com'; // Votre email SMTP
                    $mail->Password   = 'rqzgcdopftoexhsj';    // Votre mot de passe SMTP ou clé d'application
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // ou PHPMailer::ENCRYPTION_SMTPS
                    $mail->Port       = 587; // ou 465 pour SMTPS

                    // Destinataires
                    $mail->setFrom('no-reply@votresite.com', 'Support CFP');
                    $mail->addAddress($email);

                    // Contenu de l'email
                    $mail->isHTML(true);
                    $mail->CharSet = 'UTF-8';
                    $mail->Subject = 'Réinitialisation de votre mot de passe';
                    
                    // Lien de réinitialisation (adaptez l'URL à votre environnement)
                    $reset_link = "http://localhost/votre_projet/reset_password?token=" . $token;

                    $mail->Body    = "Bonjour,<br><br>Vous avez demandé une réinitialisation de votre mot de passe. Veuillez cliquer sur le lien ci-dessous pour continuer :<br><br>"
                                   . "<a href='" . $reset_link . "'>Réinitialiser mon mot de passe</a><br><br>"
                                   . "Ce lien expirera dans une heure.<br><br>"
                                   . "Si vous n'avez pas demandé cette réinitialisation, veuillez ignorer cet email.<br><br>"
                                   . "Cordialement,<br>L'équipe CFP";

                    $mail->AltBody = "Bonjour,\n\nPour réinitialiser votre mot de passe, veuillez copier et coller ce lien dans votre navigateur : " . $reset_link . "\n\nCe lien expirera dans une heure.\n\nCordialement,\nL'équipe CFP";

                    $mail->send();

                } catch (Exception $e) {
                    // En cas d'échec de l'envoi, on ne notifie pas l'utilisateur pour la sécurité
                    // mais on peut logger l'erreur côté serveur
                    error_log("PHPMailer Error: {$mail->ErrorInfo}");
                }

            } catch (PDOException $e) {
                // Gérer les erreurs de base de données (ex: token dupliqué)
                error_log("Database Error: " . $e->getMessage());
            }
        }
        
        // Message générique affiché dans tous les cas
        $message = "Si un compte est associé à cette adresse e-mail, un lien de réinitialisation vous a été envoyé. Veuillez vérifier votre boîte de réception (et vos spams).";
        $message_type = 'success';

    } else {
        $message = "Veuillez entrer une adresse e-mail valide.";
        $message_type = 'danger';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié - CFP</title>
    <!-- Inclure Bootstrap pour un style rapide -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5 mt-5">
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title text-center mb-4">Mot de passe oublié</h3>
                        <p class="text-muted text-center">Entrez votre adresse e-mail et nous vous enverrons un lien pour réinitialiser votre mot de passe.</p>

                        <?php if ($message): ?>
                            <div class="alert alert-<?php echo $message_type; ?>" role="alert">
                                <?php echo htmlspecialchars($message); ?>
                            </div>
                        <?php endif; ?>

                        <form action="forgot" method="post">
                            <div class="mb-3">
                                <label for="email" class="form-label">Adresse e-mail</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Envoyer le lien</button>
                            </div>
                        </form>
                        <div class="text-center mt-3">
                            <a href="connexion">Retour à la connexion</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>