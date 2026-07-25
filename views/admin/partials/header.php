<?php
// partials/header.php

// Ce fichier est maintenant auto-suffisant. Il gère la session et la connexion à la BDD.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// ignorer les erreurs de warning pour les chemins
if (error_reporting() & (E_WARNING | E_NOTICE)) {
    error_reporting(error_reporting() & ~(E_WARNING | E_NOTICE));
}
require '../config/db.php'; // Assurez-vous que le chemin vers bd.php est correct

// =================================================================
// 1. LOGIQUE & RÉCUPÉRATION DES DONNÉES POUR LE HEADER
// =================================================================

// Initialisation des variables pour éviter les erreurs si l'utilisateur n'est pas connecté
$currentUser = null;
$user_initials = '?';
$notifications = [];
$notification_count = 0;

// On ne récupère les données que si l'utilisateur est bien identifié
if (isset($_SESSION['user_id'])) {
    // Récupérer les infos de l'utilisateur connecté
    $stmtUser = $pdo->prepare("SELECT nom, prenom, role, photo FROM utilisateur WHERE id = ?");
    $stmtUser->execute([$_SESSION['user_id']]);
    $currentUser = $stmtUser->fetch();

    if ($currentUser) {
        // Préparer les initiales pour l'avatar de secours
        $user_initials = strtoupper(substr($currentUser['prenom'], 0, 1) . substr($currentUser['nom'], 0, 1));
    }

    // Récupérer les 5 dernières candidatures comme "notifications"
    $stmtNotifications = $pdo->query("
        SELECT c.nom, c.prenom, f.intitule, cand.date_depot
        FROM candidature cand
        JOIN candidat c ON cand.candidat_id = c.id
        JOIN session_formation sf ON cand.session_id = sf.id
        JOIN formation f ON sf.formation_id = f.id
        ORDER BY cand.date_depot DESC
        LIMIT 5
    ");
    $notifications = $stmtNotifications->fetchAll();
    $notification_count = count($notifications);
}

// =================================================================
// 2. FONCTIONS UTILITAIRES POUR LE TEMPLATE
// =================================================================

function e($string) { 
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8'); 
}

function time_ago($datetime) {
    if (!$datetime) return '';
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);
    // $diff->w = floor($diff->d / 7);
    // $diff->d -= $diff->w * 7;
    $string = ['y' => 'an', 'm' => 'mois', 'w' => 'semaine', 'd' => 'jour', 'h' => 'heure', 'i' => 'minute', 's' => 'seconde'];
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }
    $string = array_slice($string, 0, 1);
    return $string ? 'il y a ' . implode(', ', $string) : 'à l\'instant';
}

// =================================================================
// 3. AFFICHAGE HTML
// =================================================================
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Dashboard') ?> - CFP Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style> [x-cloak] { display: none !important; } </style>
</head>
<body class="bg-gray-100 font-sans">
    <div x-data="{ sidebarOpen: window.innerWidth > 768 }" @resize.window="sidebarOpen = window.innerWidth > 768" class="flex h-screen bg-gray-200">
        <?php require_once 'sidebar.php'; // Le sidebar est toujours nécessaire ?>
        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="flex-shrink-0 bg-white border-b">
                <div class="flex items-center justify-between p-2 h-16">
                    <!-- Section Gauche: Titre et Menu Burger -->
                    <div class="flex items-center">
                        <button @click.stop="sidebarOpen = !sidebarOpen" class="text-gray-500 focus:outline-none lg:hidden">
                            <i class="fas fa-bars fa-lg"></i>
                        </button>
                        <h1 class="text-xl font-semibold text-gray-700 ml-2 hidden md:block"><?= e($pageTitle ?? 'Dashboard') ?></h1>
                    </div>

                    <!-- Section Centrale: Barre de recherche -->
                    <div class="relative w-full max-w-md hidden md:block">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3"><i class="fas fa-search text-gray-400"></i></span>
                        <input type="search" placeholder="Rechercher un candidat, une formation..." class="w-full pl-10 pr-4 py-2 border rounded-full bg-gray-100 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Section Droite: Icônes et Menu Utilisateur -->
                    <div class="flex items-center space-x-4">
                        <!-- Bouton Ajout Rapide -->
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="p-2 bg-gray-100 rounded-full hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500" aria-label="Ajout rapide">
                                <i class="fas fa-plus text-gray-600"></i>
                            </button>
                            <div x-show="open" @click.away="open = false" x-cloak x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-20">
                                <a href="candidats.php?action=add" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-500 hover:text-white">Nouveau Candidat</a>
                                <a href="sessions.php?action=add" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-500 hover:text-white">Nouvelle Session</a>
                            </div>
                        </div>

                        <!-- Centre de notifications -->
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="p-2 bg-gray-100 rounded-full hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500" aria-label="Notifications">
                                <i class="fas fa-bell text-gray-600"></i>
                                <?php if ($notification_count > 0): ?>
                                    <span class="absolute top-0 right-0 flex items-center justify-center h-5 w-5 text-xs font-bold text-white bg-red-500 rounded-full"><?= $notification_count ?></span>
                                <?php endif; ?>
                            </button>
                            <div x-show="open" @click.away="open = false" x-cloak x-transition class="absolute right-0 mt-2 w-80 bg-white rounded-md shadow-lg z-20">
                                <div class="p-3 font-bold border-b">Notifications</div>
                                <div class="py-1 max-h-80 overflow-y-auto">
                                    <?php if (empty($notifications)): ?>
                                        <p class="px-4 py-3 text-sm text-gray-500">Aucune nouvelle notification.</p>
                                    <?php else: ?>
                                        <?php foreach($notifications as $notif): ?>
                                            <a href="#" class="block px-4 py-3 text-sm text-gray-700 hover:bg-gray-100">
                                                <p class="font-semibold"><?= e($notif['prenom'] . ' ' . $notif['nom']) ?></p>
                                                <p class="text-xs text-gray-600">A postulé pour: <?= e($notif['intitule']) ?></p>
                                                <p class="text-xs text-blue-500 mt-1"><?= time_ago($notif['date_depot']) ?></p>
                                            </a>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Menu Utilisateur -->
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="flex items-center space-x-2 focus:outline-none">
                                <?php if ($currentUser && !empty($currentUser['photo'])): ?>
                                    <img src="../<?= e($currentUser['photo']) ?>" alt="Avatar" class="h-9 w-9 rounded-full object-cover">
                                <?php else: ?>
                                    <div class="h-9 w-9 rounded-full bg-blue-500 text-white flex items-center justify-center font-bold">
                                        <?= e($user_initials) ?>
                                    </div>
                                <?php endif; ?>
                            </button>
                            <div x-show="open" @click.away="open = false" x-cloak x-transition class="absolute right-0 mt-2 w-56 bg-white rounded-md shadow-lg py-1 z-20">
                                <div class="px-4 py-3 border-b">
                                    <p class="text-sm font-semibold"><?= e($currentUser['prenom'] ?? '') . ' ' . e($currentUser['nom'] ?? '') ?></p>
                                    <p class="text-xs text-gray-500"><?= e($currentUser['role'] ?? 'Utilisateur') ?></p>
                                </div>
                                <a href="profile" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-500 hover:text-white"><i class="fas fa-user-circle fa-fw mr-2"></i>Mon Profil</a>
                                <a href="../auth/logout" class="block px-4 py-2 text-sm text-gray-700 hover:bg-blue-500 hover:text-white"><i class="fas fa-sign-out-alt fa-fw mr-2"></i>Déconnexion</a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100">
                <div class="container mx-auto px-6 py-8">
                <?php if (isset($_SESSION['success_message'])): ?>
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert"><p><?= $_SESSION['success_message'] ?></p></div>
                    <?php unset($_SESSION['success_message']); ?>
                <?php endif; ?>
                <?php if (isset($_SESSION['error_message'])): ?>
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert"><p><?= $_SESSION['error_message'] ?></p></div>
                    <?php unset($_SESSION['error_message']); ?>
                <?php endif; ?>