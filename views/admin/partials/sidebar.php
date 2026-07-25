<?php
// partials/sidebar

// Définit la page actuelle au chargement initial de la page.
// Cette variable sera utilisée pour le rendu côté serveur la première fois.
$currentPage = basename($_SERVER['PHP_SELF']);

// Fonction pour déterminer les classes CSS du lien au rendu initial.
function get_link_classes($pageName, $currentPage) {
    if ($currentPage == $pageName) {
        return 'active-link';
    }
    return 'link-gradient-hover';
}
?>

<!-- Overlay pour mobile : s'affiche quand la sidebar est ouverte sur petit écran -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-60 z-30 opacity-0 pointer-events-none transition-opacity duration-300 ease-in-out lg:hidden"></div>

<button id="sidebar-toggle" class="fixed top-4 left-2 z-50 bg-gray-800 text-white p-2 rounded-lg shadow-lg lg:hidden">
    <i class="fas fa-bars text-xl"></i>
</button>

<!-- Barre latérale -->
<aside 
    id="sidebar"
    class="fixed inset-y-0 left-0 w-64 bg-gray-900 text-white flex flex-col z-40
           transform -translate-x-full transition-all duration-300 ease-in-out 
           lg:translate-x-0 lg:static lg:inset-0 shadow-xl">
    
    <!-- Logo et bouton de fermeture mobile -->
    <div class="flex-shrink-0 flex items-center justify-between h-20 px-4 border-b border-gray-700/50 bg-gray-800/50">
        <a href="index" data-page="index" class="flex items-center text-white text-xl font-bold transition-all duration-200 hover:scale-105 hover:text-blue-400">
            <i class="fas fa-graduation-cap mr-3 text-blue-400 text-3xl transition-transform hover:rotate-12"></i>
            <span>CFP Admin</span>
        </a>
        <!-- Bouton pour fermer sur mobile -->
        <button id="sidebar-close" class="lg:hidden text-gray-400 hover:text-white transition-colors transform hover:rotate-90 duration-300">
            <i class="fas fa-times text-2xl"></i>
        </button>
    </div>
    
    <!-- Navigation principale -->
    <nav class="flex-grow p-4 overflow-y-auto sidebar-scroll bg-gradient-to-b from-gray-900/80 to-gray-900/20">
        <?php
        // Fonction réutilisable pour afficher un lien de navigation
        function render_sidebar_link($href, $icon, $text, $currentPage, $badge_count = 0, $badge_color = 'bg-red-500') {
            $classes = "group flex items-center justify-between w-full px-4 py-3 rounded-lg text-sm font-medium transition-all duration-300 ease-in-out mb-1 " . get_link_classes($href, $currentPage);
            // L'attribut data-page est crucial pour le JavaScript AJAX
            echo "<a href='{$href}' class='{$classes}' data-page='{$href}'>";
            echo "<span class='flex items-center'>";
            echo "<i class='{$icon} fa-fw mr-3 text-lg w-6 text-center transition-transform group-hover:scale-110'></i>";
            echo "<span class='transition-all duration-300 group-hover:translate-x-1'>{$text}</span>";
            echo "</span>";
            if ($badge_count > 0) {
                $badge_text_color = ($badge_color == 'bg-yellow-500') ? 'text-black' : 'text-white';
                echo "<span class='{$badge_color} {$badge_text_color} text-xs font-bold px-2 py-0.5 rounded-full transition-transform group-hover:scale-110'>{$badge_count}</span>";
            }
            echo "</a>";
        }
        
        render_sidebar_link('index', 'fas fa-tachometer-alt', 'Tableau de Bord', $currentPage);
        ?>

        <!-- Groupes de navigation -->
        <?php
        // Données des groupes de navigation
        $nav_groups = [
            'Suivi Pédagogique' => [
                ['href' => 'sessions', 'icon' => 'fas fa-calendar-alt', 'text' => 'Sessions'],
                ['href' => 'evaluations', 'icon' => 'fas fa-clipboard-check', 'text' => 'Évaluations'],
                ['href' => 'resultats', 'icon' => 'fas fa-poll', 'text' => 'Résultats'],
                ['href' => 'absences', 'icon' => 'fas fa-user-clock', 'text' => 'Absences'],
            ],
            'Candidats & Inscriptions' => [
                ['href' => 'candidats', 'icon' => 'fas fa-user-graduate', 'text' => 'Candidats'],
                ['href' => 'candidatures', 'icon' => 'fas fa-file-signature', 'text' => 'Candidatures', 'badge_key' => 'candidatures_en_attente', 'badge_color' => 'bg-red-500'],
            ],
            'Finance' => [
                ['href' => 'factures', 'icon' => 'fas fa-file-invoice-dollar', 'text' => 'Factures'],
                ['href' => 'paiements', 'icon' => 'fas fa-money-bill-wave', 'text' => 'Paiements', 'badge_key' => 'paiements_en_attente', 'badge_color' => 'bg-yellow-500'],
                ['href' => 'parrainage', 'icon' => 'fas fa-users', 'text' => 'Parrainages'],
            ],
            'Catalogue Formation' => [
                ['href' => 'domaines', 'icon' => 'fas fa-sitemap', 'text' => 'Domaines'],
                ['href' => 'formations', 'icon' => 'fas fa-book', 'text' => 'Formations'],
                ['href' => 'session_formation', 'icon' => 'fas fa-layer-group', 'text' => 'Sessions de Formation'],
                ['href' => 'modules', 'icon' => 'fas fa-cubes', 'text' => 'Modules'],
                ['href' => 'session_module', 'icon' => 'fas fa-project-diagram', 'text' => 'Modules de Session'],
            ],
            'Administration' => [
                ['href' => 'formateurs', 'icon' => 'fas fa-chalkboard-teacher', 'text' => 'Formateurs'],
                ['href' => 'salles', 'icon' => 'fas fa-door-open', 'text' => 'Salles'],
                ['href' => 'utilisateurs', 'icon' => 'fas fa-user-shield', 'text' => 'Utilisateurs'],
                ['href' => 'logs', 'icon' => 'fas fa-history', 'text' => 'Logs d\'activité'],
            ],
        ];

        // Boucle pour afficher les groupes de navigation
        foreach ($nav_groups as $title => $links) {
            echo "<div class='mt-6 pt-4 border-t border-gray-700/50 first-of-type:mt-0 first-of-type:pt-0 first-of-type:border-none'>";
            echo "<h3 class='px-4 mb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider transition-all duration-300 hover:text-blue-400'>{$title}</h3>";
            foreach ($links as $link) {
                $badge_count = 0;
                // Simule la présence de badges (à remplacer par votre logique de base de données)
                if (isset($link['badge_key']) && isset($sidebar_badges[$link['badge_key']])) {
                    $badge_count = $sidebar_badges[$link['badge_key']];
                }
                render_sidebar_link($link['href'], $link['icon'], $link['text'], $currentPage, $badge_count, $link['badge_color'] ?? 'bg-red-500');
            }
            echo "</div>";
        }
        ?>
    </nav>
    
    <!-- Section Utilisateur en bas -->
    <div class="flex-shrink-0 p-4 border-t border-gray-700/50 bg-gray-800/30">
        <a href="profile" class="flex items-center w-full p-2 rounded-lg transition-all duration-300 hover:bg-gray-800/50 group" data-page="profile">
            <?php if (isset($currentUser) && !empty($currentUser['photo'])): ?>
                <div class="relative">
                    <img src="../<?= htmlspecialchars($currentUser['photo'], ENT_QUOTES, 'UTF-8') ?>" alt="Avatar" class="h-10 w-10 rounded-full object-cover border-2 border-transparent group-hover:border-blue-400 transition-all duration-300">
                    <span class="absolute bottom-0 right-0 block h-3 w-3 rounded-full bg-green-500 ring-2 ring-gray-800"></span>
                </div>
            <?php else: ?>
                <div class="h-10 w-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-lg transition-all duration-300 group-hover:bg-blue-500 group-hover:scale-110">
                    <?= htmlspecialchars($user_initials ?? '?', ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>
            <div class="ml-3 overflow-hidden transition-all duration-300 group-hover:translate-x-1">
                <p class="text-sm font-semibold text-white truncate"><?= htmlspecialchars($currentUser['prenom'] ?? 'Utilisateur', ENT_QUOTES, 'UTF-8') . ' ' . htmlspecialchars($currentUser['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                <p class="text-xs text-gray-400 truncate transition-all duration-300 group-hover:text-blue-400"><?= htmlspecialchars($currentUser['role'] ?? 'Non défini', ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        </a>
    </div>
</aside>

<!-- Styles CSS pour les liens de navigation -->
<style>
    .link-gradient-hover {
        color: #d1d5db; /* gray-300 */
        background-color: transparent;
        position: relative;
        overflow: hidden;
        z-index: 1;
        transition: all 0.3s ease;
    }
    .link-gradient-hover:hover {
        color: #ffffff;
        transform: translateX(2px);
    }
    .link-gradient-hover::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(90deg, rgba(31, 41, 55, 0.8), rgba(55, 65, 81, 0.9), rgba(31, 41, 55, 0.8));
        background-size: 200% 100%;
        opacity: 0;
        z-index: -1;
        transition: opacity 0.3s ease, background-position 0.5s ease;
        border-radius: 0.5rem; /* 8px */
    }
    .link-gradient-hover:hover::before {
        opacity: 1;
        background-position: -100% 0;
    }

    .active-link {
        color: white;
        box-shadow: 0 4px 20px rgba(59, 130, 246, 0.3);
        background-image: linear-gradient(45deg, #3b82f6, #60a5fa, #3b82f6);
        background-size: 200% 200%;
        animation: gradientPulse 4s ease infinite;
        transform: translateX(2px);
    }
    
    @keyframes gradientPulse {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .sidebar-scroll::-webkit-scrollbar { width: 6px; height: 6px; }
    .sidebar-scroll::-webkit-scrollbar-track { background-color: transparent; border-radius: 3px; }
    .sidebar-scroll::-webkit-scrollbar-thumb { background-color: rgba(107, 114, 128, 0.5); border-radius: 3px; transition: background-color 0.3s; }
    .sidebar-scroll::-webkit-scrollbar-thumb:hover { background-color: rgba(156, 163, 175, 0.8); }
</style>

<!-- JavaScript pour la gestion de la sidebar et la navigation AJAX -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function () {
    // Ouvre/ferme la sidebar sur mobile
    $('#sidebar-toggle').on('click', function () {
        $('#sidebar').removeClass('-translate-x-full');
        $('#sidebar-overlay').removeClass('opacity-0 pointer-events-none');
    });

    $('#sidebar-close, #sidebar-overlay').on('click', function () {
        $('#sidebar').addClass('-translate-x-full');
        $('#sidebar-overlay').addClass('opacity-0 pointer-events-none');
    });


$(document).ready(function(){
    $("#sidebar-toggle").click(function(){
        $("#sidebar-toggle").hide();
    });
});
$(document).ready(function(){
    $("#sidebar-close").click(function(){
        $("#sidebar-toggle").show();
    });
    $("#sidebar-overlay").click(function(){
        $("#sidebar-toggle").show();
    });
});
});
// Fonction pour charger une page en AJAX
//     function loadPageAjax(url) {
//         $('#main-content').html('<div class="text-center py-10 text-gray-500 animate-pulse">Chargement...</div>');
//         $.ajax({
//             url: url,
//             type: 'GET',
//             success: function (data) {
//                 const content = $(data).find('#main-content').length ? $(data).find('#main-content').html() : data;
//                 $('#main-content').html(content);
//                 history.pushState(null, '', url);
//             },
//             error: function () {
//                 $('#main-content').html('<div class="text-red-600 p-4">Erreur lors du chargement de la page.</div>');
//             }
//         });
//     }

//     // Intercepte tous les clics sur les liens de la sidebar
//     $('aside a').on('click', function (e) {
//         const href = $(this).attr('href');
//         const isExternal = href.startsWith('http') || href.startsWith('mailto') || href.startsWith('tel');
//         const targetBlank = $(this).attr('target') === '_blank';

//         if (!isExternal && !targetBlank) {
//             e.preventDefault();
//             loadPageAjax(href);
//         }
//     });

//     // Support pour le bouton retour navigateur
//     window.onpopstate = function () {
//         loadPageAjax(location.href);
//     };

//     // Charger la page actuelle à l'ouverture
//     loadPageAjax(location.href);
// });
</script>