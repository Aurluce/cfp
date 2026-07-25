<?php
/**
 * Script de traitement du formulaire d'admission.
 *
 * VERSION CORRIGÉE :
 * - Remplace l'obsolète FILTER_SANITIZE_STRING par htmlspecialchars() pour la protection XSS.
 * - Utilise l'opérateur de coalescence nulle (??) pour éviter les erreurs si une clé POST est absente.
 * - Structure la validation pour plus de clarté.
 */

// Affiche toutes les erreurs sauf les notices de dépréciation (bon pour la transition)
// En production, il est mieux de mettre display_errors à 'Off' dans php.ini
// error_reporting(E_ALL & ~E_DEPRECATED); 

// 1. Vérifier que la méthode de requête est POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: admission.php");
    exit("Accès non autorisé.");
}

// 2. Inclure la connexion à la base de données
require_once 'db_connect.php';

// 3. Récupération et Nettoyage des Données
// On utilise htmlspecialchars pour se protéger contre les failles XSS.
// L'opérateur '??' assigne une chaîne vide si la variable POST n'existe pas, évitant les erreurs.
$nom_complet = htmlspecialchars($_POST['nom_complet'] ?? '', ENT_QUOTES, 'UTF-8');
$date_naissance = htmlspecialchars($_POST['date_naissance'] ?? '', ENT_QUOTES, 'UTF-8');
$sexe = htmlspecialchars($_POST['sexe'] ?? '', ENT_QUOTES, 'UTF-8');
$ville = htmlspecialchars($_POST['ville'] ?? '', ENT_QUOTES, 'UTF-8');
$profession = htmlspecialchars($_POST['profession'] ?? '', ENT_QUOTES, 'UTF-8');
$telephone = htmlspecialchars($_POST['telephone'] ?? '', ENT_QUOTES, 'UTF-8');
$type_formation = htmlspecialchars($_POST['type_formation'] ?? '', ENT_QUOTES, 'UTF-8');
$horaire = htmlspecialchars($_POST['horaire'] ?? '', ENT_QUOTES, 'UTF-8');
$duree = htmlspecialchars($_POST['duree'] ?? '', ENT_QUOTES, 'UTF-8');
$source_decouverte = htmlspecialchars($_POST['source_decouverte'] ?? '', ENT_QUOTES, 'UTF-8');
$motivation = htmlspecialchars($_POST['motivation'] ?? '', ENT_QUOTES, 'UTF-8');

// Pour les champs qui nécessitent une validation spécifique, on garde filter_input.
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$formation_id = filter_input(INPUT_POST, 'formation_id', FILTER_VALIDATE_INT);
$confirmation_prerequis = filter_input(INPUT_POST, 'confirmation_prerequis', FILTER_VALIDATE_BOOLEAN);


// 4. Validation Côté Serveur
$errors = [];
if (empty($nom_complet)) { $errors[] = "Le nom complet est obligatoire."; }
if (empty($date_naissance)) { $errors[] = "La date de naissance est obligatoire."; }
if (empty($sexe)) { $errors[] = "Le sexe est obligatoire."; }
if ($email === false) { $errors[] = "L'adresse email n'est pas valide."; }
if ($formation_id === false) { $errors[] = "Le choix de la formation est invalide."; }
if ($confirmation_prerequis === false) { $errors[] = "Vous devez confirmer les prérequis."; }
// ... ajoutez ici toutes les autres validations nécessaires.


// Si des erreurs sont trouvées, on arrête et on affiche les erreurs.
if (!empty($errors)) {
    // Il serait idéal de rediriger vers le formulaire en affichant les erreurs.
    // Pour l'instant, on arrête le script de manière informative.
    http_response_code(400); // Bad Request
    die("Erreur de validation : <br> - " . implode("<br> - ", $errors));
}


// 5. Préparer et Exécuter la Requête SQL
$sql = "INSERT INTO admissions (
            nom_complet, date_naissance, sexe, ville, profession, telephone, email, 
            type_formation, horaire, duree, formation_id, source_decouverte, 
            motivation, confirmation_prerequis
        ) VALUES (
            :nom_complet, :date_naissance, :sexe, :ville, :profession, :telephone, :email, 
            :type_formation, :horaire, :duree, :formation_id, :source_decouverte, 
            :motivation, :confirmation_prerequis
        )";

try {
    $stmt = $pdo->prepare($sql);

    // Lier les valeurs nettoyées aux paramètres.
    // La liaison des paramètres protège contre les injections SQL.
    $stmt->bindParam(':nom_complet', $nom_complet);
    $stmt->bindParam(':date_naissance', $date_naissance);
    $stmt->bindParam(':sexe', $sexe);
    $stmt->bindParam(':ville', $ville);
    $stmt->bindParam(':profession', $profession);
    $stmt->bindParam(':telephone', $telephone);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':type_formation', $type_formation);
    $stmt->bindParam(':horaire', $horaire);
    $stmt->bindParam(':duree', $duree);
    $stmt->bindParam(':formation_id', $formation_id, PDO::PARAM_INT);
    $stmt->bindParam(':source_decouverte', $source_decouverte);
    $stmt->bindParam(':motivation', $motivation);
    $stmt->bindParam(':confirmation_prerequis', $confirmation_prerequis, PDO::PARAM_BOOL);

    $stmt->execute();

    // 6. Redirection vers la page de remerciement (maintenant possible)
    header("Location: merci.html");
    exit();

} catch (PDOException $e) {
    error_log("Erreur d'insertion dans la base de données : " . $e->getMessage());
    http_response_code(500);
    die("Une erreur serveur est survenue lors de l'enregistrement de votre candidature. Veuillez réessayer.");
}
?>