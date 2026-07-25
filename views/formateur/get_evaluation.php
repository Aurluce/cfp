<?php
session_start();
require_once '../config/db.php';

// Vérification de l'authentification
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Formateur') {
    http_response_code(403);
    echo json_encode(['error' => 'Accès non autorisé']);
    exit();
}

$formateur_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $evaluation_id = $_GET['id'];
    
    try {
        $stmt = $pdo->prepare("
            SELECT e.*
            FROM evaluation e
            JOIN session_module sm ON e.session_module_id = sm.id
            JOIN session_formation sf ON sm.session_formation_id = sf.id
            WHERE e.id = ? AND sf.formateur_id = ?
        ");
        $stmt->execute([$evaluation_id, $formateur_id]);
        $evaluation = $stmt->fetch();
        
        if ($evaluation) {
            header('Content-Type: application/json');
            echo json_encode($evaluation);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Évaluation non trouvée']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Erreur serveur: ' . $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Requête invalide']);
}
?> 