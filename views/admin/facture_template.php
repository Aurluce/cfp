<?php
session_start();
require_once '../config/db.php';
if (!isset($_SESSION['user_id'])) { exit("Accès non autorisé."); }
if (!isset($_GET['id'])) { exit("Aucune facture spécifiée."); }

$facture_id = $_GET['id'];
$stmt = $pdo->prepare("
    SELECT fact.*, c.nom as client_nom, c.prenom as client_prenom, c.adresse as client_adresse, c.email as client_email, c.telephone as client_telephone,
           f.intitule as formation_intitule, sf.code_session, sf.date_debut, sf.date_fin
    FROM facture fact
    JOIN candidat c ON fact.candidat_id = c.id
    JOIN session_formation sf ON fact.session_id = sf.id
    JOIN formation f ON sf.formation_id = f.id
    WHERE fact.id = ?
");
$stmt->execute([$facture_id]);
$facture = $stmt->fetch();
if (!$facture) { exit("Facture non trouvée."); }

$centre_nom = "CFP-MD";
$centre_adresse = "immeuble POLYPHARMA, Djemoun";
$centre_logo_url = "../../assets/img/logo_blue.png";
$centre_telephone = "(+237) 694 244 970";
$centre_email = "formationproc@gmail.com";

function e($string) { return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture <?= e($facture['numero']) ?> - <?= e($centre_nom) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        @page {
            size: A5;
            margin: 0;
        }
        body {
            -webkit-print-color-adjust: exact;
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: #f9fafb;
            margin: 0;
            padding: 10px;
        }
        .invoice-container {
            width: 148mm;
            min-height: 210mm;
            margin: 0 auto;
            padding: 15mm;
            background: white;
            position: relative;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        .header-accent {
            height: 4px;
            background: linear-gradient(90deg, #4f46e5 0%, #10b981 100%);
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
        }
        .section-title {
            color: #111827;
            font-size: 0.95rem;
            font-weight: 600;
            margin-bottom: 8px;
            position: relative;
            padding-bottom: 6px;
        }
        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 30px;
            height: 2px;
            background: #4f46e5;
        }
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
        }
        .invoice-table thead th {
            background: #4f46e5;
            color: white;
            padding: 6px 10px;
            text-align: left;
            font-weight: 500;
        }
        .invoice-table tbody td {
            padding: 8px 10px;
            border-bottom: 1px solid #e5e7eb;
        }
        .total-row {
            font-weight: 600;
            background-color: #f3f4f6;
        }
        .balance-due {
            background-color: #fee2e2;
            color: #b91c1c;
            font-weight: 700;
        }
        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #e5e7eb;
            font-size: 0.75rem;
            color: #6b7280;
        }
        @media print {
            body {
                background: none;
                padding: 0;
            }
            .invoice-container {
                box-shadow: none;
                margin: 0;
                padding: 15mm;
                width: 148mm;
                min-height: 210mm;
            }
            .no-print {
                display: none !important;
            }
        }
        .action-buttons {
            position: fixed;
            bottom: 15px;
            right: 15px;
            display: flex;
            gap: 8px;
        }
        .action-btn {
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .print-btn {
            background: #4f46e5;
            color: white;
        }
        .print-btn:hover {
            background: #4338ca;
        }
        .pdf-btn {
            background: #ef4444;
            color: white;
        }
        .pdf-btn:hover {
            background: #dc2626;
        }
        .text-xs {
            font-size: 0.75rem;
        }
        .text-sm {
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
<div class="invoice-container" id="invoice-content">
    <div class="header-accent"></div>
    
    <!-- En-tête compact -->
    <div class="flex justify-between items-start mb-6">
        <div class="w-1/4">
            <img src="<?= e($centre_logo_url) ?>" alt="Logo <?= e($centre_nom) ?>" class="h-12 object-contain">
        </div>
        <div class="text-right">
            <h1 class="text-xl font-bold text-gray-800">RECU</h1>
            <div class="text-xs text-gray-600 mb-1">N° <?= e($facture['numero']) ?></div>
            <div class="text-xs text-gray-500">
                <div>Date: <?= date('d/m/Y', strtotime($facture['date_emission'])) ?></div>
                <div>Échéance: <?= date('d/m/Y', strtotime($facture['date_echeance'])) ?></div>
            </div>
        </div>
    </div>
    
    <!-- Informations client et centre -->
    <div class="grid grid-cols-2 gap-4 mb-6">
        <div>
            <h2 class="section-title">Client</h2>
            <div class="text-xs space-y-1">
                <div class="font-medium"><?= e($facture['client_prenom'] . ' ' . $facture['client_nom']) ?></div>
                <div class="text-gray-600"><?= e($facture['client_adresse']) ?></div>
                <div class="text-gray-600"><?= e($facture['client_email']) ?></div>
                <div class="text-gray-600"><?= e($facture['client_telephone']) ?></div>
            </div>
        </div>
        <div>
            <h2 class="section-title"><?= e($centre_nom) ?></h2>
            <div class="text-xs space-y-1">
                <div class="text-gray-600"><?= e($centre_adresse) ?></div>
                <div class="text-gray-600"><?= e($centre_telephone) ?></div>
                <div class="text-gray-600"><?= e($centre_email) ?></div>
            </div>
        </div>
    </div>
    
    <!-- Détails de la facture -->
    <h2 class="section-title">Détails</h2>
    <table class="invoice-table mb-6">
        <thead>
            <tr>
                <th class="text-sm">Description</th>
                <th class="text-sm text-right">Montant</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <div class="font-medium text-sm"><?= e($facture['formation_intitule']) ?></div>
                    <div class="text-xs text-gray-500">
                        Session <?= e($facture['code_session']) ?><br>
                        Du <?= date('d/m/Y', strtotime($facture['date_debut'])) ?> au <?= date('d/m/Y', strtotime($facture['date_fin'])) ?>
                    </div>
                </td>
                <td class="text-right font-medium text-sm"><?= number_format($facture['montant_total'], 0, ',', ' ') ?> FCFA</td>
            </tr>
        </tbody>
    </table>
    
    <!-- Totaux -->
    <div class="ml-auto w-2/3">
        <table class="w-full text-sm">
            <tr class="total-row">
                <td class="p-2">Total:</td>
                <td class="p-2 text-right"><?= number_format($facture['montant_total'], 0, ',', ' ') ?> FCFA</td>
            </tr>
            <tr class="total-row">
                <td class="p-2">Montant payé:</td>
                <td class="p-2 text-right text-green-600">- <?= number_format($facture['montant_paye'], 0, ',', ' ') ?> FCFA</td>
            </tr>
            <tr class="balance-due">
                <td class="p-2">Solde à payer:</td>
                <td class="p-2 text-right"><?= number_format($facture['montant_total'] - $facture['montant_paye'], 0, ',', ' ') ?> FCFA</td>
            </tr>
        </table>
    </div>
    
    <!-- Notes et conditions -->
    <div class="mt-8">
        <h2 class="section-title">Conditions</h2>
        <div class="text-xs text-gray-600 space-y-1">
            <p>Paiement sous <?= ceil((strtotime($facture['date_echeance']) - time()) / (60 * 60 * 24)) ?> jours</p>
            <p>Chèques à l'ordre de <strong><?= e($centre_nom) ?></strong></p>
        </div>
    </div>
    
    <!-- Pied de page -->
    <div class="footer">
        <div class="flex justify-between items-center text-xs">
            <div class="text-gray-500">
                Généré le <?= date('d/m/Y à H:i') ?>
            </div>
            <div class="text-right">
                <div class="font-medium"><?= e($centre_nom) ?></div>
                <div>TVA non applicable</div>
            </div>
        </div>
    </div>
</div>

<!-- Boutons d'action -->
<div class="action-buttons no-print">
    <button onclick="window.print()" class="action-btn print-btn">
        <i class="fas fa-print text-xs"></i> Imprimer
    </button>
    <button id="download-pdf" class="action-btn pdf-btn">
        <i class="fas fa-file-pdf text-xs"></i> PDF
    </button>
</div>

<script>
    // Auto-impression avec délai pour permettre le chargement des styles
    setTimeout(() => {
        window.print();
    }, 500);

    // Génération du PDF
    document.getElementById('download-pdf').addEventListener('click', function() {
        const element = document.getElementById('invoice-content');
        const opt = {
            margin: 0,
            filename: 'facture_<?= e($facture['numero']) ?>.pdf',
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { 
                scale: 2, 
                logging: true, 
                useCORS: true,
                width: 148,
                height: 210,
                unit: 'mm'
            },
            jsPDF: { 
                unit: 'mm', 
                format: 'a5', 
                orientation: 'portrait',
                hotfixes: ["px_scaling"]
            }
        };

        // Afficher un indicateur de chargement
        const button = this;
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        button.disabled = true;

        // Générer le PDF
        html2pdf().set(opt).from(element).save().then(() => {
            button.innerHTML = originalText;
            button.disabled = false;
        });
    });
</script>
</body>
</html>