<?php
session_start();
require_once '../config/db.php';

// Vérification de l'authentification
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Formateur') {
    header('Location: ../auth/login.php');
    exit();
}

// Récupérer l'ID du formateur depuis la table formateur
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT email FROM utilisateur WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    $error = "Utilisateur non trouvé.";
    $planning = [];
} else {
    // Récupérer l'ID du formateur par email
    $stmt = $pdo->prepare("SELECT id FROM formateur WHERE email = ?");
    $stmt->execute([$user['email']]);
    $formateur = $stmt->fetch();

    if (!$formateur) {
        $error = "Aucun profil formateur trouvé pour cet utilisateur.";
        $planning = [];
    } else {
        $formateur_id = $formateur['id'];

        // Récupération des sessions avec planning
        try {
            $stmt = $pdo->prepare("
                SELECT sf.*, f.intitule as formation_nom,
                       sm.intitule as module_nom, sm.duree_heures as module_duree,
                       sm.date_debut as module_date_debut, sm.date_fin as module_date_fin,
                       sm.heure_debut, sm.heure_fin
                FROM session_formation sf
                JOIN formation f ON sf.formation_id = f.id
                LEFT JOIN session_module sm ON sf.id = sm.session_id
                WHERE sf.formateur_principal_id = ? AND sf.statut IN ('Planifiée', 'En cours')
                ORDER BY sm.date_debut, sm.heure_debut
            ");
            $stmt->execute([$formateur_id]);
            $planning = $stmt->fetchAll();
        } catch (PDOException $e) {
            $error = "Erreur lors de la récupération du planning: " . $e->getMessage();
            $planning = [];
        }
    }
}

// Génération des événements pour le calendrier
$events = [];
if (!empty($planning)) {
    foreach ($planning as $item) {
        if ($item['module_nom'] && $item['module_date_debut']) {
            $events[] = [
                'title' => $item['module_nom'] . ' - ' . $item['formation_nom'],
                'start' => $item['module_date_debut'] . 'T' . ($item['heure_debut'] ?? '09:00:00'),
                'end' => $item['module_date_fin'] . 'T' . ($item['heure_fin'] ?? '17:00:00'),
                'backgroundColor' => $item['statut'] === 'En cours' ? '#28a745' : '#ffc107',
                'borderColor' => $item['statut'] === 'En cours' ? '#28a745' : '#ffc107',
                'url' => 'session_detail.php?id=' . $item['id']
            ];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planning - Formateur | CFP-MD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
        }
        .nav-link {
            color: #ecf0f1;
            transition: all 0.3s;
        }
        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff;
        }
        .nav-link.active {
            background-color: #3498db;
            color: #fff;
        }
        .fc-event {
            cursor: pointer;
        }
        .planning-card {
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .today-highlight {
            background-color: #e3f2fd;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <img src="../../assets/img/logo_blue.png" alt="CFP-MD" height="60">
                        <h5 class="text-white mt-2">Espace Formateur</h5>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-tachometer-alt me-2"></i>
                                Tableau de bord
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="sessions.php">
                                <i class="fas fa-calendar-alt me-2"></i>
                                Mes Sessions
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="planning.php">
                                <i class="fas fa-clock me-2"></i>
                                Planning
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="evaluations.php">
                                <i class="fas fa-chart-line me-2"></i>
                                Évaluations
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="resultats.php">
                                <i class="fas fa-graduation-cap me-2"></i>
                                Résultats
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="presences.php">
                                <i class="fas fa-user-check me-2"></i>
                                Présences
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="profile.php">
                                <i class="fas fa-user-cog me-2"></i>
                                Mon Profil
                            </a>
                        </li>
                        <li class="nav-item mt-4">
                            <a class="nav-link text-danger" href="../auth/logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>
                                Déconnexion
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Contenu principal -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Planning</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="exportPlanning()">
                                <i class="fas fa-download me-1"></i>Exporter
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="printPlanning()">
                                <i class="fas fa-print me-1"></i>Imprimer
                            </button>
                        </div>
                    </div>
                </div>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Filtres -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="card planning-card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label for="viewFilter" class="form-label">Vue</label>
                                        <select class="form-select" id="viewFilter">
                                            <option value="dayGridMonth">Mois</option>
                                            <option value="timeGridWeek">Semaine</option>
                                            <option value="timeGridDay">Jour</option>
                                            <option value="listWeek">Liste</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="sessionFilter" class="form-label">Session</label>
                                        <select class="form-select" id="sessionFilter">
                                            <option value="">Toutes les sessions</option>
                                            <?php
                                            if (!empty($planning)) {
                                                $sessions = array_unique(array_column($planning, 'formation_nom'));
                                                foreach ($sessions as $session) {
                                                    if ($session) {
                                                        echo "<option value='" . htmlspecialchars($session) . "'>" . htmlspecialchars($session) . "</option>";
                                                    }
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="statusFilter" class="form-label">Statut</label>
                                        <select class="form-select" id="statusFilter">
                                            <option value="">Tous</option>
                                            <option value="planifiee">Planifiée</option>
                                            <option value="en_cours">En cours</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 d-flex align-items-end">
                                        <button class="btn btn-primary w-100" onclick="applyPlanningFilters()">
                                            <i class="fas fa-filter me-1"></i>Filtrer
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Calendrier -->
                <div class="row">
                    <div class="col-12">
                        <div class="card planning-card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-calendar me-2"></i>
                                    Mon Planning
                                </h5>
                            </div>
                            <div class="card-body">
                                <div id="calendar"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Planning de la semaine -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card planning-card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-list me-2"></i>
                                    Planning de la Semaine
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Jour</th>
                                                <th>Heure</th>
                                                <th>Module</th>
                                                <th>Formation</th>
                                                <th>Statut</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $current_week = [];
                                            $today = new DateTime();
                                            $week_start = clone $today;
                                            $week_start->modify('monday this week');
                                            
                                            for ($i = 0; $i < 7; $i++) {
                                                $current_date = clone $week_start;
                                                $current_date->add(new DateInterval("P{$i}D"));
                                                $current_week[] = $current_date->format('Y-m-d');
                                            }
                                            
                                            foreach ($current_week as $date) {
                                                $day_events = array_filter($planning, function($item) use ($date) {
                                                    return $item['module_date_debut'] === $date;
                                                });
                                                
                                                if (empty($day_events)) {
                                                    echo "<tr class='" . ($date === date('Y-m-d') ? 'today-highlight' : '') . "'>";
                                                    echo "<td>" . date('l j/m/Y', strtotime($date)) . "</td>";
                                                    echo "<td colspan='5' class='text-muted text-center'>Aucun module prévu</td>";
                                                    echo "</tr>";
                                                } else {
                                                    foreach ($day_events as $index => $event) {
                                                        $is_today = $date === date('Y-m-d');
                                                        echo "<tr class='" . ($is_today ? 'today-highlight' : '') . "'>";
                                                        if ($index === 0) {
                                                            echo "<td rowspan='" . count($day_events) . "'>" . date('l j/m/Y', strtotime($date)) . "</td>";
                                                        }
                                                        echo "<td>" . $event['heure_debut'] . " - " . $event['heure_fin'] . "</td>";
                                                        echo "<td>" . htmlspecialchars($event['module_nom']) . "</td>";
                                                        echo "<td>" . htmlspecialchars($event['formation_nom']) . "</td>";
                                                        echo "<td><span class='badge bg-" . ($event['statut'] === 'en_cours' ? 'success' : 'warning') . "'>" . ucfirst($event['statut']) . "</span></td>";
                                                        echo "<td>";
                                                        echo "<a href='session_detail.php?id=" . $event['id'] . "' class='btn btn-sm btn-primary me-1'><i class='fas fa-eye'></i></a>";
                                                        echo "<a href='module_detail.php?id=" . $event['id'] . "' class='btn btn-sm btn-info'><i class='fas fa-book'></i></a>";
                                                        echo "</td>";
                                                        echo "</tr>";
                                                    }
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    <script>
        // Configuration du calendrier
        const events = <?php echo json_encode($events); ?>;
        
        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('calendar');
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'fr',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
                },
                events: events,
                eventClick: function(info) {
                    if (info.event.url) {
                        window.open(info.event.url, '_blank');
                        info.jsEvent.preventDefault();
                    }
                },
                eventDidMount: function(info) {
                    // Ajout d'infobulle personnalisée
                    $(info.el).tooltip({
                        title: info.event.title,
                        placement: 'top',
                        trigger: 'hover',
                        container: 'body'
                    });
                }
            });
            
            calendar.render();
            
            // Gestion du changement de vue
            document.getElementById('viewFilter').addEventListener('change', function() {
                calendar.changeView(this.value);
            });
        });

        function applyPlanningFilters() {
            const sessionFilter = document.getElementById('sessionFilter').value;
            const statusFilter = document.getElementById('statusFilter').value;
            
            // Filtrage des événements
            const filteredEvents = events.filter(event => {
                let show = true;
                
                if (sessionFilter && !event.title.includes(sessionFilter)) {
                    show = false;
                }
                
                if (statusFilter) {
                    const isEnCours = event.backgroundColor === '#28a745';
                    if (statusFilter === 'en_cours' && !isEnCours) {
                        show = false;
                    } else if (statusFilter === 'planifiee' && isEnCours) {
                        show = false;
                    }
                }
                
                return show;
            });
            
            // Mise à jour du calendrier
            const calendar = FullCalendar.Calendar.getInstances()[0];
            calendar.removeAllEvents();
            calendar.addEventSource(filteredEvents);
        }

        function exportPlanning() {
            // Implémentation de l'export
            alert('Fonctionnalité d\'export à implémenter');
        }

        function printPlanning() {
            window.print();
        }
    </script>
</body>
</html> 