<?php
// =================================================================
// 1. LOGIQUE SERVEUR
// =================================================================
session_start();

// Inclusion du fichier de connexion à la base de données
// Ce fichier doit fournir la variable $pdo
// require_once '../config/db.php'; 

require_once '../config/db.php'; // Assurez-vous que le chemin est correct
// Fonctions utilitaires
function redirect($url)
{
    header('Location: ' . $url);
    exit();
}
// Sécurité : vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    redirect('index');
}

$pageTitle = "Gestion des Évaluations";
$action = $_GET['action'] ?? 'list'; // 'list', 'add', 'edit'
$id = $_GET['id'] ?? null;
$feedback = $_SESSION['feedback'] ?? null;
unset($_SESSION['feedback']);

// --- TRAITEMENT DES ACTIONS ---

// Suppression
if ($action === 'delete' && $id) {
    try {
        $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM resultat WHERE evaluation_id = ?");
        $stmt_check->execute([$id]);
        if ($stmt_check->fetchColumn() > 0) {
            $_SESSION['feedback'] = ['type' => 'error', 'message' => 'Impossible de supprimer, des résultats sont déjà enregistrés.'];
        } else {
            $pdo->prepare("DELETE FROM evaluation WHERE id = ?")->execute([$id]);
            $_SESSION['feedback'] = ['type' => 'success', 'message' => 'Évaluation supprimée.'];
        }
    } catch (PDOException $e) {
        $_SESSION['feedback'] = ['type' => 'error', 'message' => 'Erreur lors de la suppression.'];
    }
    redirect('evaluations');
}

// Ajout ou Modification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'session_module_id' => $_POST['session_module_id'] ?? null,
        'intitule' => trim($_POST['intitule'] ?? ''),
        'type' => $_POST['type'] ?? null,
        'date_evaluation' => $_POST['date_evaluation'] ?? null,
        'coefficient' => empty($_POST['coefficient']) ? 1.00 : $_POST['coefficient'],
        'max_points' => empty($_POST['max_points']) ? 20 : $_POST['max_points'],
        'description' => $_POST['description'] ?? ''
    ];
    $current_id = $_POST['id'] ?? null;
    try {
        if ($current_id) {
            $sql = "UPDATE evaluation SET session_module_id=:session_module_id, intitule=:intitule, type=:type, date_evaluation=:date_evaluation, coefficient=:coefficient, max_points=:max_points, description=:description WHERE id=:id";
            $data['id'] = $current_id;
            $_SESSION['feedback'] = ['type' => 'success', 'message' => 'Évaluation mise à jour !'];
        } else {
            $sql = "INSERT INTO evaluation (session_module_id, intitule, type, date_evaluation, coefficient, max_points, description) VALUES (:session_module_id, :intitule, :type, :date_evaluation, :coefficient, :max_points, :description)";
            $_SESSION['feedback'] = ['type' => 'success', 'message' => 'Évaluation créée !'];
        }
        $pdo->prepare($sql)->execute($data);
        redirect('evaluations');
    } catch (PDOException $e) {
        $_SESSION['feedback'] = ['type' => 'error', 'message' => 'Erreur : ' . $e->getMessage()];
        redirect('evaluations?action=' . ($current_id ? 'edit&id=' . $current_id : 'add'));
    }
}

// --- Récupération des données pour l'affichage ---
if ($action === 'list') {
    $evaluations = $pdo->query("SELECT e.id, e.intitule, e.type, e.date_evaluation, e.coefficient, m.intitule as module_intitule, sf.code_session FROM evaluation e JOIN session_module sm ON e.session_module_id = sm.id JOIN module m ON sm.module_id = m.id JOIN session_formation sf ON sm.session_id = sf.id ORDER BY e.date_evaluation DESC")->fetchAll();
} else { // Pour 'add' ou 'edit'
    $evaluation = null;
    if ($action === 'edit' && $id) {
        $stmt = $pdo->prepare("SELECT * FROM evaluation WHERE id = ?");
        $stmt->execute([$id]);
        $evaluation = $stmt->fetch();
        if (!$evaluation) {
            redirect('evaluations');
        }
    }
    $session_modules = $pdo->query("SELECT sm.id, m.intitule as module_intitule, sf.code_session FROM session_module sm JOIN module m ON sm.module_id = m.id JOIN session_formation sf ON sm.session_id = sf.id WHERE sf.statut IN ('Planifiée', 'En cours') ORDER BY sf.code_session, m.intitule")->fetchAll();
    $types_evaluation = ['Contrôle', 'Projet', 'Examen', 'Oral', 'QCM'];
}

require_once 'partials/header.php';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> - CFP Admin</title>
    <!-- CSS Natif -->
    <style>
        :root {
            --color-primary: #4f46e5;
            --color-primary-dark: #4338ca;
            --color-secondary: #f3f4f6;
            --color-secondary-dark: #e5e7eb;
            --color-danger: #dc2626;
            --color-danger-dark: #b91c1c;
            --color-success: #16a34a;
            --color-success-dark: #15803d;
            --color-text: #374151;
            --color-text-light: #6b7280;
            --color-bg: #f9fafb;
            --color-card: #ffffff;
            --border-radius: 8px;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            margin: 0;
            background-color: var(--color-bg);
            color: var(--color-text);
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .page-title {
            font-size: 2.25rem;
            font-weight: 800;
            color: #1f2937;
        }

        .btn {
            padding: 0.75rem 1.25rem;
            border: none;
            border-radius: var(--border-radius);
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-primary {
            background-color: var(--color-primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--color-primary-dark);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: var(--color-secondary);
            color: var(--color-text);
        }

        .btn-secondary:hover {
            background-color: var(--color-secondary-dark);
        }

        .card {
            background-color: var(--color-card);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        thead th {
            background-color: #f9fafb;
            font-size: 0.75rem;
            color: var(--color-text-light);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        tbody tr:hover {
            background-color: #f9fafb;
        }

        .action-link {
            color: var(--color-primary);
            text-decoration: none;
            margin-right: 1rem;
        }

        .action-link:hover {
            text-decoration: underline;
        }

        .action-link-delete {
            color: var(--color-danger);
        }

        .action-link-delete:hover {
            color: var(--color-danger-dark);
        }

        .feedback {
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: var(--border-radius);
            color: white;
            font-weight: 500;
        }

        .feedback.success {
            background-color: var(--color-success);
        }

        .feedback.error {
            background-color: var(--color-danger);
        }

        .form-container {
            padding: 2.5rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        @media (min-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr 1fr;
            }

            .form-grid .full-width {
                grid-column: 1 / -1;
            }
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
            outline: none;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 2rem;
        }
    </style>
</head>

<body>
    <div class="container">
        <header>
            <h1 class="page-title"><?= e($pageTitle) ?></h1>
            <?php if ($action === 'list'): ?>
                <a href="evaluations?action=add" class="btn btn-primary">Planifier une évaluation</a>
            <?php endif; ?>
        </header>

        <?php if ($feedback): ?>
            <div class="feedback <?= e($feedback['type']) ?>"><?= e($feedback['message']) ?></div>
        <?php endif; ?>

        <?php if ($action === 'list'): ?>
            <div class="card">
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Évaluation</th>
                                <th>Module / Session</th>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Coeff.</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($evaluations)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 2rem;">Aucune évaluation trouvée.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($evaluations as $eval): ?>
                                    <tr>
                                        <td><strong><?= e($eval['intitule']) ?></strong></td>
                                        <td><?= e($eval['module_intitule']) ?><br><small style="color: var(--color-text-light);"><?= e($eval['code_session']) ?></small></td>
                                        <td><?= date('d/m/Y', strtotime($eval['date_evaluation'])) ?></td>
                                        <td><?= e($eval['type']) ?></td>
                                        <td><?= e($eval['coefficient']) ?></td>
                                        <td>
                                            <a href="evaluations?action=edit&id=<?= $eval['id'] ?>" class="action-link">Modifier</a>
                                            <a href="evaluations?action=delete&id=<?= $eval['id'] ?>" class="action-link action-link-delete" onclick="return confirm('Voulez-vous vraiment supprimer cette évaluation ?');">Supprimer</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else: // 'add' ou 'edit' 
        ?>
            <div class="card">
                <form action="evaluations" method="POST" class="form-container">
                    <input type="hidden" name="id" value="<?= e($evaluation['id'] ?? '') ?>">
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label for="session_module_id" class="form-label">Module de Session *</label>
                            <select id="session_module_id" name="session_module_id" required class="form-select">
                                <option value="">Sélectionnez un module</option>
                                <?php foreach ($session_modules as $sm): ?>
                                    <option value="<?= $sm['id'] ?>" <?= (($evaluation['session_module_id'] ?? '') == $sm['id']) ? 'selected' : '' ?>>
                                        <?= e($sm['code_session'] . ' - ' . $sm['module_intitule']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group full-width">
                            <label for="intitule" class="form-label">Intitulé de l'évaluation *</label>
                            <input type="text" id="intitule" name="intitule" value="<?= e($evaluation['intitule'] ?? '') ?>" required class="form-input">
                        </div>
                        <div class="form-group">
                            <label for="type" class="form-label">Type *</label>
                            <select id="type" name="type" required class="form-select">
                                <option value="">Sélectionnez un type</option>
                                <?php foreach ($types_evaluation as $t): ?>
                                    <option value="<?= $t ?>" <?= (($evaluation['type'] ?? '') == $t) ? 'selected' : '' ?>><?= $t ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="date_evaluation" class="form-label">Date *</label>
                            <input type="date" id="date_evaluation" name="date_evaluation" value="<?= e($evaluation['date_evaluation'] ?? '') ?>" required class="form-input">
                        </div>
                        <div class="form-group">
                            <label for="coefficient" class="form-label">Coefficient</label>
                            <input type="number" step="0.01" id="coefficient" name="coefficient" value="<?= e($evaluation['coefficient'] ?? '1.00') ?>" class="form-input">
                        </div>
                        <div class="form-group">
                            <label for="max_points" class="form-label">Note maximale</label>
                            <input type="number" id="max_points" name="max_points" value="<?= e($evaluation['max_points'] ?? '20') ?>" class="form-input">
                        </div>
                        <div class="form-group full-width">
                            <label for="description" class="form-label">Description / Consignes</label>
                            <textarea id="description" name="description" rows="4" class="form-textarea"><?= e($evaluation['description'] ?? '') ?></textarea>
                        </div>
                    </div>
                    <div class="form-actions">
                        <a href="evaluations" class="btn btn-secondary">Annuler</a>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>