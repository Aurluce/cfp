<?php
/**
 * Fichier de connexion à la base de données.
 *
 * Ce script gère la configuration et l'établissement de la connexion
 * à la base de données MySQL en utilisant PDO.
 * Il est conçu pour être inclus au début des scripts qui nécessitent un accès à la BDD.
 */

// 1. Paramètres de connexion à la base de données
// Il est recommandé de stocker ces informations sensibles en dehors du répertoire public,
// par exemple dans des variables d'environnement.
$config = [
    'db_host' => 'localhost',         // L'hôte de votre base de données (souvent 'localhost')
    'db_name' => 'CFP',               // Le nom de votre base de données
    'db_user' => 'root',              // Votre nom d'utilisateur pour la BDD
    'db_pass' => '',                  // Votre mot de passe (laisser vide si pas de mot de passe)
    'db_charset' => 'utf8mb4'         // L'encodage des caractères
];

// 2. Construction du DSN (Data Source Name)
// Le DSN contient les informations requises pour se connecter à la base.
$dsn = "mysql:host={$config['db_host']};dbname={$config['db_name']};charset={$config['db_charset']}";

// 3. Options de configuration pour PDO
// Ces options optimisent la connexion et la gestion des erreurs.
$options = [
    // L'option la plus importante : elle dit à PDO de lancer une exception en cas d'erreur. [1, 2, 8]
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    // Définit le mode de récupération par défaut en tableau associatif. [10, 13]
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    // Désactive l'émulation des requêtes préparées, pour utiliser les vraies requêtes préparées du SGBD. [10]
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// 4. Création de l'instance PDO dans un bloc try...catch
// Cela permet de capturer les erreurs de connexion de manière sécurisée. [5, 6, 7]
try {
    // On tente de créer une nouvelle instance de l'objet PDO.
    $pdo = new PDO($dsn, $config['db_user'], $config['db_pass'], $options);
} catch (PDOException $e) {
    // Si la connexion échoue, on "attrape" l'exception.
    // Il est crucial de ne PAS afficher les détails de l'erreur en production.
    // On affiche un message générique à l'utilisateur.
    http_response_code(503); // Service Unavailable
    die("Erreur : Impossible de se connecter à la base de données. Veuillez réessayer plus tard.");
    
    // Pour le développement, vous pouvez décommenter la ligne suivante pour voir l'erreur détaillée :
    // die("ERREUR DE CONNEXION A LA BDD : " . $e->getMessage());
}
?>