<?php
session_start();
require_once '../config/db.php';

// // Redirection si déjà connecté
// if (isset($_SESSION['user_id'])) {
//     header("Location: dashboard");
//     exit;
// }

// Traitement du formulaire d'inscription
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = filter_input(INPUT_POST, 'nom');
    $prenom = filter_input(INPUT_POST, 'prenom');
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    $role = 'candidat'; // Rôle par défaut

    // Validation
    $errors = [];
    
    if (empty($nom) || empty($prenom) || empty($email) || empty($password)) {
        $errors[] = "Tous les champs sont obligatoires";
    }
    
    if ($password !== $password_confirm) {
        $errors[] = "Les mots de passe ne correspondent pas";
    }
    
    if (strlen($password) < 8) {
        $errors[] = "Le mot de passe doit contenir au moins 8 caractères";
    }
    
    // Vérifier si l'email existe déjà
    $stmt = $pdo->prepare("SELECT id FROM utilisateur WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->rowCount() > 0) {
        $errors[] = "Cet email est déjà utilisé";
    }
    
    // Si pas d'erreurs, créer le compte
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $prenom, $email, $hashed_password, $role]);
        
        $_SESSION['register_success'] = true;
        header("Location: login");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - CFP-MD</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Styles similaires à login.php avec quelques ajustements */
        :root {
            --primary: #3498db;
            --secondary: #2ecc71;
            --dark: #2c3e50;
            --light: #ecf0f1;
            --danger: #e74c3c;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background-color: var(--light);
            display: flex;
            min-height: 100vh;
            overflow: scroll;
        }
        
        .hero-background {
            position: absolute;
            width: 100%;
            height: 100%;
            background: url('../../assets/img/bc2.jpg') center/cover no-repeat;
            filter: blur(7px) brightness(0.6);
            z-index: -1;
            animation: zoomEffect 20s infinite alternate;
        }
        
        @keyframes zoomEffect {
            0% { transform: scale(1); }
            100% { transform: scale(1.1); }
        }
        
        .register-container {
           
            margin: auto;
            background: rgba(255, 255, 255, 0.9);
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(5px);
            animation: fadeIn 0.8s ease-out;
            position: relative;
            overflow-y: scroll;
            overflow: hidden;
        }
        
        .register-container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                to bottom right,
                rgba(46, 204, 113, 0.1),
                rgba(52, 152, 219, 0.1)
            );
            transform: rotate(30deg);
            z-index: -1;
            animation: rotateBG 15s linear infinite;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        
        .logo img {
            height: 70px;
            transition: transform 0.3s;
        }
        
        h1 {
            text-align: center;
            color: var(--dark);
            margin-bottom: 1.5rem;
            font-weight: 600;
        }
        
        .form-group {
            margin-bottom: 1.2rem;
            position: relative;
        }
        
        .form-row {
            display: flex;
            gap: 15px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--dark);
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(46, 204, 113, 0.2);
            outline: none;
        }
        
        .btn {
            display: block;
            width: 100%;
            padding: 12px;
            background: linear-gradient(to right, var(--secondary), var(--primary));
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(46, 204, 113, 0.3);
            margin-top: 1rem;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(46, 204, 113, 0.4);
        }
        
        .error-message {
            color: var(--danger);
            background: rgba(231, 76, 60, 0.1);
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 1rem;
            animation: shake 0.5s;
        }
        
        .password-strength {
            margin-top: 5px;
            height: 5px;
            background: #eee;
            border-radius: 5px;
            overflow: hidden;
        }
        
        .strength-bar {
            height: 100%;
            width: 0;
            background: var(--danger);
            transition: width 0.3s, background 0.3s;
        }
        
        .links {
            text-align: center;
            margin-top: 1.5rem;
            color: var(--dark);
        }
        
        .links a {
            color: var(--primary);
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .links a:hover {
            color: var(--secondary);
            text-decoration: underline;
        }
        
        /* Animation des bulles */
        .bubbles {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            overflow: hidden;
            z-index: -1;
        }
        
        .bubble {
            position: absolute;
            bottom: -100px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            animation: rise 15s infinite linear;
        }
        
        @keyframes rise {
            0% { 
                bottom: -100px;
                transform: translateX(0);
            }
            50% {
                transform: translateX(100px);
            }
            100% { 
                bottom: 1080px;
                transform: translateX(-200px);
            }
        }
    </style>
</head>
<body>
    <div class="hero-background"></div>
    
    <div class="bubbles">
        <?php for ($i = 0; $i < 20; $i++): ?>
            <div class="bubble" style="
                width: <?= rand(20, 80) ?>px;
                height: <?= rand(20, 80) ?>px;
                left: <?= rand(0, 100) ?>%;
                animation-delay: <?= rand(0, 15) ?>s;
                animation-duration: <?= rand(10, 30) ?>s;
                opacity: <?= rand(5, 10) / 10 ?>s;"></div>
        <?php endfor; ?>
    </div>
    
    <div class="register-container">
        <div class="logo">
            <img src="../../assets/img/logo_blue.png" alt="CFP-MD Logo">
        </div>
        
        <h1>Créer un compte</h1>
        
        <?php if (!empty($errors)): ?>
            <?php foreach ($errors as $error): ?>
                <div class="error-message"><?= htmlspecialchars($error) ?></div>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <form action="register" method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" class="form-control" 
                           value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
                </div>
                
                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" class="form-control" 
                           value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label for="email">Adresse Email</label>
                <input type="email" id="email" name="email" class="form-control" 
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            
            <div class="form-row">
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" class="form-control">
                <div class="password-strength">
                    <div class="strength-bar" id="strength-bar"></div>
                </div>
            </div>
            
            <div class="form-group">
                <label for="password_confirm">Confirmer le mot de passe</label>
                <input type="password" id="password_confirm" name="password_confirm" class="form-control">
            </div>
            </div>
            <button type="submit" class="btn">S'inscrire</button>
        </form>
        
        <div class="links">
            Déjà un compte ? <a href="login">Connectez-vous</a>
        </div>
    </div>

    <script>
        // Animation de la barre de force du mot de passe
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('strength-bar');
            let strength = 0;
            
            if (password.length > 0) strength += 1;
            if (password.length >= 8) strength += 1;
            if (/[A-Z]/.test(password)) strength += 1;
            if (/[0-9]/.test(password)) strength += 1;
            if (/[^A-Za-z0-9]/.test(password)) strength += 1;
            
            // Mise à jour de la barre
            const width = strength * 20;
            strengthBar.style.width = width + '%';
            
            // Changement de couleur
            if (strength <= 1) {
                strengthBar.style.backgroundColor = 'var(--danger)';
            } else if (strength <= 3) {
                strengthBar.style.backgroundColor = '#f39c12';
            } else {
                strengthBar.style.backgroundColor = 'var(--secondary)';
            }
        });
        
        // Effet de flottement pour le formulaire
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.querySelector('.register-container');
            form.style.opacity = '0';
            form.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                form.style.transition = 'opacity 0.8s ease-out, transform 0.8s ease-out';
                form.style.opacity = '1';
                form.style.transform = 'translateY(0)';
            }, 100);
            
            // Effet au survol des inputs
            const inputs = document.querySelectorAll('.form-control');
            inputs.forEach(input => {
                input.addEventListener('focus', () => {
                    input.parentElement.querySelector('label').style.color = 'var(--secondary)';
                });
                
                input.addEventListener('blur', () => {
                    input.parentElement.querySelector('label').style.color = 'var(--dark)';
                });
            });
        });
    </script>
</body>
</html>