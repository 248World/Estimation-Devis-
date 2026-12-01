<?php
/**
 * File: C:\xampp\htdocs\DevisSOS34\voir-devis.php
 * Description: Affiche l’aperçu d’un devis avec une barre latérale alignée sur devis-form.php.
 * Date: 26/05/2025
 * Modifications: Barre latérale mise à jour avec logo SOS et informations de contact complètes.
 */

// Démarrer la session
session_start();
require_once 'config/database.php';

// Vérifier si l’utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.html");
    exit();
}

// Récupérer l’ID du devis
$devis_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$devis_id) {
    header("Location: devis-liste.php");
    exit();
}

// Connexion à la base de données
$database = new Database();
$db = $database->getConnection();

// Fonction pour convertir un nombre en mots français
function numberToWordsFrench($number) {
    $units = ['', 'Un', 'Deux', 'Trois', 'Quatre', 'Cinq', 'Six', 'Sept', 'Huit', 'Neuf'];
    $teens = ['Dix', 'Onze', 'Douze', 'Treize', 'Quatorze', 'Quinze', 'Seize', 'Dix-sept', 'Dix-huit', 'Dix-neuf'];
    $tens = ['', '', 'Vingt', 'Trente', 'Quarante', 'Cinquante', 'Soixante', 'Soixante-dix', 'Quatre-vingt', 'Quatre-vingt-dix'];
    $thousands = ['', 'Mille', 'Million', 'Milliard'];

    $numberParts = explode('.', number_format($number, 2, '.', ''));
    $integerPart = (int)$numberParts[0];
    $decimalPart = isset($numberParts[1]) ? (int)$numberParts[1] : 0;

    $integerText = '';
    if ($integerPart === 0) {
        $integerText = 'Zéro';
    } else {
        $parts = [];
        $chunkCount = 0;

        while ($integerPart > 0) {
            $chunk = $integerPart % 1000;
            $integerPart = (int)($integerPart / 1000);
            if ($chunk === 0) {
                $chunkCount++;
                continue;
            }

            $chunkText = '';
            $hundreds = (int)($chunk / 100);
            $remainder = $chunk % 100;

            if ($hundreds > 0) {
                if ($hundreds === 1) {
                    $chunkText .= 'Cent';
                } else {
                    $chunkText .= $units[$hundreds] . ' Cent';
                }
                if ($remainder === 0 && $chunkCount === 0) {
                    $chunkText .= 's';
                }
            }

            if ($remainder > 0) {
                if ($chunkText !== '') $chunkText .= ' ';
                if ($remainder < 10) {
                    $chunkText .= $units[$remainder];
                } elseif ($remainder < 20) {
                    $chunkText .= $teens[$remainder - 10];
                } else {
                    $ten = (int)($remainder / 10);
                    $unit = $remainder % 10;
                    if ($ten === 7 || $ten === 9) {
                        $chunkText .= $tens[$ten - 1];
                        if ($unit > 0) {
                            $chunkText .= '-' . ($unit === 1 ? 'et-un' : $teens[$unit]);
                        }
                    } else {
                        $chunkText .= $tens[$ten];
                        if ($unit === 1 && $ten !== 8) {
                            $chunkText .= ' et Un';
                        } elseif ($unit > 0) {
                            $chunkText .= '-' . $units[$unit];
                        } elseif ($ten === 8 && $hundreds === 0 && $chunkCount === 0) {
                            $chunkText .= 's';
                        }
                    }
                }
            }

            if ($chunkText !== '') {
                if ($chunkCount > 0) {
                    $chunkText .= ' ' . $thousands[$chunkCount];
                    if ($chunkCount === 1 && $chunk > 1) {
                        $chunkText .= 's';
                    }
                }
                $parts[] = $chunkText;
            }
            $chunkCount++;
        }

        $integerText = implode(' ', array_reverse($parts));
        $integerText = ucfirst(trim($integerText));
    }

    $decimalText = '';
    if ($decimalPart > 0) {
        if ($decimalPart < 10) {
            $decimalText = $units[$decimalPart];
        } elseif ($decimalPart < 20) {
            $decimalText = $teens[$decimalPart - 10];
        } else {
            $ten = (int)($decimalPart / 10);
            $unit = $decimalPart % 10;
            if ($ten === 7 || $ten === 9) {
                $decimalText = $tens[$ten - 1];
                if ($unit > 0) {
                    $decimalText .= '-' . ($unit === 1 ? 'et-un' : $teens[$unit]);
                }
            } else {
                $decimalText = $tens[$ten];
                if ($unit === 1 && $ten !== 8) {
                    $decimalText .= ' et Un';
                } elseif ($unit > 0) {
                    $decimalText .= '-' . $units[$unit];
                } elseif ($ten === 8) {
                    $decimalText .= 's';
                }
            }
        }
    }

    if ($decimalText !== '') {
        return $integerText . ' virgule ' . $decimalText;
    }
    return $integerText;
}

// Récupérer les informations du devis
try {
    $devisQuery = "SELECT d.*, cf.nom AS client_final_nom, cf.addresse AS client_final_adresse, cf.tel AS client_final_telephone, cf.ice AS client_final_ice,
                          c.nom AS user_nom, c.addresse AS user_adresse, c.tel AS user_telephone, c.ice AS user_ice
                   FROM devis d 
                   LEFT JOIN client_final cf ON d.id_client_final = cf.id_client_final 
                   INNER JOIN client c ON d.id_client = c.id_client
                   WHERE d.id_devis = :devis_id AND d.id_client = :user_id";
    $devisStmt = $db->prepare($devisQuery);
    $devisStmt->bindParam(':devis_id', $devis_id);
    $devisStmt->bindParam(':user_id', $_SESSION['user_id']);
    $devisStmt->execute();
    
    if ($devisStmt->rowCount() === 0) {
        $error_message = "Devis introuvable ou accès non autorisé.";
    } else {
        $devis = $devisStmt->fetch(PDO::FETCH_ASSOC);
    }
} catch(PDOException $exception) {
    $error_message = "Erreur de base de données : " . $exception->getMessage();
    error_log("Erreur SQL dans voir-devis.php : " . $exception->getMessage());
}

// Récupérer les articles du devis
if (!isset($error_message)) {
    try {
        $itemsQuery = "SELECT 
                            ld.article_reference,
                            ld.designation,
                            ld.quantite,
                            ld.prix_propose,
                            ld.remise,
                            (ld.quantite * ld.prix_propose * (1 - ld.remise/100)) AS total_ligne
                       FROM ligne_devis ld
                       WHERE ld.id_devis = :devis_id 
                       ORDER BY ld.id_article";
        $itemsStmt = $db->prepare($itemsQuery);
        $itemsStmt->bindParam(':devis_id', $devis_id);
        $itemsStmt->execute();
        $items = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $exception) {
        $items = [];
        $error_message = "Erreur lors de la récupération des articles : " . $exception->getMessage();
        error_log("Erreur articles dans voir-devis.php : " . $exception->getMessage());
    }
}

// Calculer les totaux
if (!isset($error_message)) {
    $total_ht = 0;
    foreach($items as $item) {
        $total_ht += $item['total_ligne'];
    }
    $total_tva = $total_ht * 0.20;
    $total_ttc = $total_ht + $total_tva;
    $total_in_words = numberToWordsFrench($total_ttc);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voir Devis<?php echo htmlspecialchars($devis['user_nom'] ?? 'Utilisateur'); ?></title>
    <link rel="shortcut icon" href="img/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .devis-preview {
            background: white;
            padding: 40px;
            margin: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            max-width: 800px;
            margin: 20px auto;
            break-inside: avoid;
        }
        .devis-header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid rgb(110, 1, 1);
            padding-bottom: 10px;
            display: flex;
            justify-content: space-between;
        }
        .devis-header p {
            margin: 5px 0;
            color: #666;
        }
        .header-container {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            min-height: 150px;
        }
        .company-info {
            flex: 1;
            padding: 10px;
        }
        .client-info {
            flex: 1;
            padding: 0;
            margin: 0;
            text-align: right;
        }
        .company-info h1 {
            color: rgb(110, 1, 1);
            font-size: 1.5rem;
            margin-bottom: 5px;
        }
        .company-info p {
            margin: 5px 0;
            color: #666;
        }
        .client-info h3 {
            color: rgb(110, 1, 1);
            margin-bottom: 5px;
            padding-bottom: 0;
        }
        .client-info p {
            margin: 2px 0;
            color: #666;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            page-break-inside: avoid;
        }
        .items-table th,
        .items-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .items-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid rgb(110, 1, 1);
        }
        .items-table tr:nth-child(even) {
            background: #f8f9fa;
        }
        .items-table .text-right {
            text-align: right;
        }
        .totals-section {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            margin-bottom: 30px;
            page-break-inside: avoid;
        }
        .totals-table {
            width: 300px;
        }
        .totals-table td {
            padding: 8px 15px;
            border: none;
        }
        .totals-table .total-label {
            font-weight: 500;
            text-align: right;
        }
        .totals-table .total-value {
            text-align: right;
            font-weight: bold;
        }
        .total-final {
            border-top: 2px solid rgb(110, 1, 1);
            background: #f8f9fa;
            color: rgb(110, 1, 1);
            font-size: 1.2rem;
        }
        .total-in-words {
            text-align: center;
            color: #333;
            font-style: italic;
            margin: 20px auto;
            width: 100%;
            page-break-inside: avoid;
        }
        .footer-container {
            display: flex;
            flex-direction: column;
            min-height: 100px;
            justify-content: space-between;
            page-break-inside: avoid;
        }
        .footer-info {
            text-align: center;
            color: #666;
            font-size: 0.9rem;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
        .footer-thanks {
            text-align: center;
            color: #666;
            font-size: 0.9rem;
            flex-grow: 1;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .validity-input {
            width: 60px;
            padding: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            text-align: center;
            display: inline-block;
            margin: 0 5px;
        }
        .action-buttons {
            text-align: center;
            margin: 30px 0;
        }
        .action-buttons .button {
            margin: 0 10px;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
        }
        .button.primary {
            background: rgb(110, 1, 1);
            color: white;
        }
        .button.secondary {
            background: #6c757d;
            color: white;
        }
        .alert-error {
            padding: 10px;
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        @media print {
            .sidebar,
            .header,
            .no-print,
            .validity-input,
            .action-buttons,
            .alert-error {
                display: none !important;
            }
            .main-content {
                margin-left: 0;
            }
            .devis-preview {
                margin: 0;
                box-shadow: none;
                border-radius: 0;
                padding: 20mm;
                break-inside: avoid;
                width: 100%;
                font-size: 10pt;
            }
            .devis-header {
                display: flex;
                justify-content: space-between;
                margin-bottom: 10pt;
                border-bottom: none;
                padding-bottom: 0;
            }
            .devis-header-left {
                text-align: left;
            }
            .devis-header-right {
                text-align: right;
                margin-top: -10pt;
            }
            .devis-header p {
                margin: 1pt 0;
                color: #666;
            }
            .header-container {
                display: grid;
                grid-template-columns: 50% 50%;
                gap: 10pt;
                width: 100%;
                margin: 0;
                page-break-inside: avoid;
            }
            .company-info {
                grid-column: 1;
                width: 100%;
                font-size: 10pt;
                padding: 0;
                margin: 0;
            }
            .company-info h1 {
                font-size: 12pt;
            }
            .client-info {
                grid-column: 2;
                width: 100%;
                font-size: 10pt;
                text-align: right;
                padding: 0;
                margin: 0;
            }
            .client-info h3 {
                margin-bottom: 3pt;
                padding-bottom: 0;
            }
            .client-info p {
                margin: 1pt 0;
            }
            .items-table {
                page-break-inside: avoid;
                font-size: 8pt;
            }
            .totals-section, .total-in-words, .footer-info {
                page-break-inside: avoid;
                font-size: 10pt;
            }
            .footer-container {
                min-height: auto;
                display: block;
            }
            .footer-thanks {
                text-align: center;
                margin-top: 20pt;
                font-size: 10pt;
            }
            @page {
                size: A4;
                margin: 10mm;
                @top-center { content: none; }
                @bottom-center { content: none; }
            }
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 20px;
            }
            .company-info, .client-info {
                text-align: left;
            }
            .items-table {
                font-size: 0.9rem;
            }
            .items-table th,
            .items-table td {
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="page-container">
        <!-- Barre latérale -->
        <div class="sidebar no-print">
            <div class="sidebar-header">
                <h1>DEVIS</h1>
            </div>
            <div class="sidebar-main">
                <!-- Logo -->
                <div class="logo-container">
                    <div class="logo-box">
                        <img src="img/logo.png" alt="Logo" class="logo-image">
                    </div>
                </div>
                <!-- Menu de navigation -->
                <div class="sidebar-menu">
                    <a href="dashboard.php" class="menu-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                        Tableau de bord
                    </a>
                    <a href="devis-form.php" class="menu-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                            <polyline points="10 9 9 9 8 9"></polyline>
                        </svg>
                        Nouveau devis
                    </a>
                    <a href="devis-liste.php" class="menu-item active">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="8" y1="6" x2="21" y2="6"></line>
                            <line x1="8" y1="12" x2="21" y2="12"></line>
                            <line x1="8" y1="18" x2="21" y2="18"></line>
                            <line x1="3" y1="6" x2="3.01" y2="6"></line>
                            <line x1="3" y1="12" x2="3.01" y2="12"></line>
                            <line x1="3" y1="18" x2="3.01" y2="18"></line>
                        </svg>
                        Liste des devis
                    </a>
                </div>
                <!-- Informations de contact -->
                <div class="contact-info">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 0 0 1 1 2 1.72 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 0 0 1 2.11-.45 12.84 0 0 0 2.81 0.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                        </div>
                        <div class="contact-text">06 61 47 46 17</div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                        </div>
                        <div class="contact-text">mahi.sos@gmail.com</div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                        </div>
                        <div class="contact-text">Appt. 9, Imm Ghars Boujname</div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Contenu principal -->
        <div class="main-content">
            <div class="header no-print">
                <div class="header-left">
                    <button id="menuButton" class="menu-button">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                    <h1 class="page-title">Aperçu du devis</h1>
                </div>
                <div class="user-info">
                    <a href="php/logout.php" class="logout-button">Déconnexion</a>
                </div>
            </div>
            
            <!-- Gestion des erreurs -->
            <?php if (isset($error_message)): ?>
                <div class="alert-error no-print">
                    <strong>Erreur :</strong> <?php echo htmlspecialchars($error_message); ?>
                    <p><a href="devis-liste.php" class="button secondary">Retour à la liste</a></p>
                </div>
            <?php else: ?>
                <!-- Aperçu du devis -->
                <div class="devis-preview">
                    <div class="devis-header">
                        <div class="devis-header-left">
                            <p><strong>N° Devis :</strong> <?php echo htmlspecialchars($devis['numero_devis'] ?? 'N/A'); ?></p>
                            <?php if (!empty($devis['objet'])): ?>
                                <p><strong>Objet :</strong> <?php echo htmlspecialchars($devis['objet']); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="devis-header-right">
                            <p><strong>Date :</strong> <?php echo !empty($devis['date_devis']) ? date('d/m/Y', strtotime($devis['date_devis'])) : 'N/A'; ?></p>
                        </div>
                    </div>
                    
                    <div class="header-container">
                        <div class="company-info">
                            <h1><?php echo htmlspecialchars($devis['user_nom'] ?? 'Non défini'); ?></h1>
                            <p><strong>Téléphone :</strong> <?php echo htmlspecialchars($devis['user_telephone'] ?? 'Non défini'); ?></p>
                            <p><strong>Adresse :</strong> <?php echo htmlspecialchars($devis['user_adresse'] ?? 'Non défini'); ?></p>
                            <?php if (!empty($devis['user_ice'])): ?>
                                <p><strong>ICE :</strong> <?php echo htmlspecialchars($devis['user_ice']); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="client-info" <?php echo empty($devis['client_final_nom']) ? 'style="display: none;"' : ''; ?>
                            <h3>Adressé à :</h3>
                            <p><strong>Nom :</strong> <span><?php echo htmlspecialchars($devis['client_final_nom'] ?? ''); ?></span></p>
                            <p <?php echo empty($devis['client_final_adresse']) ? 'style="display: none;"' : ''; ?>>
                                <strong>Adresse :</strong> <span><?php echo htmlspecialchars($devis['client_final_adresse'] ?? ''); ?>
                            </span></p>
                            <p>
                            <p <?php echo empty($devis['client_final_telephone']) ? 'style="display: none;"' : ''; ?>
                                <strong>Téléphone :</strong> <span><?php echo htmlspecialchars($devis['client_final_telephone'] ?? ''); ?>
                            </p>
                            <p>
                            <p <?php echo empty($devis['client_final_ice']) ? 'style="display: none;"' : ''; ?>>
                                <strong>ICE :</strong> <span><?php echo htmlspecialchars($devis['client_final_ice'] ?? ''); ?></span>
                            </p>
                            </p>
                        </div>
                    </div>
                    
                    <?php if (empty($items)): ?>
                        <div style="text-align: center; padding: 40px; color: #666;">
                            <p>Aucun article ajouté à ce devis.</p>
                            <a href="edit-devis.php?id=<?php echo $devis_id; ?>" class="button primary">Ajouter des articles></a>
                        </div>
                    <?php else: ?>
                        <table class="items-table">
                            <thead>
                                <tr>
                                    <th>Réf. Article</th>
                                    <th>Désignation</th>
                                    <th class="text-right">Qté</th>
                                    <th class="text-right">Prix Unit. (DH)</th>
                                    <th class="text-right">Remise (%)</th>
                                    <th class="text-right">Total (DH)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($items as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['article_reference'] ?? 'N/A'); ?></td>
                                        <td><?php echo htmlspecialchars($item['designation'] ?? 'N/A'); ?></td>
                                        <td class="text-right"><?php echo number_format($item['quantite'] ?? 0, 2); ?></td>
                                        <td class="text-right"><?php echo number_format($item['prix_propose'] ?? 0, 2); ?></td>
                                        <td class="text-right"><?php echo number_format($item['remise'] ?? 0, 2); ?></td>
                                        <td class="text-right"><?php echo number_format($item['total_ligne'] ?? 0, 2); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        
                        <div class="totals-section">
                            <table class="totals-table">
                                <tr>
                                    <td class="total-label">Total HT :</td>
                                    <td class="total-value"><?php echo number_format($total_ht, 2); ?> DH</td>
                                </tr>
                                <tr>
                                    <td class="total-label">TVA (20%) :</td>
                                    <td class="total-value"><?php echo number_format($total_tva, 2); ?> DH</td>
                                </tr>
                                <tr class="total-final">
                                    <td class="total-label">Total TTC :</td>
                                    <td class="total-value"><?php echo number_format($total_ttc, 2); ?> DH</td>
                                </tr>
                            </table>
                        </div>
                        <p class="total-in-words">Arrêté le présent devis à la somme de : <?php echo htmlspecialchars($total_in_words); ?> Dirhams</p>
                    <?php endif; ?>
                    
                    <div class="footer-container">
                        <div class="footer-info">
                            <p>Ce devis est valable <input type="number" class="validity-input" id="validite_jours" name="validite_jours" min="1" value="30" onchange="updateValiditeText()"> <span id="validite_jours_text">30 jours</span> à compter de la date d’émission.</p>
                        </div>
                        <div class="footer-thanks">
                            <p>Merci de votre confiance!</p>
                        </div>
                    </div>
                </div>
                <!-- Boutons d’action -->
                <div class="action-buttons no-print">
                    <a href="devis-liste.php" class="button secondary">Liste des devis</a>
                    <button onclick="window.print(); console.log('Print button clicked!')" class="button primary">Imprimer</button>
                    <a href="edit-devis.php?id=<?php echo $devis_id; ?>" class="button secondary">Modifier</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <script src="js/dashboard.js"></script>
    <script>
        function updateValiditeText() {
            const input = document.getElementById('validite_jours');
            const output = document.getElementById('validite_jours_text');
            if (input && output) {
                output.textContent = input.value + ' jours';
            }
        }
        document.addEventListener('DOMContentLoaded', () => {
            updateValiditeText();
            console.log('voir-devis.php chargé avec id=<?php echo $devis_id; ?>');
        });
    </script>
</body>
</html>