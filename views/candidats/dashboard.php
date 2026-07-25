<?php
session_start();

// 1. SÉCURITÉ : VÉRIFICATION DE LA SESSION
// ===========================================
if (!isset($_SESSION['candidat_id'])) {
    header('Location: ../auth/connexion');
    exit();
}

// 2. CONFIGURATION ET CONNEXION BDD
// =====================================
require_once '../config/db.php';

//masquer les erreurs de deprecation
error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);

// Variable pour les messages de retour (upload de documents)
$upload_message = '';
$upload_error = false;

// Instance PDO pour la base de données
$pdo = null;
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données: " . $e->getMessage());
}

// 3. TRAITEMENT DE L'UPLOAD DE NOUVEAUX DOCUMENTS
// =================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['new_document'])) {
    $candidature_id_upload = $_POST['candidature_id_for_upload'] ?? 0;
    $document_type = $_POST['document_type'] ?? 'Autre';
    
    if ($candidature_id_upload > 0 && $_FILES['new_document']['error'] === UPLOAD_ERR_OK) {
        $file_tmp_path = $_FILES['new_document']['tmp_name'];
        $file_name = basename($_FILES['new_document']['name']);
        $file_size = $_FILES['new_document']['size'];
        $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_extensions = ['pdf', 'jpg', 'jpeg', 'png'];

        if (in_array($file_extension, $allowed_extensions) && $file_size <= 2097152) { // Max 2MB
            $upload_dir = '../../uploads/documents/'; // Assurez-vous que ce chemin est correct
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            
            $new_file_name = uniqid('doc_', true) . '.' . $file_extension;
            $dest_path = $upload_dir . $new_file_name;

            if (move_uploaded_file($file_tmp_path, $dest_path)) {
                $stmt = $pdo->prepare("INSERT INTO document_candidature (candidature_id, type_document, nom_fichier, chemin, taille) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$candidature_id_upload, $document_type, $file_name, $dest_path, $file_size]);
                $upload_message = "Document téléversé avec succès !";
            } else {
                $upload_error = true;
                $upload_message = "Erreur lors du déplacement du fichier.";
            }
        } else {
            $upload_error = true;
            $upload_message = "Fichier invalide. Vérifiez le format (PDF, JPG, PNG) et la taille (max 2MB).";
        }
    } else {
        $upload_error = true;
        $upload_message = "Veuillez sélectionner un fichier et un type de document.";
    }
}


// 4. RÉCUPÉRATION DE TOUTES LES DONNÉES DU CANDIDAT
// ==================================================
$candidat_id = $_SESSION['candidat_id'];
$data = [];

try {
    // Info du profil du candidat
    $stmt = $pdo->prepare("SELECT * FROM candidat WHERE id = ?");
    $stmt->execute([$candidat_id]);
    $data['profil'] = $stmt->fetch();

    // Lister toutes les candidatures du candidat avec les détails
    $stmt = $pdo->prepare("
        SELECT 
            ca.*, 
            sf.code_session, sf.date_debut, sf.date_fin, sf.statut AS statut_session,
            f.intitule AS formation_intitule, f.cout_formation,
            mf.type AS modalite_type, mf.horaire_type
        FROM candidature ca
        JOIN session_formation sf ON ca.session_id = sf.id
        JOIN formation f ON sf.formation_id = f.id
        JOIN modalite_formation mf ON sf.modalite_id = mf.id
        WHERE ca.candidat_id = ?
        ORDER BY ca.date_depot DESC
    ");
    $stmt->execute([$candidat_id]);
    $data['candidatures'] = $stmt->fetchAll();

    // Pour chaque candidature, récupérer les données associées
    foreach ($data['candidatures'] as $key => &$candidature) {
        $candidature_id_loop = $candidature['id'];
        $session_id_loop = $candidature['session_id'];

        // Documents
        $stmt_docs = $pdo->prepare("SELECT * FROM document_candidature WHERE candidature_id = ?");
        $stmt_docs->execute([$candidature_id_loop]);
        $candidature['documents'] = $stmt_docs->fetchAll();

        // Paiements
        $stmt_pays = $pdo->prepare("SELECT * FROM paiement WHERE candidature_id = ? ORDER BY date_paiement DESC");
        $stmt_pays->execute([$candidature_id_loop]);
        $candidature['paiements'] = $stmt_pays->fetchAll();

        // Factures
        $stmt_facts = $pdo->prepare("SELECT * FROM facture WHERE candidat_id = ? AND session_id = ? ORDER BY date_emission DESC");
        $stmt_facts->execute([$candidat_id, $session_id_loop]);
        $candidature['factures'] = $stmt_facts->fetchAll();

        // Cursus Académique (uniquement si la session est en cours ou terminée)
        if (in_array($candidature['statut_session'], ['En cours', 'Terminée'])) {
            // Modules de la session
            $stmt_mods = $pdo->prepare("SELECT m.intitule, sm.date_debut, sm.date_fin, fo.prenom, fo.nom AS formateur_nom FROM session_module sm JOIN module m ON sm.module_id = m.id LEFT JOIN formateur fo ON sm.formateur_id = fo.id WHERE sm.session_id = ? ORDER BY m.ordre, sm.date_debut");
            $stmt_mods->execute([$session_id_loop]);
            $candidature['cursus']['modules'] = $stmt_mods->fetchAll();

            // Résultats aux évaluations
            $stmt_res = $pdo->prepare("SELECT e.intitule, e.type, e.date_evaluation, r.note, r.appreciation FROM resultat r JOIN evaluation e ON r.evaluation_id = e.id JOIN session_module sm ON e.session_module_id = sm.id WHERE r.candidat_id = ? AND sm.session_id = ? ORDER BY e.date_evaluation DESC");
            $stmt_res->execute([$candidat_id, $session_id_loop]);
            $candidature['cursus']['resultats'] = $stmt_res->fetchAll();
            
            // Absences
            $stmt_abs = $pdo->prepare("SELECT a.date_absence, a.justifiee, m.intitule AS module_concerne FROM absence a JOIN session_module sm ON a.session_module_id = sm.id JOIN module m ON sm.module_id = m.id WHERE a.candidat_id = ? AND sm.session_id = ? ORDER BY a.date_absence DESC");
            $stmt_abs->execute([$candidat_id, $session_id_loop]);
            $candidature['cursus']['absences'] = $stmt_abs->fetchAll();
        }
    }
    // Correction de la référence pour la boucle foreach
    unset($candidature); 

    // Parrainage : Filleuls du candidat
    $stmt = $pdo->prepare("SELECT c.prenom, c.nom, p.statut, p.date_validation FROM parrainage p JOIN candidat c ON p.filleul_id = c.id WHERE p.parrain_id = ? ORDER BY p.date_creation DESC");
    $stmt->execute([$candidat_id]);
    $data['parrainage']['filleuls'] = $stmt->fetchAll();

} catch (PDOException $e) {
    die("Erreur lors de la récupération des données: " . $e->getMessage());
}

// 5. FONCTION D'AIDE POUR L'AFFICHAGE
// ===================================
function getStatusBadge($status) {
    $badges = [
        'Acceptée' => 'success',
        'Reçue' => 'info',
        'En évaluation' => 'primary',
        'En attente' => 'warning',
        'Liste attente' => 'secondary',
        'Refusée' => 'danger',
        'Annulée' => 'danger',
        'Payée' => 'success',
        'Validé' => 'success',
        'En retard' => 'danger',
        'Emise' => 'info',
        'En cours' => 'primary',
        'Terminée' => 'dark',
        'Planifiée' => 'light text-dark',
    ];
    $class = $badges[$status] ?? 'secondary';
    return "<span class='badge bg-{$class}'>" . htmlspecialchars($status) . "</span>";
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Espace Candidat - CFP-MD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .navbar-brand img { height: 40px; }
        .nav-tabs .nav-link { color: #6c757d; }
        .nav-tabs .nav-link.active { color: #12368C; border-color: #dee2e6 #dee2e6 #fff; font-weight: 600; }
        .accordion-button:not(.collapsed) { color: #fff; background-color: #12368C; }
        .parrainage-code {
            background-color: #e9ecef;
            border: 2px dashed #12368C;
            padding: 1rem;
            font-size: 1.5rem;
            font-weight: bold;
            color: #12368C;
            text-align: center;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: #12368C;">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <!-- <img src="../assets/images/logo-white.png" alt="Logo CFP-MD"> -->
                Espace Candidat
            </a>
            <span class="navbar-text text-white me-3">
                Bonjour, <strong><?= htmlspecialchars($_SESSION['candidat_nom']) ?></strong>
            </span>
            <a href="../auth/logout.php" class="btn btn-outline-light btn-sm">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </a>
        </div>
    </nav>

    <div class="container my-5">
        
        <?php if ($upload_message): ?>
            <div class="alert <?= $upload_error ? 'alert-danger' : 'alert-success' ?> alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($upload_message) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Système d'onglets -->
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation"><button class="nav-link active" id="candidatures-tab" data-bs-toggle="tab" data-bs-target="#candidatures" type="button" role="tab"><i class="fas fa-folder-open me-2"></i>Mes Candidatures</button></li>
            <li class="nav-item" role="presentation"><button class="nav-link" id="finance-tab" data-bs-toggle="tab" data-bs-target="#finance" type="button" role="tab"><i class="fas fa-euro-sign me-2"></i>Mes Finances</button></li>
            <li class="nav-item" role="presentation"><button class="nav-link" id="cursus-tab" data-bs-toggle="tab" data-bs-target="#cursus" type="button" role="tab"><i class="fas fa-graduation-cap me-2"></i>Mon Cursus</button></li>
            <li class="nav-item" role="presentation"><button class="nav-link" id="parrainage-tab" data-bs-toggle="tab" data-bs-target="#parrainage" type="button" role="tab"><i class="fas fa-users me-2"></i>Mon Parrainage</button></li>
            <li class="nav-item" role="presentation"><button class="nav-link" id="profil-tab" data-bs-toggle="tab" data-bs-target="#profil" type="button" role="tab"><i class="fas fa-user-cog me-2"></i>Mon Profil</button></li>
        </ul>

        <div class="tab-content card p-4" id="myTabContent">
            
            <!-- Onglet Candidatures -->
            <div class="tab-pane fade show active" id="candidatures" role="tabpanel">
                <h3>Mes Candidatures</h3>
                <p class="text-muted">Retrouvez ici le suivi de toutes vos demandes d'admission et gérez vos documents.</p>
                <div class="accordion" id="accordionCandidatures">
                    <?php if (empty($data['candidatures'])): ?>
                        <div class="alert alert-info">Vous n'avez soumis aucune candidature pour le moment.</div>
                    <?php else: ?>
                        <?php foreach ($data['candidatures'] as $index => $c): ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading-<?= $c['id'] ?>">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-<?= $c['id'] ?>">
                                    <strong><?= htmlspecialchars($c['formation_intitule']) ?></strong> (Session: <?= htmlspecialchars($c['code_session']) ?>) - Statut :  <?= getStatusBadge($c['statut']) ?>
                                </button>
                            </h2>
                            <div id="collapse-<?= $c['id'] ?>" class="accordion-collapse collapse" data-bs-parent="#accordionCandidatures">
                                <div class="accordion-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h5>Détails de la session</h5>
                                            <ul class="list-unstyled">
                                                <li><strong>Formation :</strong> <?= htmlspecialchars($c['formation_intitule']) ?></li>
                                                <li><strong>Dates :</strong> du <?= date('d/m/Y', strtotime($c['date_debut'])) ?> au <?= date('d/m/Y', strtotime($c['date_fin'])) ?></li>
                                                <li><strong>Modalité :</strong> <?= htmlspecialchars($c['modalite_type']) ?> (<?= htmlspecialchars($c['horaire_type']) ?>)</li>
                                                <li><strong>Date de dépôt :</strong> <?= date('d/m/Y à H:i', strtotime($c['date_depot'])) ?></li>
                                            </ul>
                                        </div>
                                        <div class="col-md-6">
                                            <h5><i class="fas fa-file-alt me-2"></i>Documents fournis</h5>
                                            <?php if(empty($c['documents'])): ?>
                                                <p class="text-muted">Aucun document fourni.</p>
                                            <?php else: ?>
                                            <ul class="list-group list-group-flush">
                                                <?php foreach ($c['documents'] as $doc): ?>
                                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                                        <span><i class="far fa-file-pdf me-2 text-danger"></i> <?= htmlspecialchars($doc['nom_fichier']) ?> (<?= htmlspecialchars($doc['type_document']) ?>)</span>
                                                        <?= $doc['est_valide'] ? getStatusBadge('Validé') : '' ?>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                            <?php endif; ?>
                                            <hr>
                                            <h6>Ajouter un document</h6>
                                            <form action="dashboard.php" method="POST" enctype="multipart/form-data">
                                                <input type="hidden" name="candidature_id_for_upload" value="<?= $c['id'] ?>">
                                                <div class="input-group mb-2">
                                                    <select name="document_type" class="form-select">
                                                        <option value="Autre">Autre</option>
                                                        <option value="CV">CV</option>
                                                        <option value="Lettre motivation">Lettre de motivation</option>
                                                        <option value="Contrat">Contrat signé</option>
                                                    </select>
                                                    <input type="file" name="new_document" class="form-control" required>
                                                    <button type="submit" class="btn btn-outline-primary"><i class="fas fa-upload"></i></button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Onglet Finances -->
            <div class="tab-pane fade" id="finance" role="tabpanel">
                <h3>Mes Finances</h3>
                <p class="text-muted">Suivez vos factures et l'historique de vos paiements pour chaque formation.</p>
                 <?php if (empty($data['candidatures'])): ?>
                    <div class="alert alert-info">Aucune donnée financière disponible.</div>
                <?php else: ?>
                    <?php foreach ($data['candidatures'] as $c): ?>
                    <div class="card mb-3">
                        <div class="card-header">
                            <strong>Formation : <?= htmlspecialchars($c['formation_intitule']) ?></strong> (Session: <?= htmlspecialchars($c['code_session']) ?>)
                        </div>
                        <div class="card-body">
                            <?php 
                                $total_paye = array_sum(array_column($c['paiements'], 'montant'));
                                $cout_total = $c['factures'][0]['montant_total'] ?? $c['cout_formation'] ?? 0;
                                $reste_a_payer = $cout_total - $total_paye;
                            ?>
                            <div class="row text-center mb-3">
                                <div class="col-4"><div class="p-2 bg-light"><h5>Coût Total</h5><?= number_format($cout_total, 2, ',', ' ') ?> XAF</div></div>
                                <div class="col-4"><div class="p-2 bg-success text-white"><h5>Total Payé</h5><?= number_format($total_paye, 2, ',', ' ') ?> XAF</div></div>
                                <div class="col-4"><div class="p-2 bg-warning"><h5>Reste à Payer</h5><?= number_format($reste_a_payer, 2, ',', ' ') ?> XAF</div></div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <h6><i class="fas fa-receipt me-2"></i>Factures</h6>
                                    <table class="table table-sm table-striped">
                                        <thead><tr><th>Numéro</th><th>Montant</th><th>Échéance</th><th>Statut</th></tr></thead>
                                        <tbody>
                                            <?php foreach($c['factures'] as $fact): ?>
                                            <tr><td><?= htmlspecialchars($fact['numero']) ?></td><td><?= number_format($fact['montant_total'], 2, ',', ' ') ?> XAF</td><td><?= date('d/m/Y', strtotime($fact['date_echeance'])) ?></td><td><?= getStatusBadge($fact['statut']) ?></td></tr>
                                            <?php endforeach; if(empty($c['factures'])) echo "<tr><td colspan='4' class='text-muted text-center'>Aucune facture</td></tr>"; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h6><i class="fas fa-money-bill-wave me-2"></i>Paiements</h6>
                                    <table class="table table-sm table-striped">
                                        <thead><tr><th>Date</th><th>Montant</th><th>Méthode</th><th>Statut</th></tr></thead>
                                        <tbody>
                                            <?php foreach($c['paiements'] as $pay): ?>
                                            <tr><td><?= date('d/m/Y', strtotime($pay['date_paiement'])) ?></td><td><?= number_format($pay['montant'], 2, ',', ' ') ?> XAF</td><td><?= htmlspecialchars($pay['methode']) ?></td><td><?= getStatusBadge($pay['statut']) ?></td></tr>
                                            <?php endforeach; if(empty($c['paiements'])) echo "<tr><td colspan='4' class='text-muted text-center'>Aucun paiement</td></tr>"; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Onglet Cursus -->
            <div class="tab-pane fade" id="cursus" role="tabpanel">
                <h3>Mon Cursus Académique</h3>
                <p class="text-muted">Consultez votre emploi du temps, vos notes et votre assiduité pour les formations en cours ou terminées.</p>
                <?php
                $cursus_found = false;
                foreach ($data['candidatures'] as $c) {
                    if (!empty($c['cursus'])) {
                        $cursus_found = true;
                        echo '<div class="card mb-3"><div class="card-header"><strong>Formation : '.htmlspecialchars($c['formation_intitule']).'</strong></div><div class="card-body">';
                        
                        // Modules
                        echo '<h6><i class="fas fa-calendar-alt me-2"></i>Emploi du temps des modules</h6><table class="table table-bordered table-sm"><thead><tr><th>Module</th><th>Formateur</th><th>Début</th><th>Fin</th></tr></thead><tbody>';
                        foreach($c['cursus']['modules'] as $mod) {
                            echo '<tr><td>'.htmlspecialchars($mod['intitule']).'</td><td>'.htmlspecialchars($mod['prenom'].' '.$mod['formateur_nom']).'</td><td>'.date('d/m/Y', strtotime($mod['date_debut'])).'</td><td>'.date('d/m/Y', strtotime($mod['date_fin'])).'</td></tr>';
                        }
                        echo '</tbody></table><hr>';
                        
                        // Résultats
                        echo '<h6><i class="fas fa-star me-2"></i>Mes Résultats</h6><table class="table table-hover table-sm"><thead><tr><th>Évaluation</th><th>Type</th><th>Date</th><th>Note</th><th>Appréciation</th></tr></thead><tbody>';
                        foreach($c['cursus']['resultats'] as $res) {
                            echo '<tr><td>'.htmlspecialchars($res['intitule']).'</td><td>'.htmlspecialchars($res['type']).'</td><td>'.date('d/m/Y', strtotime($res['date_evaluation'])).'</td><td><strong>'.htmlspecialchars($res['note']).'/20</strong></td><td>'.htmlspecialchars($res['appreciation']).'</td></tr>';
                        }
                        echo '</tbody></table><hr>';
                        
                        // Absences
                        echo '<h6><i class="fas fa-user-clock me-2"></i>Mes Absences</h6><ul class="list-group">';
                        foreach($c['cursus']['absences'] as $abs) {
                            echo '<li class="list-group-item">Date: <strong>'.date('d/m/Y', strtotime($abs['date_absence'])).'</strong> (Module: '.htmlspecialchars($abs['module_concerne']).') - '.($abs['justifiee'] ? '<span class="text-success">Justifiée</span>' : '<span class="text-danger">Non justifiée</span>').'</li>';
                        }
                        echo '</ul>';
                        
                        echo '</div></div>';
                    }
                }
                if (!$cursus_found) {
                    echo '<div class="alert alert-info">Aucun cursus en cours ou terminé pour le moment.</div>';
                }
                ?>
            </div>

            <!-- Onglet Parrainage -->
            <div class="tab-pane fade" id="parrainage" role="tabpanel">
                <h3>Mon Espace Parrainage</h3>
                <p>Partagez votre code unique avec vos amis et gagnez des récompenses pour chaque nouvelle inscription validée grâce à vous !</p>
                <div class="card text-center mb-4">
                    <div class="card-header">Votre Code de Parrainage</div>
                    <div class="card-body">
                        <p class="parrainage-code"><?= htmlspecialchars($data['profil']['code_parrainage']) ?></p>
                    </div>
                </div>
                <h5><i class="fas fa-users-cog me-2"></i>Historique de mes parrainages</h5>
                <table class="table table-striped">
                    <thead><tr><th>Filleul</th><th>Statut de la prime</th><th>Date de validation</th></tr></thead>
                    <tbody>
                        <?php foreach($data['parrainage']['filleuls'] as $f): ?>
                        <tr><td><?= htmlspecialchars($f['prenom'].' '.$f['nom']) ?></td><td><?= getStatusBadge($f['statut']) ?></td><td><?= $f['date_validation'] ? date('d/m/Y', strtotime($f['date_validation'])) : '-' ?></td></tr>
                        <?php endforeach; if(empty($data['parrainage']['filleuls'])) echo "<tr><td colspan='3' class='text-muted text-center'>Vous n'avez encore parrainé personne.</td></tr>"; ?>
                    </tbody>
                </table>
            </div>

            <!-- Onglet Profil -->
            <div class="tab-pane fade" id="profil" role="tabpanel">
                <h3>Mon Profil</h3>
                <p class="text-muted">Voici les informations que nous avons enregistrées. Pour toute modification, veuillez contacter l'administration.</p>
                <div class="row">
                    <div class="col-md-6">
                        <ul class="list-group">
                            <li class="list-group-item"><strong>Nom complet :</strong> <?= htmlspecialchars($data['profil']['prenom'] . ' ' . $data['profil']['nom']) ?></li>
                            <li class="list-group-item"><strong>Date de naissance :</strong> <?= date('d/m/Y', strtotime($data['profil']['date_naissance'])) ?></li>
                            <li class="list-group-item"><strong>Lieu de naissance :</strong> <?= htmlspecialchars($data['profil']['lieu_naissance']) ?></li>
                            <li class="list-group-item"><strong>Sexe :</strong> <?= htmlspecialchars($data['profil']['sexe']) ?></li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul class="list-group">
                            <li class="list-group-item"><strong>Email :</strong> <?= htmlspecialchars($data['profil']['email']) ?></li>
                            <li class="list-group-item"><strong>Téléphone :</strong> <?= htmlspecialchars($data['profil']['telephone']) ?></li>
                            <li class="list-group-item"><strong>Adresse :</strong> <?= htmlspecialchars($data['profil']['adresse'] . ', ' . $data['profil']['quartier'] . ' - ' . $data['profil']['ville']) ?></li>
                            <li class="list-group-item"><strong>Dernier diplôme :</strong> <?= htmlspecialchars($data['profil']['dernier_diplome']) ?></li>
                        </ul>
                    </div>
                </div>
                <div class="alert alert-warning mt-4"><i class="fas fa-info-circle me-2"></i>Une information est incorrecte ? <a href="../../contact">Contactez-nous</a> pour la mettre à jour.</div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>