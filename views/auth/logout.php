<?php
session_start();

// Détruire toutes les variables de la session
$_SESSION = [];

// Détruire la session
session_destroy();

// Rediriger vers la page de connexion
header('Location: ../../');
exit();
?>