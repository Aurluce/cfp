<?php
session_start();
// Assurez-vous que le chemin est correct. Si dashboard.php est à la racine, c'est 'config/db.php'
require_once '../config/db.php'; 

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login'); // Assurez-vous que le chemin est correct
    exit();
}

$pageTitle = "Tableau de Bord";

// =================================================================
// 1. RÉCUPÉRATION DES DONNÉES POUR LES GRAPHIQUES
// =================================================================

// --- Graphique 1 : Candidatures des 6 derniers mois ---
$inscriptionsData = [];
$stmtInscriptions = $pdo->query("
    SELECT 
        DATE_FORMAT(date_depot, '%Y-%m') as mois, 
        COUNT(*) as total
    FROM candidature
    WHERE date_depot >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY mois
    ORDER BY mois ASC
");

$inscriptionLabels = [];
$inscriptionValues = [];
// Initialiser les 6 derniers mois à 0
for ($i = 5; $i >= 0; $i--) {
    $date = new DateTime("first day of -$i month");
    $monthKey = $date->format('Y-m');
    $monthLabel = ucfirst($date->format('M Y')); // Format: "Jul 2025"
    $inscriptionLabels[] = $monthLabel;
    $inscriptionValues[$monthKey] = 0;
}
// Remplir avec les données de la base
while ($row = $stmtInscriptions->fetch()) {
    if (isset($inscriptionValues[$row['mois']])) {
        $inscriptionValues[$row['mois']] = $row['total'];
    }
}
$inscriptionDataJSON = json_encode(array_values($inscriptionValues));
$inscriptionLabelsJSON = json_encode($inscriptionLabels);


// --- Graphique 2 : Répartition des candidatures par formation ---
$stmtFormations = $pdo->query("
    SELECT 
        f.intitule, 
        COUNT(c.id) as total
    FROM candidature c
    JOIN session_formation sf ON c.session_id = sf.id
    JOIN formation f ON sf.formation_id = f.id
    GROUP BY f.intitule
    HAVING total > 0
    ORDER BY total DESC
    LIMIT 7
");
$formationLabels = [];
$formationValues = [];
while ($row = $stmtFormations->fetch()) {
    $formationLabels[] = $row['intitule'];
    $formationValues[] = $row['total'];
}
$formationLabelsJSON = json_encode($formationLabels);
$formationDataJSON = json_encode($formationValues);


// --- Statistiques pour les cartes (déjà présent) ---
$stats = [
    'candidats' => $pdo->query("SELECT COUNT(*) FROM candidat")->fetchColumn(),
    'sessions' => $pdo->query("SELECT COUNT(*) FROM session_formation WHERE statut IN ('Ouverte', 'En cours')")->fetchColumn(),
    'formations' => $pdo->query("SELECT COUNT(*) FROM formation WHERE est_active = 1")->fetchColumn(),
    'candidatures' => $pdo->query("SELECT COUNT(*) FROM candidature WHERE statut = 'Reçue'")->fetchColumn(),
];

// Inclusion du header
require_once 'partials/header.php';
?>

<!-- Cartes de statistiques -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    <div class="bg-white p-6 rounded-lg shadow-md flex items-center justify-between">
        <div><p class="text-sm font-medium text-gray-500">Candidats Inscrits</p><p class="text-3xl font-bold"><?= $stats['candidats'] ?></p></div>
        <div class="bg-blue-100 text-blue-600 p-3 rounded-full"><i class="fas fa-user-graduate fa-2x"></i></div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md flex items-center justify-between">
        <div><p class="text-sm font-medium text-gray-500">Sessions Actives</p><p class="text-3xl font-bold"><?= $stats['sessions'] ?></p></div>
        <div class="bg-green-100 text-green-600 p-3 rounded-full"><i class="fas fa-calendar-check fa-2x"></i></div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md flex items-center justify-between">
        <div><p class="text-sm font-medium text-gray-500">Formations</p><p class="text-3xl font-bold"><?= $stats['formations'] ?></p></div>
        <div class="bg-yellow-100 text-yellow-600 p-3 rounded-full"><i class="fas fa-book fa-2x"></i></div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md flex items-center justify-between">
        <div><p class="text-sm font-medium text-gray-500">Candidatures en attente</p><p class="text-3xl font-bold"><?= $stats['candidatures'] ?></p></div>
        <div class="bg-red-100 text-red-600 p-3 rounded-full"><i class="fas fa-file-alt fa-2x"></i></div>
    </div>
</div>

<!-- Zone des Graphiques -->
<div class="grid grid-cols-1 lg:grid-cols-5 gap-6 mt-8">
    
    <!-- Graphique en barres (plus large) -->
    <div class="lg:col-span-3 bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Candidatures par mois (6 derniers mois)</h3>
        <div>
            <canvas id="inscriptionsChart"></canvas>
        </div>
    </div>

    <!-- Graphique en doughnut (plus petit) -->
    <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-700 mb-4">Top Formations demandées</h3>
        <div class="h-64 md:h-80">
            <canvas id="formationsChart"></canvas>
        </div>
    </div>

</div>

<!-- ================================================================= -->
<!-- 2. SCRIPT JAVASCRIPT POUR INITIALISER LES GRAPHIQUES             -->
<!-- ================================================================= -->
  <!-- SCRIPT POUR CHART.JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
<script>
document.addEventListener('DOMContentLoaded', () => {

    // --- Configuration du Graphique 1 : Inscriptions par mois ---
    const ctxInscriptions = document.getElementById('inscriptionsChart').getContext('2d');
    const inscriptionsChart = new Chart(ctxInscriptions, {
        type: 'bar',
        data: {
            labels: <?= $inscriptionLabelsJSON ?>,
            datasets: [{
                label: 'Nombre de candidatures',
                data: <?= $inscriptionDataJSON ?>,
                backgroundColor: 'rgba(59, 130, 246, 0.5)',
                borderColor: 'rgba(59, 130, 246, 1)',
                borderWidth: 1,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        // Pour s'assurer que l'axe Y n'affiche que des entiers
                        stepSize: 1
                    }
                }
            },
            plugins: {
                legend: {
                    display: false // Le titre du graphique est suffisant
                }
            }
        }
    });


    // --- Configuration du Graphique 2 : Répartition par formation ---
    const ctxFormations = document.getElementById('formationsChart').getContext('2d');
    const formationsChart = new Chart(ctxFormations, {
        type: 'doughnut',
        data: {
            labels: <?= $formationLabelsJSON ?>,
            datasets: [{
                label: 'Candidats',
                data: <?= $formationDataJSON ?>,
                backgroundColor: [
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(16, 185, 129, 0.8)',
                    'rgba(239, 68, 68, 0.8)',
                    'rgba(245, 158, 11, 0.8)',
                    'rgba(139, 92, 246, 0.8)',
                    'rgba(236, 72, 153, 0.8)',
                    'rgba(6, 182, 212, 0.8)'
                ],
                borderColor: '#ffffff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false, // Important pour contrôler la hauteur
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        boxWidth: 12,
                        font: {
                            size: 12
                        }
                    }
                }
            }
        }
    });

});
</script>

<?php
require_once 'partials/footer.php';
?>