<?php
// =================================================================
// 1. LOGIQUE SERVEUR
// =================================================================
session_start();
require_once '../config/db.php'; // Assurez-vous que le chemin est correct

function redirect($url) { header('Location: ' . $url); exit(); }
function require_login() { if (!isset($_SESSION['user_id'])) { redirect('index'); } }
require_login();

$pageTitle = "Ajouter une Session de Formation";
$feedback = $_SESSION['feedback'] ?? null;
unset($_SESSION['feedback']);

// --- TRAITEMENT DU FORMULAIRE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collecte des données du formulaire
    $data = [
        'formation_id' => $_POST['formation_id'] ?? null,
        'modalite_id' => $_POST['modalite_id'] ?? null,
        'code_session' => trim($_POST['code_session'] ?? ''),
        'date_debut' => $_POST['date_debut'] ?? null,
        'date_fin' => $_POST['date_fin'] ?? null,
        'places_max' => $_POST['places_max'] ?? 0,
        'statut' => $_POST['statut'] ?? 'Planifiée',
        'formateur_principal_id' => empty($_POST['formateur_principal_id']) ? null : $_POST['formateur_principal_id'],
        'salle_id' => empty($_POST['salle_id']) ? null : $_POST['salle_id'],
        'cout_session' => empty($_POST['cout_session']) ? null : $_POST['cout_session'],
        'notes' => $_POST['notes'] ?? ''
    ];

    // Validation
    if (empty($data['formation_id']) || empty($data['modalite_id']) || empty($data['code_session']) || empty($data['date_debut']) || empty($data['date_fin'])) {
        $_SESSION['feedback'] = ['type' => 'error', 'message' => 'Veuillez remplir tous les champs obligatoires (*).'];
        // Sauvegarder les données postées pour pré-remplir le formulaire
        $_SESSION['form_data'] = $_POST;
        redirect('session_formation');
    }

    try {
        $sql = "INSERT INTO session_formation (formation_id, modalite_id, code_session, date_debut, date_fin, places_max, statut, formateur_principal_id, salle_id, cout_session, notes) VALUES (:formation_id, :modalite_id, :code_session, :date_debut, :date_fin, :places_max, :statut, :formateur_principal_id, :salle_id, :cout_session, :notes)";
        $pdo->prepare($sql)->execute($data);
        $_SESSION['feedback'] = ['type' => 'success', 'message' => 'Session créée avec succès !'];
        redirect('sessions'); // Rediriger vers la liste des sessions
    } catch (PDOException $e) {
        $_SESSION['feedback'] = ['type' => 'error', 'message' => 'Erreur : ' . ($e->getCode() == 23000 ? 'Ce code de session existe déjà.' : $e->getMessage())];
        $_SESSION['form_data'] = $_POST;
        redirect('session_formation');
    }
}

// --- RÉCUPÉRATION DES DONNÉES POUR LES LISTES DÉROULANTES ---
$formations = $pdo->query("SELECT id, intitule FROM formation WHERE est_active = 1 ORDER BY intitule")->fetchAll();
$modalites = $pdo->query("SELECT id, type, horaire_type, horaire_detail FROM modalite_formation ORDER BY type, horaire_type")->fetchAll();
$formateurs = $pdo->query("SELECT id, nom, prenom FROM formateur ORDER BY nom, prenom")->fetchAll();
$salles = $pdo->query("SELECT id, nom, capacite FROM salle WHERE est_active = 1 ORDER BY nom")->fetchAll();
$statuts_session = ['Planifiée', 'Ouverte', 'Complète', 'En cours', 'Terminée', 'Annulée'];

// Récupérer les données du formulaire en cas d'erreur de validation
$form_data = $_SESSION['form_data'] ?? [];
unset($_SESSION['form_data']);
require_once 'partials/header.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> - CFP Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { background-color: #f8fafc; }
        .btn { @apply inline-flex items-center justify-center font-bold text-sm rounded-lg shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2 transition-all duration-300; }
        .btn-primary { @apply px-6 py-2.5 bg-gray-800 text-white hover:bg-gray-700 focus:ring-gray-500 transform hover:-translate-y-0.5; }
        .btn-secondary { @apply px-4 py-2.5 bg-gray-200 text-gray-700 hover:bg-gray-300 focus:ring-gray-400; }
        .form-label { @apply block text-sm font-semibold text-gray-700 mb-1; }
        .form-input, .form-select { @apply mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition duration-150 ease-in-out py-2.5 px-4; }
        .form-input-icon { @apply pl-10; }
        .form-icon { @apply absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400; }
        @keyframes fade-in-up { 0% { opacity: 0; transform: translateY(20px); } 100% { opacity: 1; transform: translateY(0); } }
        .animate-fade-in-up { animation: fade-in-up 0.6s cubic-bezier(0.25, 0.8, 0.25, 1) forwards; }
    </style>
</head>
<body class="font-sans">
    <div class="container mx-auto px-6 py-8">
        
        <header class="mb-10 text-center">
            <a href="sessions" class="text-indigo-600 hover:text-indigo-800 text-sm"><i class="fas fa-arrow-left mr-2"></i>Retour à la liste des sessions</a>
            <h1 class="text-4xl font-extrabold text-gray-800 tracking-tight mt-2">Créer une Nouvelle Session</h1>
            <p class="text-gray-500 mt-1">Planifiez votre prochaine session de formation étape par étape.</p>
        </header>

        <?php if ($feedback): ?>
            <div class="max-w-4xl mx-auto p-4 mb-6 rounded-lg font-semibold text-white <?= $feedback['type'] === 'success' ? 'bg-green-500' : 'bg-red-500' ?>">
                <i class="fas <?= $feedback['type'] === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle' ?> mr-2"></i>
                <?= e($feedback['message']) ?>
            </div>
        <?php endif; ?>

        <div class="max-w-4xl mx-auto animate-fade-in-up">
            <form action="session_formation" method="POST" x-data="{ modalite_type_text: '' }" class="bg-white rounded-xl shadow-2xl overflow-hidden border border-gray-200">
                
                <div class="p-8 space-y-10">
                    <!-- Section 1: Informations Principales -->
                    <fieldset class="space-y-6">
                        <div class="flex items-center gap-4 border-b pb-4">
                            <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center font-bold text-xl shadow-inner">1</div>
                            <h3 class="text-xl font-bold text-gray-800">Informations Principales</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="formation_id" class="form-label">Formation <span class="text-red-500">*</span></label>
                                <select id="formation_id" name="formation_id" required class="form-select"><?php foreach ($formations as $f): ?><option value="<?= $f['id'] ?>" <?= (($form_data['formation_id'] ?? '') == $f['id']) ? 'selected' : '' ?>><?= e($f['intitule']) ?></option><?php endforeach; ?></select>
                            </div>
                            <div>
                                <label for="modalite_id" class="form-label">Modalité <span class="text-red-500">*</span></label>
                                <select id="modalite_id" name="modalite_id" required class="form-select" @change="modalite_type_text = $event.target.options[$event.target.selectedIndex].text"><?php foreach ($modalites as $m): ?><option value="<?= $m['id'] ?>" <?= (($form_data['modalite_id'] ?? '') == $m['id']) ? 'selected' : '' ?>><?= e($m['type'] . ' - ' . $m['horaire_type']) ?></option><?php endforeach; ?></select>
                            </div>
                            <div>
                                <label for="code_session" class="form-label">Code Session <span class="text-red-500">*</span></label>
                                <div class="relative"><div class="form-icon"><i class="fas fa-barcode"></i></div><input type="text" id="code_session" name="code_session" value="<?= e($form_data['code_session'] ?? '') ?>" required class="form-input form-input-icon" placeholder="ex: DEV-2025-09"></div>
                            </div>
                            <div>
                                <label for="statut" class="form-label">Statut <span class="text-red-500">*</span></label>
                                <select id="statut" name="statut" required class="form-select"><?php foreach ($statuts_session as $s): ?><option value="<?= $s ?>" <?= (($form_data['statut'] ?? 'Planifiée') == $s) ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select>
                            </div>
                        </div>
                    </fieldset>

                    <!-- Section 2: Détails Logistiques -->
                    <fieldset class="space-y-6">
                        <div class="flex items-center gap-4 border-b pb-4">
                            <div class="w-12 h-12 bg-green-100 text-green-600 rounded-full flex items-center justify-center font-bold text-xl shadow-inner">2</div>
                            <h3 class="text-xl font-bold text-gray-800">Détails Logistiques</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="date_debut" class="form-label">Date de début <span class="text-red-500">*</span></label>
                                <div class="relative"><div class="form-icon"><i class="fas fa-calendar-alt"></i></div><input type="date" id="date_debut" name="date_debut" value="<?= e($form_data['date_debut'] ?? '') ?>" required class="form-input form-input-icon"></div>
                            </div>
                            <div>
                                <label for="date_fin" class="form-label">Date de fin <span class="text-red-500">*</span></label>
                                <div class="relative"><div class="form-icon"><i class="fas fa-calendar-check"></i></div><input type="date" id="date_fin" name="date_fin" value="<?= e($form_data['date_fin'] ?? '') ?>" required class="form-input form-input-icon"></div>
                            </div>
                            <div>
                                <label for="formateur_principal_id" class="form-label">Formateur Principal</label>
                                <select id="formateur_principal_id" name="formateur_principal_id" class="form-select"><option value="">Aucun</option><?php foreach ($formateurs as $f): ?><option value="<?= $f['id'] ?>" <?= (($form_data['formateur_principal_id'] ?? '') == $f['id']) ? 'selected' : '' ?>><?= e($f['prenom'] . ' ' . $f['nom']) ?></option><?php endforeach; ?></select>
                            </div>
                            <div x-show="modalite_type_text.includes('Présentiel') || modalite_type_text.includes('Hybride')" x-transition>
                                <label for="salle_id" class="form-label">Salle Principale</label>
                                <select id="salle_id" name="salle_id" class="form-select"><option value="">Aucune</option><?php foreach ($salles as $s): ?><option value="<?= $s['id'] ?>" <?= (($form_data['salle_id'] ?? '') == $s['id']) ? 'selected' : '' ?>><?= e($s['nom']) ?></option><?php endforeach; ?></select>
                            </div>
                        </div>
                    </fieldset>
                    
                    <!-- Section 3: Paramètres -->
                    <fieldset class="space-y-6">
                        <div class="flex items-center gap-4 border-b pb-4">
                            <div class="w-12 h-12 bg-yellow-100 text-yellow-600 rounded-full flex items-center justify-center font-bold text-xl shadow-inner">3</div>
                            <h3 class="text-xl font-bold text-gray-800">Paramètres & Notes</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="places_max" class="form-label">Places maximum <span class="text-red-500">*</span></label>
                                <div class="relative"><div class="form-icon"><i class="fas fa-users"></i></div><input type="number" id="places_max" name="places_max" value="<?= e($form_data['places_max'] ?? '10') ?>" required min="1" class="form-input form-input-icon"></div>
                            </div>
                            <div>
                                <label for="cout_session" class="form-label">Coût de la session (FCFA)</label>
                                <div class="relative"><div class="form-icon text-xs">FCFA</div><input type="number" step="1" id="cout_session" name="cout_session" value="<?= e($form_data['cout_session'] ?? '') ?>" class="form-input form-input-icon" placeholder="Coût par défaut de la formation"></div>
                            </div>
                            <div class="md:col-span-2">
                                <label for="notes" class="form-label">Notes Internes</label>
                                <textarea id="notes" name="notes" rows="3" class="form-input" placeholder="Ajoutez des informations ou remarques internes..."><?= e($form_data['notes'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </fieldset>
                </div>

                <div class="px-8 py-5 bg-gray-50 border-t flex justify-end items-center space-x-4">
                    <a href="sessions" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-2"></i> Créer la session</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>