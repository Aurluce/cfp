<?php
// =================================================================
// 1. LOGIQUE SERVEUR
// =================================================================
session_start();
require_once '../config/db.php';

// function e($string) { return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8'); }
function require_login() { if (!isset($_SESSION['user_id'])) { header('Location: index'); exit(); } }

require_login();
//masquer les erreurs de deprecation
error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
// =================================================================
// 2. TRAITEMENT DES DONNÉES

// Configuration de base
$pageTitle = "Gestion des Absences";
$session_id = $_GET['session_id'] ?? null;
$month = $_GET['month'] ?? date('m');
$year = $_GET['year'] ?? date('Y');
$day = $_GET['day'] ?? null;
$feedback = $_SESSION['feedback'] ?? null;
unset($_SESSION['feedback']);

// Traitement du formulaire d'absences
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_absences'])) {
        $date_absences = $_POST['date_absences'];
        $absent_ids = $_POST['absents'] ?? [];
        $justificatifs = $_POST['justificatifs'] ?? [];
        $all_candidate_ids = $_POST['candidate_ids'] ?? [];
        $session_id = $_POST['session_id'] ?? null;
        if (!$session_id || !$date_absences) {
            $_SESSION['feedback'] = ['type' => 'error', 'message' => 'Session ou date manquante.'];
            header("Location: absences");
            exit();
        }

        $pdo->beginTransaction();
        try {
         // Récupérer le module pour cette date
        $stmt_module = $pdo->prepare("
            SELECT id FROM session_module 
            WHERE session_id = ? 
            AND ? BETWEEN date_debut AND date_fin
            LIMIT 1
        ");
        $stmt_module->execute([$session_id, $date_absences]);
        $module = $stmt_module->fetch();
       // Récupérer l'ID du module ou null si non trouvé
$session_module_id = $module ? $module['id'] : null;

// Préparer la requête SQL avec gestion de la valeur NULL
$upsert_sql = "INSERT INTO absence (candidat_id, session_id, session_module_id, date_absence, justifiee, justificatif)
               VALUES (:candidat_id, :session_id, :session_module_id, :date_absence, :justifiee, :justificatif)
               ON DUPLICATE KEY UPDATE 
                   justifiee = VALUES(justifiee), 
                   justificatif = VALUES(justificatif)";
$stmt_upsert = $pdo->prepare($upsert_sql);

foreach ($all_candidate_ids as $candidat_id) {
    if (in_array($candidat_id, $absent_ids)) {
        try {
            $stmt_upsert->execute([
                ':candidat_id' => $candidat_id,
                ':session_id' => $session_id,
                ':session_module_id' => $session_module_id,
                ':date_absence' => $date_absences,
                ':justifiee' => !empty($justificatifs[$candidat_id]),
                ':justificatif' => $justificatifs[$candidat_id] ?? ''
            ]);
        } catch (PDOException $e) {
            // Gérer spécifiquement l'erreur de clé étrangère
            if ($e->getCode() == '23000') {
                // Option 1: Logger l'erreur et continuer
                error_log("Erreur clé étrangère pour candidat $candidat_id: " . $e->getMessage());
                continue;
                
                // Option 2: Créer un module par défaut si nécessaire
                // $default_module_id = create_default_module($pdo, $session_id);
                // puis réessayer avec $default_module_id
            } else {
                throw $e; // Propager les autres erreurs
            }
        }
    
                } else {
                    // Suppression si l'absence n'est plus cochée
                    $stmt_delete->execute([
                        ':candidat_id' => $candidat_id,
                        ':session_id' => $session_id,
                        ':date_absence' => $date_absences
                    ]);
                }
            }

            $pdo->commit();
            $_SESSION['feedback'] = ['type' => 'success', 'message' => 'Feuille d\'appel enregistrée pour le ' . date('d/m/Y', strtotime($date_absences))];
        } catch (PDOException $e) {
            $pdo->rollBack();
            $_SESSION['feedback'] = ['type' => 'error', 'message' => 'Erreur : ' . $e->getMessage()];
        }
        
        header("Location: absences?session_id=$session_id&month=$month&year=$year");
        exit();
    }
}

// Récupération des données
$sessions_list = $pdo->query("
    SELECT s.id, s.code_session, f.intitule 
    FROM session_formation s 
    JOIN formation f ON s.formation_id = f.id 
    WHERE s.statut = 'En cours' 
    ORDER BY s.code_session
")->fetchAll();

$selected_session = null;
$absences_by_day = [];
$students_list = [];
$day_absences = [];

if ($session_id) {
    // Récupération des infos de la session
    $stmt = $pdo->prepare("
        SELECT s.id, s.code_session, f.intitule 
        FROM session_formation s 
        JOIN formation f ON s.formation_id = f.id 
        WHERE s.id = ?
    ");
    $stmt->execute([$session_id]);
    $selected_session = $stmt->fetch();

    if ($selected_session) {
        // Jours avec absences pour le mois
        $stmt_absences = $pdo->prepare("
            SELECT DISTINCT DAY(date_absence) as day 
            FROM absence 
            WHERE session_id = ? 
            AND MONTH(date_absence) = ? 
            AND YEAR(date_absence) = ?
        ");
        $stmt_absences->execute([$session_id, $month, $year]);
        $absences_by_day = array_column($stmt_absences->fetchAll(), 'day');

     // Liste des étudiants de la session
$stmt = $pdo->prepare("
    SELECT c.id, c.nom, c.prenom 
    FROM candidat c
    JOIN candidature ca ON c.id = ca.candidat_id
    WHERE ca.session_id = ? 
    AND ca.statut = 'Acceptée'
    ORDER BY c.nom, c.prenom
");
$stmt->execute([$session_id]);
$students_list = $stmt->fetchAll();

        // Absences pour un jour spécifique
        if ($day) {
            $date = "$year-$month-$day";
          // Nouveau code corrigé
$stmt_day = $pdo->prepare("
    SELECT candidat_id, CONCAT(justifiee, '|', COALESCE(justificatif, '')) as status 
    FROM absence 
    WHERE session_id = ? 
    AND date_absence = ?
");
$stmt_day->execute([$session_id, $date]);
$day_absences = $stmt_day->fetchAll(PDO::FETCH_KEY_PAIR);
        }
    }
}

require_once 'partials/header.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> - CFP Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>
    <style>
        .calendar-day {
            @apply relative flex items-center justify-center h-12 border border-gray-200 bg-white transition-all duration-200;
        }
        .calendar-day:hover:not(.disabled) {
            @apply bg-purple-50 border-purple-300 cursor-pointer transform scale-105 shadow-md z-10;
        }
        .calendar-day.today {
            @apply border-2 border-purple-500 font-bold;
        }
        .calendar-day.has-absence {
            @apply bg-red-50 border-red-200;
        }
        .calendar-day.selected {
            @apply bg-purple-100 border-purple-400 font-bold;
        }
        .absence-marker {
            @apply absolute bottom-1 left-1/2 transform -translate-x-1/2 h-2 w-2 bg-red-500 rounded-full;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="container mx-auto px-4 py-8">
        <!-- En-tête -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Gestion des Absences</h1>
            <p class="text-gray-600 mt-2">Suivi et enregistrement des absences par session</p>
        </div>

        <!-- Sélecteur de session -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <label for="session-select" class="block text-lg font-medium text-gray-700 mb-3">Session :</label>
            <select id="session-select" onchange="if(this.value) window.location='absences?session_id='+this.value" 
                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                <option value="">-- Sélectionnez une session --</option>
                <?php foreach ($sessions_list as $session): ?>
                    <option value="<?= e($session['id']) ?>" <?= $session_id == $session['id'] ? 'selected' : '' ?>>
                        <?= e($session['code_session'] . ' - ' . $session['intitule']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <?php if ($feedback): ?>
            <div class="mb-6 p-4 rounded-lg text-white font-medium <?= $feedback['type'] === 'success' ? 'bg-green-500' : 'bg-red-500' ?>">
                <?= e($feedback['message']) ?>
            </div>
        <?php endif; ?>

        <?php if ($selected_session): ?>
            <!-- Calendrier des absences -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
                <!-- Navigation du mois -->
                <div class="p-4 bg-gray-50 border-b flex justify-between items-center">
                    <?php
                        $current_month = new DateTime("$year-$month-01");
                        $prev_month = (clone $current_month)->modify('-1 month');
                        $next_month = (clone $current_month)->modify('+1 month');
                    ?>
                    <a href="?session_id=<?= $session_id ?>&month=<?= $prev_month->format('m') ?>&year=<?= $prev_month->format('Y') ?>" 
                       class="p-2 rounded-full hover:bg-gray-200">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                    <h2 class="text-xl font-semibold text-gray-800">
                        <?= ucfirst(strftime('%B %Y', $current_month->getTimestamp())) ?>
                    </h2>
                    <a href="?session_id=<?= $session_id ?>&month=<?= $next_month->format('m') ?>&year=<?= $next_month->format('Y') ?>" 
                       class="p-2 rounded-full hover:bg-gray-200">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>

                <!-- Grille du calendrier -->
                <div class="grid grid-cols-7 gap-px bg-gray-200">
                    <!-- En-têtes des jours -->
                    <?php foreach (['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'] as $day_name): ?>
                        <div class="bg-gray-100 p-2 text-center text-sm font-medium text-gray-500">
                            <?= $day_name ?>
                        </div>
                    <?php endforeach; ?>

                    <!-- Jours du mois -->
                    <?php
                        $first_day = new DateTime("$year-$month-01");
                        $days_in_month = $first_day->format('t');
                        $start_day = (int)$first_day->format('N') - 1; // 0=Lu, 6=Di
                        $today = new DateTime();
                        
                        // Jours vides en début de mois
                        for ($i = 0; $i < $start_day; $i++): ?>
                            <div class="calendar-day disabled bg-gray-50"></div>
                        <?php endfor;

                        // Jours du mois
                        for ($day_num = 1; $day_num <= $days_in_month; $day_num++):
                            $is_today = ($today->format('Y-m-d') === "$year-$month-" . sprintf('%02d', $day_num));
                            $has_absence = in_array($day_num, $absences_by_day);
                            $is_selected = ($day == $day_num);
                    ?>
                        <a href="?session_id=<?= $session_id ?>&month=<?= $month ?>&year=<?= $year ?>&day=<?= $day_num ?>"
                           class="calendar-day <?= $is_today ? 'today' : '' ?> <?= $has_absence ? 'has-absence' : '' ?> <?= $is_selected ? 'selected' : '' ?>">
                            <?= $day_num ?>
                            <?php if ($has_absence): ?>
                                <div class="absence-marker"></div>
                            <?php endif; ?>
                        </a>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- Formulaire de gestion des absences pour le jour sélectionné -->
            <?php if ($day && !empty($students_list)): ?>
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">
                        Feuille d'appel du <?= date('d/m/Y', strtotime("$year-$month-$day")) ?>
                    </h3>
                    
                    <form method="POST" action="absences">
                        <input type="hidden" name="session_id" value="<?= $session_id ?>">
                        <input type="hidden" name="date_absences" value="<?= "$year-$month-$day" ?>">
                         
                        <div class="space-y-3 mb-6">
                            <?php foreach ($students_list as $student): 
                                $is_absent = isset($day_absences[$student['id']]);
                                $justificatif = $is_absent ? ($day_absences[$student['id']]['justificatif'] ?? '') : '';
                            ?>
                                <div class="p-3 rounded-lg flex items-center justify-between <?= $is_absent ? 'bg-red-50' : 'bg-green-50' ?>">
                                    <input type="hidden" name="candidate_ids[]" value="<?= e($student['id']) ?>">
                                    
                                    <div class="flex items-center">
                                        <input type="checkbox" name="absents[<?= e($student['id']) ?>]" 
                                               value="<?= e($student['id']) ?>" 
                                               <?= $is_absent ? 'checked' : '' ?>
                                               class="h-5 w-5 rounded border-gray-300 text-red-600 focus:ring-red-500 mr-3">
                                        <label class="font-medium text-gray-800">
                                            <?= e($student['prenom'] . ' ' . $student['nom']) ?>
                                        </label>
                                    </div>
                                    
                                    <div class="w-1/2">
                                        <input type="text" name="justificatifs[<?= e($student['id']) ?>]" 
                                               value="<?= e($justificatif) ?>" 
                                               placeholder="Justificatif" 
                                               class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="flex justify-end">
                            <button type="submit" name="save_absences" 
                                    class="px-4 py-2 bg-purple-600 text-white font-medium rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <i class="fas fa-save mr-2"></i> Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            <?php elseif ($day): ?>
                <div class="bg-white rounded-lg shadow-md p-6 text-center text-gray-500">
                    Aucun étudiant inscrit dans cette session.
                </div>
            <?php else: ?>
                <div class="bg-white rounded-lg shadow-md p-6 text-center text-gray-500">
                    Sélectionnez un jour pour gérer les absences.
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="bg-white rounded-lg shadow-md p-8 text-center">
                <i class="fas fa-calendar-alt text-4xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-medium text-gray-700 mb-2">Aucune session sélectionnée</h3>
                <p class="text-gray-500">Veuillez choisir une session pour commencer à gérer les absences.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>