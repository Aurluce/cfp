<?php
    // Désactiver le rapport d'erreurs en production
    // error_reporting(0);
    // ini_set('display_errors', 0);

    // Activer le rapport d'erreurs pour le développement
    // error_reporting(E_ALL);
    // ini_set('display_errors', 1);

    // -- Configuration de la base de données --
    require_once 'views/config/db.php'; // Assurez-vous que ce fichier contient les constantes DB_HOST, DB_NAME, DB_USER, DB_PASS
                                        // -- Configuration du téléversement --

    // Inclure l'autoloader de Composer (pour PHPMailer)
    require 'vendor/autoload.php';

    use PHPMailer\PHPMailer\Exception;
    use PHPMailer\PHPMailer\PHPMailer;

    // --- CONFIGURATION ---

    // -- 2. Configuration de l'e-mail (PHPMailer) --
    define('SMTP_HOST', 'smtp.gmail.com');                // Ex: smtp.gmail.com, smtp.office365.com - À REMPLACER
    define('SMTP_USERNAME', 'aurlucefeudjio8@gmail.com'); // Votre adresse e-mail d'envoi - À REMPLACER
    define('SMTP_PASSWORD', 'rqzgcdopftoexhsj');          // Votre mot de passe ou mot de passe d'application - À REMPLACER
    define('SMTP_PORT', 587);                             // Port SMTP (587 pour TLS, 465 pour SSL)
    define('SENDER_EMAIL', 'aurlucefeudjio8@gmail.com');  // L'adresse qui apparaîtra comme expéditeur - À REMPLACER
    define('SENDER_NAME', 'CFP-MD Inscriptions');         // Le nom qui apparaîtra comme expéditeur
                                                          // -- 3. Configuration du dossier de téléversement --
    define('UPLOAD_DIR', 'uploads/documents/');           // Créez ce dossier à la racine de votre projet

    $success_message = '';
    $error_message   = '';

    // Fonction pour gérer le téléversement d'un fichier
    function handle_upload($file_key, $candidature_id, $doc_type, $pdo)
    {
        if (isset($_FILES[$file_key]) && $_FILES[$file_key]['error'] === UPLOAD_ERR_OK) {
            $file_tmp_path = $_FILES[$file_key]['tmp_name'];
            $file_name     = $_FILES[$file_key]['name'];
            $file_size     = $_FILES[$file_key]['size'];

            // Sanétiser le nom de fichier et créer un nom unique
            $file_extension = pathinfo($file_name, PATHINFO_EXTENSION);
            $new_file_name  = uniqid($doc_type . '_', true) . '.' . $file_extension;
            $dest_path      = UPLOAD_DIR . $new_file_name;

            if (move_uploaded_file($file_tmp_path, $dest_path)) {
                // Insérer les informations du document dans la base de données
                $stmt = $pdo->prepare(
                    "INSERT INTO document_candidature (candidature_id, type_document, nom_fichier, chemin, taille, date_upload)
                 VALUES (:candidature_id, :type_document, :nom_fichier, :chemin, :taille, NOW())"
                );
                $stmt->execute([
                    ':candidature_id' => $candidature_id,
                    ':type_document'  => $doc_type,
                    ':nom_fichier'    => $file_name, // Nom original
                    ':chemin'         => $dest_path, // Chemin sur le serveur
                    ':taille'         => $file_size,
                ]);
                return true;
            }
        }
        return false;
    }

    // Gérer la soumission du formulaire
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $pdo = null;
        try {
            // Connexion à la base de données
            $dsn     = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

            // Démarrer une transaction
            $pdo->beginTransaction();

            // -- ÉTAPE 1: TROUVER LA SESSION DE FORMATION --
            // Mapper les valeurs du formulaire aux valeurs de la BDD
            $domain_map = [
                'developpement' => 'Développement Web et Mobile',
                'ia'            => 'Intelligence Artificielle',
                'infographie'   => 'Infographie Numérique',
                'sql'           => 'Microsoft SQL Server',
                'cybersecurite' => 'Cyber Sécurité',
                'marketing'     => 'Marketing Digital',
            ];
            $method_map   = ['presentiel' => 'Présentiel', 'distanciel' => 'Distanciel', 'hybride' => 'Hybride'];
            $schedule_map = [
                'matin'    => 'Matin',
                'aprem'    => 'Après-midi',
                'soir'     => 'Soir',
                'weekend'  => 'Weekend',
                'flexible' => 'Flexible',
            ];

            // Récupérer les valeurs mappées
            $formation_intitule = $domain_map[$_POST['section']] ?? null;
            $modalite_type = $method_map[$_POST['method']] ?? null;
            $horaire_type = $schedule_map[$_POST['schedule']] ?? null;

            // Debug: Log des critères de recherche
            error_log("Recherche session: Formation=$formation_intitule, Modalité=$modalite_type, Horaire=$horaire_type");

            // Requête pour trouver une session active/planifiée correspondante
            $stmt_session = $pdo->prepare("
    SELECT sf.id, sf.code_session, sf.date_debut, sf.places_reservees, sf.places_max, sf.statut
    FROM session_formation sf
    JOIN formation f ON sf.formation_id = f.id
    JOIN modalite_formation mf ON sf.modalite_id = mf.id
    WHERE f.intitule = :formation_intitule
      AND mf.type = :modalite_type
      AND mf.horaire_type = :horaire_type
      AND (sf.statut = 'Ouverte' OR sf.statut = 'Planifiée' OR sf.statut = 'En cours')
      AND sf.places_reservees < sf.places_max
    ORDER BY sf.date_debut ASC
    LIMIT 1
    ");
            $stmt_session->execute([
                ':formation_intitule' => $formation_intitule,
                ':modalite_type'      => $modalite_type,
                ':horaire_type'       => $horaire_type,
            ]);
            $session = $stmt_session->fetch();

            if (! $session) {
                // Diagnostic: Vérifier ce qui existe dans la base de données
                $stmt_debug = $pdo->prepare("
                    SELECT sf.id, sf.code_session, sf.statut, sf.places_reservees, sf.places_max, 
                           f.intitule as formation, mf.type as modalite, mf.horaire_type
                    FROM session_formation sf
                    JOIN formation f ON sf.formation_id = f.id
                    JOIN modalite_formation mf ON sf.modalite_id = mf.id
                    WHERE f.intitule = :formation_intitule
                    ORDER BY sf.date_debut ASC
                ");
                $stmt_debug->execute([':formation_intitule' => $formation_intitule]);
                $available_sessions = $stmt_debug->fetchAll();
                
                $debug_msg = "Aucune session disponible pour: $formation_intitule - $modalite_type - $horaire_type. ";
                if (!empty($available_sessions)) {
                    $debug_msg .= "Sessions existantes pour cette formation: ";
                    foreach ($available_sessions as $s) {
                        $debug_msg .= "[" . $s['code_session'] . " - " . $s['modalite'] . " - " . $s['horaire_type'] . " - " . $s['statut'] . " - Places: " . $s['places_reservees'] . "/" . $s['places_max'] . "] ";
                    }
                } else {
                    $debug_msg .= "Aucune session trouvée pour cette formation dans la base de données.";
                }
                error_log($debug_msg);
                
                throw new Exception("Désolé, aucune session de formation n'est actuellement disponible pour les critères sélectionnés ($formation_intitule - $modalite_type - $horaire_type). Veuillez essayer une autre combinaison ou nous contacter.");
            }
            $session_id = $session['id'];
            
            // Validation des mots de passe AVANT toute insertion
            $password = $_POST['password'] ?? '';
            $password_confirm = $_POST['password_confirm'] ?? '';

            if (empty($password) || empty($password_confirm)) {
                throw new Exception("Les champs mot de passe et confirmation du mot de passe sont obligatoires.");
            }

            if ($password !== $password_confirm) {
                throw new Exception("Les mots de passe ne correspondent pas. Veuillez vérifier votre saisie.");
            }

            // -- VÉRIFICATION DES DOUBLONS (Email et Téléphone) --
            $email = trim($_POST['student_email']);
            $telephone = trim($_POST['student_mobile_no']);

            // Vérifier si l'email existe déjà
            $stmt_check_email = $pdo->prepare("SELECT id FROM candidat WHERE email = :email");
            $stmt_check_email->execute([':email' => $email]);
            if ($stmt_check_email->fetch()) {
                throw new Exception("L'adresse email <strong>" . htmlspecialchars($email) . "</strong> est déjà utilisée dans notre système. Veuillez utiliser une autre adresse email ou vous connecter si vous avez déjà un compte.");
            }

                                                              // -- ÉTAPE 2: INSÉRER LE CANDIDAT --
            $code_parrainage = strtoupper('CAND' . uniqid()); // Générer un code de parrainage unique pour ce nouveau candidat

            $stmt_candidat = $pdo->prepare(
                "INSERT INTO candidat (nom, prenom, sexe, date_naissance, lieu_naissance, nationalite, adresse, ville, pays, telephone, email, mot_de_passe, profession, employeur, niveau_etude, dernier_diplome, diplome_date_obtention, diplome_mention, diplome_serie, diplome_ecole, region, quartier, nom_pere, nom_mere, tuteur_nom, tuteur_relation, tuteur_profession, tuteur_telephone, tuteur_email, code_parrainage, date_creation)
             VALUES (:nom, :prenom, :sexe, :date_naissance, :lieu_naissance, 'Camerounaise', :adresse, :ville, :pays, :telephone, :email, :password, :profession, :employeur, NULL, :dernier_diplome, :diplome_date_obtention, :diplome_mention, :diplome_serie, :diplome_ecole, :region, :quartier, :nom_pere, :nom_mere, :tuteur_nom, :tuteur_relation, :tuteur_profession, :tuteur_telephone, :tuteur_email, :code_parrainage, NOW())"
            );
            $stmt_candidat->execute([
                ':nom'                    => trim($_POST['last_name']),
                ':prenom'                 => trim($_POST['first_name']),
                ':sexe'                   => ($_POST['gender'] == 'male' ? 'Masculin' : 'Féminin'),
                ':date_naissance'         => $_POST['birthday'],
                ':lieu_naissance'         => trim($_POST['custom_fields']['student'][1]),
                ':adresse'                => trim($_POST['present_address']),
                ':ville'                  => trim($_POST['city']),
                ':pays'                   => trim($_POST['state']),
                ':telephone'              => $telephone,
                ':email'                  => $email,
                ':password'           => password_hash($password, PASSWORD_DEFAULT), // Hachage du mot de passe
                ':profession'             => ($_POST['custom_fields']['student'][4] == 'oui' ? 'En activité' : 'Sans emploi'),
                ':employeur'              => trim($_POST['custom_fields']['student'][5]),
                ':dernier_diplome'        => trim($_POST['custom_fields']['student'][6]),
                ':diplome_date_obtention' => $_POST['custom_fields']['student'][7],
                ':diplome_mention'        => trim($_POST['custom_fields']['student'][8]),
                ':diplome_serie'          => trim($_POST['custom_fields']['student'][9]),
                ':diplome_ecole'          => trim($_POST['custom_fields']['student'][10]),
                ':region'                 => trim($_POST['custom_fields']['student'][3]),
                ':quartier'               => trim($_POST['neighborhood']),
                ':nom_pere'               => trim($_POST['father_name']),
                ':nom_mere'               => trim($_POST['mother_name']),
                ':tuteur_nom'             => trim($_POST['guardian_name']),
                ':tuteur_relation'        => trim($_POST['guardian_relation']),
                ':tuteur_profession'      => trim($_POST['guardian_occupation']),
                ':tuteur_telephone'       => trim($_POST['guardian_mobile_no']),
                ':tuteur_email'           => trim($_POST['guardian_email']),
                ':code_parrainage'        => $code_parrainage,
            ]);
            $candidat_id = $pdo->lastInsertId();

            // -- ÉTAPE 3: GÉRER LE PARRAINAGE --
            $code_promo = ! empty($_POST['promo_code']) ? trim($_POST['promo_code']) : null;
            if ($code_promo) {
                // Trouver le parrain
                $stmt_parrain = $pdo->prepare("SELECT id FROM candidat WHERE code_parrainage = :code_promo");
                $stmt_parrain->execute([':code_promo' => $code_promo]);
                $parrain = $stmt_parrain->fetch();

                if ($parrain) {
                    $parrain_id = $parrain['id'];
                    // Insérer dans la table parrainage
                    $stmt_parrainage = $pdo->prepare(
                        "INSERT INTO parrainage (parrain_id, filleul_id, code_utilise, statut, date_creation)
                     VALUES (:parrain_id, :filleul_id, :code_utilise, 'En attente', NOW())"
                    );
                    $stmt_parrainage->execute([
                        ':parrain_id'   => $parrain_id,
                        ':filleul_id'   => $candidat_id,
                        ':code_utilise' => $code_promo,
                    ]);
                }
                // Si le code n'est pas trouvé, on continue sans erreur pour ne pas bloquer l'inscription.
            }

            // -- ÉTAPE 4: INSÉRER LA CANDIDATURE --
            $stmt_candidature = $pdo->prepare(
                "INSERT INTO candidature (candidat_id, session_id, date_depot, statut, disponibilites_particulieres, code_promo)
             VALUES (:candidat_id, :session_id, NOW(), 'Reçue', :disponibilites, :code_promo)"
            );
            $stmt_candidature->execute([
                ':candidat_id'    => $candidat_id,
                ':session_id'     => $session_id,
                ':disponibilites' => trim($_POST['availability']),
                ':code_promo'     => $code_promo,
            ]);
            $candidature_id = $pdo->lastInsertId();

            // -- ÉTAPE 5: GÉRER LES DOCUMENTS --
            if (! is_dir(UPLOAD_DIR)) {
                mkdir(UPLOAD_DIR, 0755, true);
            }
            handle_upload('student_photo', $candidature_id, 'Photo', $pdo);
            handle_upload('upload_documents', $candidature_id, 'Diplôme', $pdo); // Nom de champ générique, on suppose que c'est le diplôme
            handle_upload('upload_documents_CNI', $candidature_id, 'CNI', $pdo);
            // Note: l'acte de naissance n'est pas dans le form, mais vous pouvez l'ajouter
            // handle_upload('birthCertificate', $candidature_id, 'Acte de naissance', $pdo);
 $email_sent_successfully = false;
            try {
                $mail = new PHPMailer(true);
                $mail->isSMTP();
                $mail->Host       = SMTP_HOST;
                $mail->SMTPAuth   = true;
                $mail->Username   = SMTP_USERNAME;
                $mail->Password   = SMTP_PASSWORD;
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = SMTP_PORT;
                $mail->CharSet    = 'UTF-8';
                $mail->setFrom(SENDER_EMAIL, SENDER_NAME);
                $mail->addAddress(trim($_POST['student_email']), trim($_POST['first_name']) . ' ' . trim($_POST['last_name']));
                $mail->addReplyTo(SENDER_EMAIL, SENDER_NAME);
                $mail->isHTML(true);
                $mail->Subject = 'Confirmation de votre pré-inscription au CFP-MD';

                $mail->Body    = "<div style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'><h2 style='color: #12368C;'>Bonjour " . htmlspecialchars(trim($_POST['first_name'])) . ",</h2><p>Nous vous remercions pour votre pré-inscription au <strong>Centre de Formation Professionnelle des Metiers Digital (CFP-MD)</strong>.</p><p>Votre candidature pour la formation en <strong>" . htmlspecialchars($formation_intitule) . "</strong> a bien été reçue et est en cours de traitement.</p><p>Nous examinerons votre dossier et nous vous recontacterons pour les prochaines étapes.</p><hr style='border: 0; border-top: 1px solid #eee; margin: 20px 0;'><p> <br> utlisez votre adresse email" . htmlspecialchars(trim($_POST['student_email'])) . ", votre numero de passe " . htmlspecialchars(trim($_POST['password'])) . " pour vous connecter. <br><strong>Votre code de parrainage personnel est :</strong></p><p style='background-color: #f2f2f2; border: 1px dashed #ccc; padding: 10px; text-align: center; font-size: 1.5em; font-weight: bold; color: #12368C;'>" . htmlspecialchars($code_parrainage) . "</p><p>Partagez ce code avec vos amis pour bénéficier d'avantages exclusifs !</p><br><p>Cordialement,<br><strong>L'équipe des admissions du CFP-MD</strong></p></div>";
                $mail->AltBody = "Bonjour " . htmlspecialchars(trim($_POST['first_name'])) . ",\n\nVotre pré-inscription au CFP-MD pour la formation en " . htmlspecialchars($formation_intitule) . " a bien été reçue. Votre code de parrainage est : " . htmlspecialchars($code_parrainage) . ".\n\nCordialement,\nL'équipe des admissions.";
                $mail->send();
                $email_sent_successfully = true;
            } catch (Exception $e) {
                // L'email n'a pas été envoyé, mais l'inscription est OK. On log l'erreur pour l'admin.
                error_log("PHPMailer Error: {$mail->ErrorInfo}");
            }

            // -- ÉTAPE 6: VALIDER LA TRANSACTION --
            $pdo->commit();
            $success_message = "Félicitations ! Votre pré-inscription a été soumise avec succès. Nous vous contacterons bientôt. Votre code de parrainage est : " . $code_parrainage;
            if ($email_sent_successfully) {
                $success_message .= " Un e-mail de confirmation a été envoyé à " . htmlspecialchars(trim($_POST['student_email'])) . ".";
            } else {
                $success_message .= " Notez que l'envoi de l'e-mail de confirmation a échoué. Veuillez nous contacter si vous avez des questions.";
            }
            // infos de connexion
            $success_message .= " Utilisez votre adresse e-mail " . htmlspecialchars(trim($_POST['student_email'])) . ", votre numéro de téléphone " . htmlspecialchars(trim($_POST['student_mobile_no'])) . " pour vous connecter.";
            // -- ÉTAPE 7: REDIRIGER L'UTILISATEUR --
            // Afficher un lien pour rediriger l'utilisateur vers la page de connexion
            
          // ... après $pdo->commit();

// 1. Échapper les données utilisateur en premier
$safe_email = htmlspecialchars(trim($_POST['student_email']), ENT_QUOTES, 'UTF-8');
$safe_phone = htmlspecialchars(trim($_POST['student_mobile_no']), ENT_QUOTES, 'UTF-8');
$safe_code_parrainage = htmlspecialchars($code_parrainage, ENT_QUOTES, 'UTF-8');

// 2. Construire le message SANS échapper la chaîne globale
$success_message = "Félicitations ! Votre pré-inscription a été soumise avec succès. Nous vous contacterons bientôt. Votre code de parrainage est : <<" . $safe_code_parrainage . ">>";

if ($email_sent_successfully) {
    $success_message .= ".         Un e-mail de confirmation a été envoyé à " . $safe_email . ".";
} else {
    $success_message .= ".         Notez que l'envoi de l'e-mail de confirmation a échoué. Veuillez nous contacter si vous avez des questions.";
} 

$success_message .= ".         Utilisez votre adresse e-mail " . $safe_email . " et votre mot de passe pour vous connecter:" . $password;

// 3. Ajouter le lien (qui est du HTML sûr, car il ne vient pas de l'utilisateur)
$success_message .= "Rendevez-vous sur la page de connexion pour accéder à votre compte.";
        
        } catch (PDOException $e) {
            if ($pdo && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
                                          // Gérer les erreurs de duplicata de manière conviviale
            if ($e->getCode() == 23000) { // Code d'erreur SQL pour contrainte d'unicité violée
                $error_message = "Une erreur est survenue : l'adresse email que vous avez fournie est déjà utilisée dans notre système. Veuillez utiliser une autre adresse email ou vous connecter si vous avez déjà un compte.";
            } else {
                $error_message = "Une erreur est survenue lors de la soumission de votre formulaire. Veuillez réessayer. Erreur : " . $e->getMessage();
            }
        } catch (Exception $e) {
            if ($pdo && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $error_message = "Une erreur est survenue : " . $e->getMessage();
        } finally {
            $pdo = null;
        }
    }
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire de Pré-inscription | CFP-MD</title>

    <!-- CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #12368C;
            --primary-dark: #0d2c5a;
            --secondary-color: #6c757d;
            --accent-color: #ff6b35;
            --light-bg: #f8fafc;
            --form-bg: #ffffff;
            --text-color: #0d2c4e;
            --border-color: #dee2e6;
              --primary: #3498db;
            --secondary: #2ecc71;
            --dark: #2c3e50;
            --light: #ecf0f1;
            --danger: #e74c3c;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-bg);
            color: var(--text-color);
        }

        .main-container {
            padding: 3rem 0 5rem;
        }

        /* Titres */
        .page-title {
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .page-subtitle {
            color: var(--secondary-color);
            max-width: 700px;
            margin: 0 auto;
        }

        /* Barre de progression */
        #progressBar {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin: 3rem 0;
        }

        #progressBar::before {
            content: '';
            position: absolute;
            top: 25px;
            left: 0;
            right: 0;
            height: 4px;
            background-color: #e9ecef;
            z-index: 0;
        }

        #progress-line {
            position: absolute;
            top: 25px;
            left: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--primary-dark));
            width: 0%;
            transition: width 0.4s ease;
            z-index: 1;
        }

        .progress-step {
            text-align: center;
            position: relative;
            z-index: 2;
            flex: 1;
        }

        .progress-step .step-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: #e9ecef;
            border: 3px solid #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin: 0 auto 0.5rem;
            transition: all 0.4s ease;
        }

        .progress-step .step-label {
            font-weight: 500;
            color: var(--secondary-color);
            transition: color 0.4s ease;
        }

        .progress-step.active .step-icon {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border-color: white;
            color: white;
            transform: scale(1.1);
            box-shadow: 0 4px 10px rgba(18, 54, 140, 0.3);
        }

        .progress-step.active .step-label {
            color: var(--primary-color);
            font-weight: 600;
        }

        .progress-step.completed .step-icon {
            background-color: #28a745;
            border-color: #28a745;
            color: white;
        }

        /* Carte du formulaire */
        .form-card {
            background-color: var(--form-bg);
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin-bottom: 3rem;
        }

        .form-step {
            display: none;
            padding: 2.5rem;
            animation: fadeIn 0.5s ease;
        }

        .form-step.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid rgba(18, 54, 140, 0.1);
        }

        /* Champs de formulaire */
        .form-label {
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .required-star {
            color: #dc3545;
            font-weight: bold;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            padding: 0.8rem 1rem;
            border: 1px solid var(--border-color);
            transition: all 0.3s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(18, 54, 140, 0.15);
        }

        .custom-file-label {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Boutons */
        .form-navigation {
            display: flex;
            justify-content: space-between;
            margin-top: 2.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border-color);
        }

        .btn-form {
            padding: 0.8rem 2rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s;
        }

        .btn-previous {
            background-color: #e9ecef;
            color: var(--secondary-color);
        }

        .btn-previous:hover {
            background-color: #d1d7dd;
        }

        .btn-next,
        .btn-submit {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            border: none;
        }

        .btn-next:hover,
        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(18, 54, 140, 0.3);
        }

        /* Alertes et messages */
        .form-alert {
            border-left: 4px solid var(--primary-color);
            background-color: rgba(18, 54, 140, 0.05);
        }

        .text-danger {
            color: #dc3545 !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-container {
                padding: 2rem 0;
            }

            .form-step {
                padding: 1.5rem;
            }

            .progress-step .step-icon {
                width: 40px;
                height: 40px;
                font-size: 0.9rem;
            }

            .progress-step .step-label {
                font-size: 0.8rem;
            }
        }
    </style>
</head>

<body>

    <?php include 'header.php'?>

    <div style="margin-top: 5%;" class="container main-container">

        <div class="container px-md-0 main-container animate__animated animate__fadeIn">
            <h3 class="main-heading2 mt-0">Remplir le formulaire d'inscription en ligne</h3>

            <h4 style="margin-bottom: 0.5rem; font-weight: bold; line-height: 1.2; font-size: 1.5rem; color: rgb(18, 54, 140); margin-top: 15px !important;">
                <b style="color: rgb(0, 0, 0); font-size: 14px;">
                    <span style="font-size:13.5pt; color:#12368C;">PRÉ-INSCRIPTION</span>
                </b>
                <font face="Times New Roman">
                    <span style="font-size: 18px;">&nbsp;EN LIGNE</span>
                </font>
            </h4>

            <h2 style="line-height: 1.4; margin-top: 0px; margin-bottom: 0.75em;">
                <p style="text-align: justify; margin-bottom: 1rem; color: rgb(33, 37, 41); font-size: 16px; letter-spacing: normal;">
                    <font face="Times New Roman">
                        <span style="font-size: 18px;">Merci d'avoir choisi le</span>
                        <b><span style="color: rgb(95, 99, 104); font-size: 18px;">CFP</span><span style="color: rgb(77, 81, 86); font-size: 18px;">-</span></b>
                        <span style="color: rgb(95, 99, 104); font-size: 18px;"><b>DM</b>, le choix de l'excellence</span>
                        <span style="font-size: 18px;">. Veuillez remplir ce formulaire afin de présenter une demande d'admission parmi l'ensemble de nos programmes de formation.&nbsp;</span>
                    </font>
                </p>
            </h2>

            <h6 style="font-family: 'Source Sans 3', sans-serif; line-height: 3rem; color: rgb(0, 0, 0); margin: 0px 0px 15px; font-size: 2.6rem; letter-spacing: normal;">
                <table border="0" cellpadding="5" cellspacing="0" width="100%" style="text-align: justify; border-color: rgb(128, 128, 0); font-family: 'Times New Roman';">
                    <tbody>
                        <tr>
                            <td class="TD" style="font-size: 10pt;">
                                <b><span style="font-size: 18px;">Astérisque</span></b>
                                <font color="#FF0000" size="3"><span style="font-size: 18px;">*</span></font>
                                <span style="font-size: 18px;">&nbsp;: les champs identifiés d'un astérisque rouge (</span>
                                <font color="#FF0000"><span style="font-size: 18px;">*</span></font>
                                <span style="font-size: 18px;">) doivent être obligatoirement remplis.</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </h6>
            <!-- En-tête -->
            <div class="text-center mb-4">
                <h1 class="page-title">Pré-inscription en ligne</h1>
                <p class="page-subtitle">Merci d'avoir choisi le CFP-MD, le choix de l'excellence. Remplissez ce formulaire pour présenter votre demande d'admission.</p>
            </div>

            <div class="row">
                <div class="col-lg-10 mx-auto">

                    <!-- Affichage des messages de succès ou d'erreur -->
                    <?php if (! empty($success_message)): ?>
                        <div class="alert alert-success text-center" role="alert">
                            <h4 class="alert-heading">Opération réussie !</h4>
                            <p><?php echo htmlspecialchars($success_message, ENT_QUOTES, 'UTF-8');?></p>
                            <hr>
                            <p class="mb-0">Vous pouvez maintenant fermer cette page.</p>
                        </div>
                    <?php endif; ?>
<?php if (! empty($error_message)): ?>
                        <div class="alert alert-danger text-center" role="alert">
                            <h4 class="alert-heading">Erreur !</h4>
                            <p><?php echo htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8');?></p>
                        </div>
                    <?php endif; ?>

                    <?php if (empty($success_message)): // N'afficher le formulaire que s'il n'a pas été soumis avec succès 
                        ?>
	                        <!-- Barre de progression -->
	                        <div id="progressBar">
	                            <div id="progress-line"></div>
	                            <div class="progress-step active" data-step="1">
	                                <div class="step-icon">1</div>
	                                <div class="step-label">Formation</div>
	                            </div>
	                            <div class="progress-step" data-step="2">
	                                <div class="step-icon">2</div>
	                                <div class="step-label">Candidat</div>
	                            </div>
	                            <div class="progress-step" data-step="3">
	                                <div class="step-icon">3</div>
	                                <div class="step-label">Académique</div>
	                            </div>
	                            <div class="progress-step" data-step="4">
	                                <div class="step-icon">4</div>
	                                <div class="step-label">Tuteur</div>
	                            </div>
	                            <div class="progress-step" data-step="5">
	                                <div class="step-icon"><i class="fas fa-file-alt"></i></div>
	                                <div class="step-label">Documents</div>
	                            </div>
	                        </div>

	                        <!-- Formulaire multi-étapes -->
	                        <div class="form-card">
	                            <form id="registrationForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" enctype="multipart/form-data">

	                                <!-- Étape 1: Détails de la formation -->
	                                <div class="form-step active" id="step1">
	                                    <h3 class="form-section-title"><i class="fas fa-graduation-cap me-2"></i>Choix de formation</h3>
	                                    <div class="row">
	                                        <div class="col-md-6 mb-3">
	                                            <label for="domain" class="form-label">Domaine de formation <span class="required-star">*</span></label>
	                                            <select class="form-select" id="domain" name="section" required>
	                                                <option value="" selected disabled>Sélectionner...</option>
	                                                <option value="developpement">Développement Web et Mobile</option>
	                                                <option value="ia">Intelligence Artificielle</option>
	                                                <option value="infographie">Infographie Numérique</option>
	                                                <option value="sql">Microsoft SQL Server</option>
	                                                <option value="cybersecurite">Cyber Sécurité</option>
	                                                <option value="marketing">Marketing Digital</option>
	                                            </select>
	                                        </div>
	                                        <div class="col-md-6 mb-3">
	                                            <label for="method" class="form-label">Modalité <span class="required-star">*</span></label>
	                                            <select class="form-select" id="method" name="method" required>
	                                                <option value="" selected disabled>Sélectionner...</option>
	                                                <option value="presentiel">Présentiel</option>
	                                                <option value="distanciel">Distanciel</option>
	                                                <option value="hybride">Hybride</option>
	                                            </select>
	                                        </div>
	                                    </div>
	                                    <div class="row">
	                                        <div class="col-md-6 mb-3">
	                                            <label for="schedule" class="form-label">Horaire <span class="required-star">*</span></label>
	                                            <select class="form-select" id="schedule" name="schedule" required>
	                                                <option value="" selected disabled>Sélectionner...</option>
	                                                <option value="matin">Matin</option>
	                                                <option value="aprem">Après-midi</option>
	                                                <option value="soir">Soir</option>
	                                                <option value="weekend">Week-end</option>
	                                                <option value="flexible">Flexible</option>
	                                            </select>
	                                        </div>
	                                        <div class="col-md-6 mb-3">
	                                            <label for="availability" class="form-label">Disponibilités particulières</label>
	                                            <textarea class="form-control" id="availability" name="availability" rows="2" placeholder="Précisez vos contraintes horaires si nécessaire"></textarea>
	                                        </div>
	                                    </div>
	                                    <div class="form-navigation">
	                                        <span></span> <!-- Pour l'alignement -->
	                                        <button type="button" class="btn btn-form text-white btn-next">Suivant <i class="fas fa-arrow-right ms-2"></i></button>
	                                    </div>
	                                </div>

	                                <!-- Étape 2: Informations personnelles -->
	                                <div class="form-step" id="step2">
	                                    <h3 class="form-section-title"><i class="fas fa-user-graduate me-2"></i>Informations personnelles</h3>
	                                    <div class="row">
	                                        <div class="col-md-4 mb-3">
	                                            <label for="firstName" class="form-label">Prénom <span class="required-star">*</span></label>
	                                            <input type="text" class="form-control" id="firstName" name="first_name" required>
	                                        </div>
	                                        <div class="col-md-4 mb-3">
	                                            <label for="lastName" class="form-label">Nom <span class="required-star">*</span></label>
	                                            <input type="text" class="form-control" id="lastName" name="last_name" required>
	                                        </div>
	                                        <div class="col-md-4 mb-3">
	                                            <label for="gender" class="form-label">Sexe <span class="required-star">*</span></label>
	                                            <select class="form-select" id="gender" name="gender" required>
	                                                <option value="" selected disabled>Sélectionner...</option>
	                                                <option value="male">Masculin</option>
	                                                <option value="female">Féminin</option>
	                                            </select>
	                                        </div>
	                                    </div>
	                                    <div class="row">
	                                        <div class="col-md-4 mb-3">
	                                            <label for="birthdate" class="form-label">Date de naissance <span class="required-star">*</span></label>
	                                            <input type="date" class="form-control" id="birthdate" name="birthday" required>
	                                        </div>
	                                        <div class="col-md-4 mb-3">
	                                            <label for="birthplace" class="form-label">Lieu de naissance <span class="required-star">*</span></label>
	                                            <input type="text" class="form-control" id="birthplace" name="custom_fields[student][1]" required>
	                                        </div>
	                                        <div class="col-md-4 mb-3">
	                                            <label for="region" class="form-label">Région <span class="required-star">*</span></label>
	                                            <select class="form-select" id="region" name="custom_fields[student][3]" required>
	                                                <option value="" selected disabled>Sélectionner...</option>
	                                                <option value="extreme_nord">Extrême-Nord</option>
	                                                <option value="nord">Nord</option>
	                                                <option value="adamaoua">Adamaoua</option>
	                                                <option value="est">Est</option>
	                                                <option value="centre">Centre</option>
	                                                <option value="sud">Sud</option>
	                                                <option value="littoral">Littoral</option>
	                                                <option value="ouest">Ouest</option>
	                                                <option value="nord_ouest">Nord-Ouest</option>
	                                                <option value="sud_ouest">Sud-Ouest</option>
	                                            </select>
	                                        </div>
	                                    </div>
	                                    <div class="row">
	                                        <div class="col-md-6 mb-3">
	                                            <label for="phone" class="form-label">Téléphone <span class="required-star">*</span></label>
	                                            <input type="tel" class="form-control" id="phone" name="student_mobile_no" required>
	                                        </div>
	                                        <div class="col-md-6 mb-3">
	                                            <label for="email" class="form-label">Email <span class="required-star">*</span></label>
	                                            <input type="email" class="form-control" id="email" name="student_email" required>
	                                        </div>
	                                    </div>

                                         <div class="form-row">
                                        <div class="form-group">
                                            <label for="password">Mot de passe <span class="required-star">*</span></label>
                                            <input type="password" id="password" name="password" class="form-control">
                                            <div class="password-strength">
                                                <div class="strength-bar" id="strength-bar"></div>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="password_confirm">Confirmer le mot de passe <span class="required-star">*</span></label>
                                            <input type="password" id="password_confirm" name="password_confirm" class="form-control">
                                        </div>
                                        </div>

	                                    <div class="row">
	                                        <div class="col-md-6 mb-3">
	                                            <label for="city" class="form-label">Ville <span class="required-star">*</span></label>
	                                            <input type="text" class="form-control" id="city" name="city" required>
	                                        </div>
	                                        <div class="col-md-6 mb-3">
	                                            <label for="country" class="form-label">Pays <span class="required-star">*</span></label>
	                                            <input type="text" class="form-control" id="country" name="state" value="Cameroun" required>
	                                        </div>
	                                    </div>
	                                    <div class="row">
	                                        <div class="col-md-6 mb-3">
	                                            <label for="neighborhood" class="form-label">Quartier</label>
	                                            <input type="text" class="form-control" id="neighborhood" name="neighborhood">
	                                        </div>
	                                        <div class="col-md-6 mb-3">
	                                            <label for="address" class="form-label">Adresse</label>
	                                            <textarea class="form-control" id="address" name="present_address" rows="1"></textarea>
	                                        </div>
	                                    </div>
	                                    <div class="form-navigation">
	                                        <button type="button" class="btn btn-form btn-previous"><i class="fas fa-arrow-left me-2"></i> Précédent</button>
	                                        <button type="button" class="btn btn-form text-white btn-next">Suivant <i class="fas fa-arrow-right ms-2"></i></button>
	                                    </div>
	                                </div>

	                                <!-- Étape 3: Situation académique/professionnelle -->
	                                <div class="form-step" id="step3">
	                                    <h3 class="form-section-title"><i class="fas fa-briefcase me-2"></i>Situation académique & professionnelle</h3>
	                                    <div class="row">
	                                        <div class="col-md-6 mb-3">
	                                            <label for="profession" class="form-label">Êtes-vous en activité professionnelle ? <span class="required-star">*</span></label>
	                                            <select class="form-select" id="profession" name="custom_fields[student][4]" required>
	                                                <option value="" selected disabled>Sélectionner...</option>
	                                                <option value="oui">Oui</option>
	                                                <option value="non">Non</option>
	                                            </select>
	                                        </div>
	                                        <div class="col-md-6 mb-3">
	                                            <label for="company" class="form-label">Entreprise (si applicable)</label>
	                                            <input type="text" class="form-control" id="company" name="custom_fields[student][5]">
	                                        </div>
	                                    </div>
	                                    <div class="row">
	                                        <div class="col-md-6 mb-3">
	                                            <label for="lastDiploma" class="form-label">Dernier diplôme <span class="required-star">*</span></label>
	                                            <select class="form-select" id="lastDiploma" name="custom_fields[student][6]" required>
	                                                <option value="" selected disabled>Sélectionner...</option>
	                                                <option value="BACC">BACC</option>
	                                                <option value="GCE/AL">GCE/AL</option>
	                                                <option value="PROBATOIRE">PROBATOIRE</option>
	                                                <option value="BEPC">BEPC</option>
	                                                <option value="BACHELOR DEGREE">BACHELOR DEGREE</option>
	                                                <option value="CEP">CEP</option>
	                                                <option value="LICENCE">LICENCE</option>
	                                                <option value="BTS">BTS</option>
	                                                <option value="HND">HND</option>
	                                                <option value="AUTRE">AUTRE</option>
	                                            </select>
	                                        </div>
	                                        <div class="col-md-6 mb-3">
	                                            <label for="diplomaSeries" class="form-label">Série du diplôme <span class="required-star">*</span></label>
	                                            <input type="text" class="form-control" id="diplomaSeries" name="custom_fields[student][9]" required>
	                                        </div>
	                                    </div>
	                                    <div class="row">
	                                        <div class="col-md-4 mb-3">
	                                            <label for="diplomaDate" class="form-label">Date d'obtention <span class="required-star">*</span></label>
	                                            <input type="date" class="form-control" id="diplomaDate" name="custom_fields[student][7]" required>
	                                        </div>
	                                        <div class="col-md-4 mb-3">
	                                            <label for="diplomaMention" class="form-label">Mention <span class="required-star">*</span></label>
	                                            <select class="form-select" id="diplomaMention" name="custom_fields[student][8]" required>
	                                                <option value="" selected disabled>Sélectionner...</option>
	                                                <option value="Passable">Passable</option>
	                                                <option value="Assez Bien">Assez Bien</option>
	                                                <option value="Bien">Bien</option>
	                                                <option value="Très bien">Très bien</option>
	                                                <option value="Excellent">Excellent</option>
	                                            </select>
	                                        </div>
	                                        <div class="col-md-4 mb-3">
	                                            <label for="diplomaSchool" class="form-label">École/Université</label>
	                                            <input type="text" class="form-control" id="diplomaSchool" name="custom_fields[student][10]">
	                                        </div>
	                                    </div>
	                                    <div class="form-navigation">
	                                        <button type="button" class="btn btn-form btn-previous"><i class="fas fa-arrow-left me-2"></i> Précédent</button>
	                                        <button type="button" class="btn btn-form text-white btn-next">Suivant <i class="fas fa-arrow-right ms-2"></i></button>
	                                    </div>
	                                </div>

	                                <!-- Étape 4: Informations du tuteur -->
	                                <div class="form-step" id="step4">
	                                    <h3 class="form-section-title"><i class="fas fa-user-tie me-2"></i>Informations du tuteur</h3>
	                                    <div class="row">
	                                        <div class="col-md-6 mb-3">
	                                            <label for="fatherName" class="form-label">Nom du père</label>
	                                            <input type="text" class="form-control" id="fatherName" name="father_name">
	                                        </div>
	                                        <div class="col-md-6 mb-3">
	                                            <label for="motherName" class="form-label">Nom de la mère</label>
	                                            <input type="text" class="form-control" id="motherName" name="mother_name">
	                                        </div>
	                                    </div>
	                                    <div class="alert alert-info form-alert mb-4">
	                                        <i class="fas fa-info-circle me-2"></i> Renseignez les informations de la personne à contacter en cas d'urgence.
	                                    </div>
	                                    <div class="row">
	                                        <div class="col-md-6 mb-3">
	                                            <label for="guardianName" class="form-label">Nom complet du tuteur <span class="required-star">*</span></label>
	                                            <input type="text" class="form-control" id="guardianName" name="guardian_name" required>
	                                        </div>
	                                        <div class="col-md-6 mb-3">
	                                            <label for="guardianRelation" class="form-label">Relation <span class="required-star">*</span></label>
	                                            <input type="text" class="form-control" id="guardianRelation" name="guardian_relation" placeholder="Père, mère, oncle, ..." required>
	                                        </div>
	                                    </div>
	                                    <div class="row">
	                                        <div class="col-md-6 mb-3">
	                                            <label for="guardianOccupation" class="form-label">Profession</label>
	                                            <input type="text" class="form-control" id="guardianOccupation" name="guardian_occupation">
	                                        </div>
	                                        <div class="col-md-6 mb-3">
	                                            <label for="guardianPhone" class="form-label">Téléphone <span class="required-star">*</span></label>
	                                            <input type="tel" class="form-control" id="guardianPhone" name="guardian_mobile_no" required>
	                                        </div>
	                                    </div>
	                                    <div class="row">
	                                        <div class="col-md-6 mb-3">
	                                            <label for="guardianEmail" class="form-label">Email</label>
	                                            <input type="email" class="form-control" id="guardianEmail" name="guardian_email">
	                                        </div>
	                                    </div>
	                                    <div class="form-navigation">
	                                        <button type="button" class="btn btn-form btn-previous"><i class="fas fa-arrow-left me-2"></i> Précédent</button>
	                                        <button type="button" class="btn btn-form text-white btn-next">Suivant <i class="fas fa-arrow-right ms-2"></i></button>
	                                    </div>
	                                </div>

	                                <!-- Étape 5: Documents à fournir -->
	                                <div class="form-step" id="step5">
	                                    <h3 class="form-section-title"><i class="fas fa-file-upload me-2"></i>Documents à fournir</h3>
	                                    <div class="alert alert-warning form-alert mb-4">
	                                        <p class="mb-0">Formats autorisés : PDF, JPG, PNG. Taille max : 2MB par fichier.</p>
	                                    </div>
	                                    <div class="row">
	                                        <div class="col-md-6 mb-3">
	                                            <label for="photo" class="form-label">Photo d'identité (4x4) <span class="required-star">*</span></label>
	                                            <input type="file" class="form-control" id="photo" name="student_photo" accept="image/*" required>
	                                        </div>
	                                        <div class="col-md-6 mb-3">
	                                            <label for="diplomaCopy" class="form-label">Copie du dernier diplôme <span class="required-star">*</span></label>
	                                            <input type="file" class="form-control" id="diplomaCopy" name="upload_documents" accept=".pdf,.jpg,.jpeg,.png" required>
	                                        </div>
	                                    </div>
	                                    <div class="row">
	                                        <div class="col-md-6 mb-3">
	                                            <label for="idCard" class="form-label">Copie CNI / Passeport <span class="required-star">*</span></label>
	                                            <input type="file" class="form-control" id="idCard" name="upload_documents_CNI" accept=".pdf,.jpg,.jpeg,.png" required>
	                                        </div>
	                                    </div>
	                                    <div class="card my-4">
	                                        <div class="card-body">
	                                            <h5 class="card-title"><i class="fas fa-tag me-2"></i>Parrainage (optionnel)</h5>
	                                            <p class="card-text">Si un ancien ou actuel étudiant vous a recommandé, entrez son code de parrainage ici.</p>
	                                            <input type="text" class="form-control" id="promoCode" name="promo_code" placeholder="Entrez le code de parrainage">
	                                        </div>
	                                    </div>
	                                    <div class="form-check mb-4">
	                                        <input class="form-check-input" type="checkbox" id="terms" required>
	                                        <label class="form-check-label" for="terms">
	                                            Je certifie que les informations fournies sont exactes et j'accepte les <a href="#" target="_blank">conditions d'admission</a>. <span class="required-star">*</span>
	                                        </label>
	                                    </div>
	                                    <div class="form-navigation">
	                                        <button type="button" class="btn btn-form btn-previous"><i class="fas fa-arrow-left me-2"></i> Précédent</button>
	                                        <button type="submit" class="btn btn-form text-white btn-submit"><i class="fas fa-paper-plane me-2"></i> Soumettre mon inscription</button>
	                                    </div>
	                                </div>
	                            </form>
	                        </div>
	                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Scripts -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Ne pas exécuter le script du formulaire si le formulaire n'est pas affiché
                const registrationForm = document.getElementById('registrationForm');
                if (!registrationForm) return;

                const formSteps = document.querySelectorAll('.form-step');
                const progressSteps = document.querySelectorAll('.progress-step');
                const progressLine = document.getElementById('progress-line');
                let currentStep = 0;

                function showStep(stepIndex) {
                    formSteps.forEach((step, index) => {
                        step.classList.toggle('active', index === stepIndex);
                    });

                    progressSteps.forEach((step, index) => {
                        if (index < stepIndex) {
                            step.classList.add('completed');
                            step.classList.add('active');
                        } else if (index === stepIndex) {
                            step.classList.add('active');
                            step.classList.remove('completed');
                        } else {
                            step.classList.remove('active');
                            step.classList.remove('completed');
                        }
                    });

                    const progressPercent = (stepIndex / (formSteps.length - 1)) * 100;
                    progressLine.style.width = `${progressPercent}%`;

                    currentStep = stepIndex;
                    window.scrollTo(0, 0); // Remonter en haut de la page à chaque étape
                }

                function validateStep(stepIndex) {
                    const currentFormStep = formSteps[stepIndex];
                    const requiredFields = currentFormStep.querySelectorAll('[required]');
                    let isValid = true;

                    requiredFields.forEach(field => {
                        // Pour les checkboxes
                        if (field.type === 'checkbox') {
                            if (!field.checked) {
                                isValid = false;
                                field.classList.add('is-invalid');
                            } else {
                                field.classList.remove('is-invalid');
                            }
                        }
                        // Pour les autres champs
                        else if (!field.value.trim()) {
                            field.classList.add('is-invalid');
                            isValid = false;
                        } else {
                            field.classList.remove('is-invalid');
                            field.classList.add('is-valid');
                        }
                    });

                    // if (!isValid) {
                    //     // Alerter l'utilisateur et focus sur le premier champ invalide
                    //     const firstInvalidField = currentFormStep.querySelector('.is-invalid');
                    //     if (firstInvalidField) {
                    //         firstInvalidField.focus();
                    //         alert('Veuillez remplir tous les champs obligatoires (*) avant de continuer.');
                    //     }
                    // }
                    return isValid;
                }

                document.querySelectorAll('.btn-next').forEach(button => {
                    button.addEventListener('click', function() {
                        if (validateStep(currentStep)) {
                            showStep(currentStep + 1);
                        }
                    });
                });

                document.querySelectorAll('.btn-previous').forEach(button => {
                    button.addEventListener('click', function() {
                        showStep(currentStep - 1);
                    });
                });

                registrationForm.addEventListener('submit', function(e) {
                    if (!validateStep(currentStep)) {
                        e.preventDefault(); // Empêcher la soumission si la dernière étape n'est pas valide
                    }
                });

                showStep(0);
            });
                    document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('strength-bar');
            let strength = 0;
            
            if (password.length > 0) strength += 1;
            if (password.length >= 8) strength += 1;
            if (/[A-Z]/.test(password)) strength += 1;
            if (/[0-9]/.test(password)) strength += 1;
            if (/[^A-Za-z0-9]/.test(password)) strength += 1;
            
            // Mise à jour de la barre
            const width = strength * 20;
            strengthBar.style.width = width + '%';
            
            // Changement de couleur
            if (strength <= 1) {
                strengthBar.style.backgroundColor = 'var(--danger)';
            } else if (strength <= 3) {
                strengthBar.style.backgroundColor = '#f39c12';
            } else {
                strengthBar.style.backgroundColor = 'var(--secondary)';
            }
        });
        </script>

</body>

</html>