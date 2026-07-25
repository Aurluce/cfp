<?php
// Démarrer la session en haut de chaque page
session_start();

// Inclure la configuration de la base de données
require_once '../config/db.php';

// Si le candidat est déjà connecté, le rediriger vers son tableau de bord
if (isset($_SESSION['candidat_id'])) {
    header('Location: ../candidats/dashboard');
    exit();
}

$error_message = '';

// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';

    if (empty($email) || empty($mot_de_passe)) {
        $error_message = "Veuillez remplir tous les champs.";
    } else {
        try {
            // Connexion à la base de données via PDO
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

            // Préparer la requête pour trouver le candidat par email
            $stmt = $pdo->prepare("SELECT * FROM candidat WHERE email = :email");
            $stmt->execute([':email' => $email]);
            $candidat = $stmt->fetch();

            // Vérifier si un candidat a été trouvé et si le mot de passe correspond
            if ($candidat && password_verify($mot_de_passe, $candidat['mot_de_passe'])) {
                // La correspondance est correcte, la connexion réussit

                // Régénérer l'ID de session pour la sécurité
                session_regenerate_id(true);

                // Stocker les informations du candidat dans la session
                $_SESSION['candidat_id'] = $candidat['id'];
                $_SESSION['candidat_nom'] = $candidat['prenom'] . ' ' . $candidat['nom'];
                $_SESSION['candidat_email'] = $candidat['email'];
                
                // Rediriger vers le tableau de bord du candidat
                header('Location: ../candidats/dashboard');
                exit();
            } else {
                // Informations incorrectes
                $error_message = "Email ou mot de passe incorrect.";
            }

        } catch (PDOException $e) {
            $error_message = "Erreur de connexion. Veuillez réessayer plus tard.";
            error_log($e->getMessage()); // Pour le débogage
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Candidat - Connexion CFP-MD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --primary-color: #12368C;
            --primary-dark: #0d2c5a;
            --secondary-color: #6c757d;
            --light-bg: #f8fafc;
        }
        
        body { 
            background-color: var(--light-bg); 
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        
        .login-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .login-card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .login-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            padding: 3rem 2rem;
            text-align: center;
        }
        
        .login-header img {
            max-width: 150px;
            margin-bottom: 1.5rem;
            transition: transform 0.3s ease;
        }
        
        .login-header img:hover {
            transform: scale(1.05);
        }
        
        .login-header h2 {
            margin-bottom: 0.5rem;
            font-weight: 700;
        }
        
        .login-body {
            padding: 3rem;
            background-color: white;
        }
        
        .form-control {
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            border: 1px solid #dee2e6;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(18, 54, 140, 0.15);
        }
        
        .input-group-text {
            background-color: #f8f9fa;
            border-radius: 0.5rem 0 0 0.5rem !important;
        }
        
        .password-toggle {
            cursor: pointer;
            background-color: #f8f9fa;
            border-radius: 0 0.5rem 0.5rem 0 !important;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            padding: 0.75rem;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(18, 54, 140, 0.3);
        }
        
        .alert {
            border-radius: 0.5rem;
        }
        
        .login-footer {
            text-align: center;
            padding: 1.5rem;
            background-color: #f8f9fa;
            border-top: 1px solid #dee2e6;
        }
        
        .login-footer a {
            color: var(--primary-color);
            font-weight: 500;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .login-footer a:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }
        
        @media (max-width: 768px) {
            .login-container {
                padding: 1rem;
            }
            
            .login-body {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="row g-0">
            <div class="col-lg-6 d-none d-lg-flex">
                <div class="h-100 d-flex align-items-center justify-content-center" style="background: linear-gradient(rgba(18, 54, 140, 0.8), rgba(18, 54, 140, 0.8)), url('../../assets/img/login-bg.jpg') center/cover;">
                    <div class="text-white p-5 text-center">
                        <h2 class="mb-4">Centre de Formation Professionnelle</h2>
                        <p class="lead">Connectez-vous pour accéder à votre espace personnel et suivre votre formation.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="login-card h-100">
                    <div class="login-header">
                        <img src="../../assets/img/logo_blue.png" alt="Logo CFP-MD">
                        <h2>Espace Candidat</h2>
                        <p>Connectez-vous avec vos identifiants</p>
                    </div>
                    
                    <div class="login-body">
                        <?php if (!empty($error_message)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <?= htmlspecialchars($error_message) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form action="connexion" method="POST" class="needs-validation" novalidate>
                            <div class="mb-4">
                                <label for="email" class="form-label">Adresse Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                    <div class="invalid-feedback">
                                        Veuillez entrer une adresse email valide.
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="mot_de_passe" class="form-label">Mot de passe</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" required>
                                    <span class="input-group-text password-toggle" onclick="togglePassword()">
                                        <i class="fas fa-eye" id="toggleIcon"></i>
                                    </span>
                                    <div class="invalid-feedback">
                                        Veuillez entrer votre mot de passe.
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="rememberMe">
                                    <label class="form-check-label" for="rememberMe">
                                        Se souvenir de moi
                                    </label>
                                </div>
                                <a href="forgot" class="text-decoration-none">Mot de passe oublié ?</a>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-sign-in-alt me-2"></i> Se connecter
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <div class="login-footer">
                        <p class="mb-0">Vous n'avez pas de compte ? <a href="../../inscription">S'inscrire maintenant</a></p>
                        <p class="mt-2 mb-0"><a href="login">Accès espace utilisateur</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Fonction pour basculer la visibilité du mot de passe
        function togglePassword() {
            const passwordInput = document.getElementById('mot_de_passe');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
        
        // Validation du formulaire côté client
        (function () {
            'use strict'
            
            // Récupérer tous les formulaires auxquels nous voulons appliquer des styles de validation Bootstrap personnalisés
            const forms = document.querySelectorAll('.needs-validation')
            
            // Boucle sur eux et empêcher la soumission
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    
                    form.classList.add('was-validated')
                }, false)
            })
        })()
    </script>
</body>
</html>