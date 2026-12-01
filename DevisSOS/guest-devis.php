<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un Devis</title>
    <link rel="shortcut icon" href="img/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        .page-container {
            display: flex;
            min-height: 100vh;
        }


        .logo-box {
    padding: 0.75rem;
    border-radius: 10px;
    backdrop-filter: blur(10px);
    max-width: 280px;
    margin: 0 auto;
}
.logo-image {
    max-width: 150%;
    max-height: 150px;
    height: auto;
    display: block;
    margin: 0 auto;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}
        .sidebar {
            width: 250px;
            background-color: #720202;
            color: white;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
            position: fixed;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 1000;
            transform: translateX(-100%);
        }
        .sidebar-active {
            transform: translateX(0);
        }
        .sidebar-header {
            background-color: white;
            text-align: center;
            padding: 24px;
            border-radius: 0;
            margin: 0;
            width: 100%;
        }
        .sidebar-header h1 {
            font-size: 24px;
            color: black;
            margin: 0;
            
        }
        .sidebar-main {
            padding: 20px;
            flex: 1;
        }
        .logo-container {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }
        .logo-box {
            background-color: #720202;
            width: 100px;
            height: 100px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .logo-box span {
            color: white;
            font-size: 18px;
            text-align: center;
            line-height: 1.2;
        }
       
        .sidebar-nav {
            list-style: none;
            padding: 0;
            margin-bottom: 24px;
        }
        .sidebar-nav li {
            margin-bottom: 10px;
        }
        .sidebar-nav a {
            color: white;
            text-decoration: none;
            font-size: 20px;
            display: flex;
            align-items: center;
            padding: 10px;
            border-radius: 5px;
            
        }
        .sidebar-nav a:hover {
            background-color:rgb(141, 2, 2);
        }
        .sidebar-nav i {
            margin-right: 10px;
        }
        .contact-info {
            margin-top: auto;
        }
        .contact-item {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .contact-icon {
            margin-right: 10px;
            color: white;
        }
        .contact-icon svg {
            width: 20px;
            height: 20px;
        }
        .contact-text {
            color: white;
        }
        .main-content {
            flex: 1;
            padding: 20px;
        }
        .header {
            margin-bottom: 20px;
        }
        .page-title {
            font-size: 28px;
            color: #333;
        }
        .menu-toggle {
            background: transparent;
            color: #720202;
            border: none;
            padding: 10px;
            cursor: pointer;
            font-size: 18px;
            position: fixed;
            top: 10px;
            left: 10px;
            z-index: 1100;
            border-radius: 5px;
            transition: color 0.2s;
        }
        .menu-toggle:hover {
            color: #5a0101;
        }
        .form-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        .button {
            padding: 12px 24px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 16px;
            transition: transform 0.2s, background 0.2s;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            border: none;
        }
        .button.primary {
            background: #720202;
            color: white;
        }
        .button.primary:hover {
            background: #5a0101;
            transform: scale(1.05);
        }
        .button.secondary {
            background: #6c757d;
            color: white;
        }
        .button.secondary:hover {
            background: #5a6268;
            transform: scale(1.05);
        }
        .form-container {
            max-width: 800px;
            margin: 20px auto;
            padding: 15px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .form-row {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        .form-column {
            flex: 1;
            min-width: 100%;
        }
        .form-group {
            margin-bottom: 12px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-size: 14px;
        }
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }
        .table-container {
            margin-top: 15px;
        }
        .table-wrapper {
            width: 100%;
        }
        #devisTable {
            width: 100%;
            border-collapse: collapse;
        }
        #devisTable th,
        #devisTable td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }
        #devisTable th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #720202;
        }
        #devisTable input {
            width: 100%;
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }
        .add-button {
            background: #720202;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 10px;
            transition: background 0.2s;
            width: 100%;
            max-width: 200px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }
        .add-button:hover {
            background: #5a0101;
        }
        .totals {
            text-align: right;
            margin-top: 15px;
            font-size: 14px;
        }
        .total-item {
            margin: 5px 0;
        }
        .btn-action {
            padding: 5px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            background: #dc3545;
            color: white;
            width: 100%;
        }
        @media (max-width: 600px) {
            .main-content {
                padding: 10px;
            }
            .form-container {
                padding: 10px;
                margin: 10px;
            }
            .page-title {
                font-size: 24px;
            }
            .form-group label {
                font-size: 13px;
            }
            .form-group input,
            .form-group textarea {
                font-size: 13px;
                padding: 6px;
            }
            .form-buttons {
                flex-direction: column;
                align-items: center;
            }
            .button {
                width: 100%;
                max-width: 250px;
                text-align: center;
                padding: 10px;
                font-size: 14px;
            }
            .table-wrapper {
                overflow-x: auto;
            }
            #devisTable {
                display: block;
            }
            #devisTable thead {
                display: none;
            }
            #devisTable tbody, #devisTable tr {
                display: block;
            }
            #devisTable td {
                display: block;
                text-align: left;
                padding: 8px;
                position: relative;
                border: none;
                border-bottom: 1px solid #eee;
            }
            #devisTable td:before {
                content: attr(data-label);
                font-weight: bold;
                display: block;
                margin-bottom: 5px;
                color: #333;
            }
            #devisTable td input {
                font-size: 13px;
            }
            .totals {
                text-align: center;
                font-size: 13px;
            }
            .add-button {
                font-size: 14px;
                padding: 8px;
            }
            .btn-action {
                font-size: 13px;
                padding: 6px;
            }
        }
        @media (max-width: 480px) {
            .sidebar {
                width: 200px;
            }
            .menu-toggle {
                padding: 8px;
                font-size: 16px;
            }
            .sidebar-header {
                padding: 15px;
            }
            .sidebar-header h1 {
                font-size: 20px;
            }
        }
        @media print {
            .sidebar, .menu-toggle, .header, .form-container, .action-buttons, .no-print, .validity-input {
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
        }
        .devis-preview {
            background: white;
            padding: 40px;
            margin: 20px auto;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            max-width: 800px;
            break-inside: avoid;
        }
        .devis-header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid rgb(110, 1, 1);
            padding-bottom: 10px;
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
            text-align: left;
        }
        .company-info h1 {
            color: #333;
            font-size: 1.5rem;
            margin-bottom: 5px;
        }
        .company-info p {
            margin: 5px 0;
            color: #666;
            font-size: 12px;
        }
        .client-info h3 {
            color: rgb(110, 1, 1);
            margin-bottom: 5px;
            padding-bottom: 0;
        }
        .client-info p {
            margin: 2px 0;
            color: #666;
            font-size: 12px;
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
        @media print {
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
                padding: 0;
                margin: 0;
            }
            .client-info {
                grid-column: 2;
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
        <button class="menu-toggle"><i class="fas fa-bars"></i></button>
        <div class="sidebar">
            <div class="sidebar-header">
                <h1>NOUVEAU DEVIS</h1>
            </div>
            <div class="sidebar-main">
                <div class="logo-container">
                <div class="logo-box">
                    <img src="img/logo.png" alt="" srcset="" class="logo-image">
                </div>
                   
                </div>
                <ul class="sidebar-nav">
                    <li><a href="guest-devis.php"><i class="fas fa-file-invoice"></i> Nouveau devis</a></li>
                </ul>
                <div class="contact-info">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                        </div>
                        <div class="contact-text">0661474617</div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                        </div>
                        <div class="contact-text">mahi.sos@gmail.com</div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                        </div>
                        <div class="contact-text">Appt.9, Imm Ghars Boujname</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="main-content">
            <div class="header">
                <h1 class="page-title">Créer un devis</h1>
            </div>
            <div class="form-container">
                <h2>Informations du Devis</h2>
                <form id="guestDevisForm">
                    <div class="form-row">
                        <div class="form-column">
                            <div class="form-group">
                                <label for="company_name">Nom de l'entreprise :</label>
                                <input type="text" id="company_name" name="company_name" required>
                            </div>
                            <div class="form-group">
                                <label for="company_email">Email :</label>
                                <input type="email" id="company_email" name="company_email" required>
                            </div>
                            <div class="form-group">
                                <label for="company_phone">Téléphone :</label>
                                <input type="tel" id="company_phone" name="company_phone">
                            </div>
                            <div class="form-group">
                                <label for="company_address">Adresse :</label>
                                <input type="text" id="company_address" name="company_address">
                                
                            </div>
                            <div class="form-group">
                                <label for="company_ice">ICE (optionnel) :</label>
                                <input type="text" id="company_ice" name="company_ice">
                            </div>
                            <div class="form-group">
                                <label for="client_final">Client Final :</label>
                                <input type="text" id="client_final" name="client_final">
                            </div>
                            <div class="form-group">
                                <label for="client_address">Adresse Client :</label>
                                <input type="text" id="company_address" name="client_address">
                                
                            </div>
                            <div class="form-group">
                                <label for="client_phone">Téléphone Client :</label>
                                <input type="tel" id="client_phone" name="client_phone">
                            </div>
                            <div class="form-group">
                                <label for="client_ice">ICE Client (optionnel) :</label>
                                <input type="text" id="client_ice" name="client_ice">
                            </div>
                            <div class="form-group">
                                <label for="numero_devis">Numéro de devis :</label>
                                <input type="text" id="numero_devis" name="numero_devis" value="DEV-<?php echo date('Y'); ?>-GUEST">
                            </div>
                            <div class="form-group">
                                <label for="objet">Objet :</label>
                                <input type="text" id="objet" name="objet">
                            </div>
                            <div class="form-group">
                                <label for="date_devis">Date :</label>
                                <input type="date" id="date_devis" name="date_devis" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="validite_jours">Validité (jours) :</label>
                                <input type="number" id="validite_jours" name="validite_jours" min="1" value="30">
                            </div>
                        </div>
                    </div>
                </form>
                <div class="table-container">
                    <h2>Articles du Devis</h2>
                    <button class="add-button" onclick="addRow()">+ Ajouter une ligne</button>
                    <div class="table-wrapper">
                        <table id="devisTable">
                            <thead>
                                <tr>
                                    <th>Réf. Article</th>
                                    <th>Désignation</th>
                                    <th>Quantité</th>
                                    <th>Prix Unit. (DH)</th>
                                    <th>Remise (%)</th>
                                    <th>Total (DH)</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                    <div class="totals">
                        <div class="total-item">
                            <strong>Total HT: <span id="totalHT">0.00 DH</span></strong>
                        </div>
                        <div class="total-item">
                            <strong>TVA (20%): <span id="totalTVA">0.00 DH</span></strong>
                        </div>
                        <div class="total-item" style="font-size: 1.2rem; color: rgb(110, 1, 1); border-top: 2px solid rgb(110, 1, 1); padding-top: 10px; margin-top: 10px;">
                            <strong>Total TTC: <span id="grandTotal">0.00 DH</span></strong>
                        </div>
                    </div>
                    <div class="form-buttons">
                        <button onclick="window.location.href='index.html'" class="button secondary">Retour</button>
                        <button type="button" class="button primary" onclick="showPreview()">Voir Aperçu</button>
                    </div>
                </div>
            </div>
            <div id="previewSection" style="display: none;">
                <div class="devis-preview">
                    <div class="devis-header">
                        <div class="devis-header-left">
                            <p><strong>N° Devis :</strong> <span id="preview_numero_devis"></span></p>
                            <p id="preview_objet" style="display: none;"><strong>Objet :</strong> <span></span></p>
                        </div>
                        <div class="devis-header-right">
                            <p><strong>Date :</strong> <span id="preview_date_devis"></span></p>
                        </div>
                    </div>
                    <div class="header-container">
                        <div class="company-info">
                            <h1 id="preview_company_name"></h1>
                            <p><strong>Téléphone :</strong> <span id="preview_company_phone"></span></p>
                            <p><strong>Email :</strong> <span id="preview_company_email"></span></p>
                            <p><strong>Adresse :</strong> <span id="preview_company_address"></span></p>
                            <p id="preview_company_ice" style="display: none;"><strong>ICE :</strong> <span></span></p>
                        </div>
                        <div class="client-info" id="preview_client_info" style="display: none;">
                            <h3>Adressé à :</h3>
                            <p><strong>Nom :</strong> <span id="preview_client_final"></span></p>
                            <p id="preview_client_address" style="display: none;"><strong>Adresse :</strong> <span></span></p>
                            <p id="preview_client_phone" style="display: none;"><strong>Téléphone :</strong> <span></span></p>
                            <p id="preview_client_ice" style="display: none;"><strong>ICE :</strong> <span></span></p>
                        </div>
                    </div>
                    <table class="items-table">
                        <thead>
                            <tr>
                                <th>Réf. Article</th>
                                <th>Description</th>
                                <th class="text-right">Qté</th>
                                <th class="text-right">Prix Unit. (DH)</th>
                                <th class="text-right">Remise (%)</th>
                                <th class="text-right">Total (DH)</th>
                            </tr>
                        </thead>
                        <tbody id="preview_items">
                        </tbody>
                    </table>
                    <div class="totals-section">
                        <table class="totals-table">
                            <tr>
                                <td class="total-label">Total HT :</td>
                                <td class="total-value" id="preview_totalHT">0.00 DH</td>
                            </tr>
                            <tr>
                                <td class="total-label">TVA (20%) :</td>
                                <td class="total-value" id="preview_totalTVA">0.00 DH</td>
                            </tr>
                            <tr class="total-final">
                                <td class="total-label">Total TTC :</td>
                                <td class="total-value" id="preview_totalTTC">0.00 DH</td>
                            </tr>
                        </table>
                    </div>
                    <p class="total-in-words" id="preview_total_in_words"></p>
                    <div class="footer-container">
                        <div class="footer-info">
                            <p>Ce devis est valable <input type="number" class="validity-input" id="validite_jours_preview" min="1" value="30" onchange="updateValiditeText()"> <span id="validite_jours_text">30 jours</span> à compter de la date d'émission.</p>
                        </div>
                        <div class="footer-thanks">
                            <p>Merci de votre confiance !</p>
                        </div>
                    </div>
                    <div class="action-buttons no-print">
                        <button onclick="window.print()" class="button primary">Imprimer</button>
                        <button onclick="backToForm()" class="button secondary">Retour à l'édition</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('sidebar-active');
        }

        document.querySelector('.menu-toggle').addEventListener('click', toggleSidebar);

        function numberToWordsFrench(number) {
            const units = ['', 'Un', 'Deux', 'Trois', 'Quatre', 'Cinq', 'Six', 'Sept', 'Huit', 'Neuf'];
            const teens = ['Dix', 'Onze', 'Douze', 'Treize', 'Quatorze', 'Quinze', 'Seize', 'Dix-sept', 'Dix-huit', 'Dix-neuf'];
            const tens = ['', '', 'Vingt', 'Trente', 'Quarante', 'Cinquante', 'Soixante', 'Soixante-dix', 'Quatre-vingt', 'Quatre-vingt-dix'];
            const thousands = ['', 'Mille', 'Million', 'Milliard'];

            const numberParts = number.toFixed(2).split('.');
            const integerPart = parseInt(numberParts[0]);
            const decimalPart = parseInt(numberParts[1]) || 0;

            let integerText = '';
            if (integerPart === 0) {
                integerText = 'Zéro';
            } else {
                let parts = [];
                let chunkCount = 0;

                let tempIntegerPart = integerPart;
                while (tempIntegerPart > 0) {
                    const chunk = tempIntegerPart % 1000;
                    tempIntegerPart = Math.floor(tempIntegerPart / 1000);
                    if (chunk === 0) {
                        chunkCount++;
                        continue;
                    }

                    let chunkText = '';
                    const hundreds = Math.floor(chunk / 100);
                    const remainder = chunk % 100;

                    if (hundreds > 0) {
                        if (hundreds === 1) {
                            chunkText += 'Cent';
                        } else {
                            chunkText += units[hundreds] + ' Cent';
                        }
                        if (remainder === 0 && chunkCount === 0) {
                            chunkText += 's';
                        }
                    }

                    if (remainder > 0) {
                        if (chunkText !== '') chunkText += ' ';
                        if (remainder < 10) {
                            chunkText += units[remainder];
                        } else if (remainder < 20) {
                            chunkText += teens[remainder - 10];
                        } else {
                            const ten = Math.floor(remainder / 10);
                            const unit = remainder % 10;
                            if (ten === 7 || ten === 9) {
                                chunkText += tens[ten - 1];
                                if (unit > 0) {
                                    chunkText += '-' + (unit === 1 ? 'et-un' : teens[unit]);
                                }
                            } else {
                                chunkText += tens[ten];
                                if (unit === 1 && ten !== 8) {
                                    chunkText += ' et Un';
                                } else if (unit > 0) {
                                    chunkText += '-' + units[unit];
                                } else if (ten === 8 && hundreds === 0 && chunkCount === 0) {
                                    chunkText += 's';
                                }
                            }
                        }
                    }

                    if (chunkText !== '') {
                        if (chunkCount > 0) {
                            chunkText += ' ' + thousands[chunkCount];
                            if (chunkCount === 1 && chunk > 1) {
                                chunkText += 's';
                            }
                        }
                        parts.push(chunkText);
                    }
                    chunkCount++;
                }

                integerText = parts.reverse().join(' ');
                integerText = integerText.charAt(0).toUpperCase() + integerText.slice(1);
            }

            let decimalText = '';
            if (decimalPart > 0) {
                if (decimalPart < 10) {
                    decimalText = units[decimalPart];
                } else if (decimalPart < 20) {
                    decimalText = teens[decimalPart - 10];
                } else {
                    const ten = Math.floor(decimalPart / 10);
                    const unit = decimalPart % 10;
                    if (ten === 7 || ten === 9) {
                        decimalText = tens[ten - 1];
                        if (unit > 0) {
                            decimalText += '-' + (unit === 1 ? 'et-un' : teens[unit]);
                        }
                    } else {
                        decimalText = tens[ten];
                        if (unit === 1 && ten !== 8) {
                            decimalText += ' et Un';
                        } else if (unit > 0) {
                            decimalText += '-' + units[unit];
                        } else if (ten === 8) {
                            decimalText += 's';
                        }
                    }
                }
            }

            if (decimalText !== '') {
                return integerText + ' et ' + decimalText;
            }
            return integerText;
        }

        function addRow() {
            const tbody = document.querySelector('#devisTable tbody');
            const row = document.createElement('tr');
            row.innerHTML = `
                <td data-label="Réf. Article"><input type="text" class="article-id" placeholder="Code"></td>
                <td data-label="Désignation"><input type="text" class="description" placeholder="Désignation"></td>
                <td data-label="Quantité"><input type="number" class="quantite" value="1" step="1" min="1" onchange="calculateTotal(this)" placeholder="1"></td>
                <td data-label="Prix Unit."><input type="number" class="prix-unit" value="0" step="0.01" min="0" onchange="calculateTotal(this)" placeholder="0.00"></td>
                <td data-label="Remise (%)"><input type="number" class="remise" value="0" step="0.01" min="0" max="100" onchange="calculateTotal(this)" placeholder="0"></td>
                <td data-label="Total" class="total-ligne">0.00 DH</td>
                <td data-label="Action"><button type="button" class="btn-action" onclick="removeRow(this)">Supprimer</button></td>
            `;
            tbody.appendChild(row);
            calculateGrandTotal();
        }

        function removeRow(button) {
            button.closest('tr').remove();
            calculateGrandTotal();
        }

        function calculateTotal(input) {
            const row = input.closest('tr');
            const quantite = parseInt(row.querySelector('.quantite').value) || 1;
            const prix = parseFloat(row.querySelector('.prix-unit').value) || 0;
            const remise = parseFloat(row.querySelector('.remise').value) || 0;
            const total = quantite * prix * (1 - remise / 100);
            row.querySelector('.total-ligne').textContent = total.toFixed(2) + ' DH';
            calculateGrandTotal();
        }

        function calculateGrandTotal() {
            const totals = document.querySelectorAll('.total-ligne');
            let totalHT = 0;
            totals.forEach(total => {
                const value = parseFloat(total.textContent.replace(' DH', '')) || 0;
                totalHT += value;
            });
            const totalTVA = totalHT * 0.20;
            const totalTTC = totalHT + totalTVA;
            document.getElementById('totalHT').textContent = totalHT.toFixed(2) + ' DH';
            document.getElementById('totalTVA').textContent = totalTVA.toFixed(2) + ' DH';
            document.getElementById('grandTotal').textContent = totalTTC.toFixed(2) + ' DH';
        }

        function updateValiditeText() {
            const input = document.getElementById('validite_jours_preview');
            const output = document.getElementById('validite_jours_text');
            if (input && output) {
                output.textContent = input.value + ' jours';
            }
        }

        function showPreview() {
            const form = document.getElementById('guestDevisForm');
            const formData = new FormData(form);
            const data = Object.fromEntries(formData);
            const rows = document.querySelectorAll('#devisTable tbody tr');
            const items = [];

            rows.forEach(row => {
                const articleId = row.querySelector('.article-id').value;
                const description = row.querySelector('.description').value;
                const quantite = parseInt(row.querySelector('.quantite').value) || 1;
                const prix = parseFloat(row.querySelector('.prix-unit').value) || 0;
                const remise = parseFloat(row.querySelector('.remise').value) || 0;
                if (description && quantite && prix) {
                    items.push({
                        article_id: articleId,
                        description: description,
                        quantite: quantite,
                        prix: prix,
                        remise: remise,
                        total_ligne: quantite * prix * (1 - remise / 100)
                    });
                }
            });

            if (items.length === 0) {
                alert('Veuillez ajouter au moins un article au devis.');
                return;
            }

            document.getElementById('preview_company_name').textContent = data.company_name || '';
            document.getElementById('preview_company_phone').textContent = data.company_phone || '';
            document.getElementById('preview_company_email').textContent = data.company_email || '';
            document.getElementById('preview_company_address').textContent = data.company_address || '';
            if (data.company_ice) {
                document.getElementById('preview_company_ice').style.display = 'block';
                document.getElementById('preview_company_ice').querySelector('span').textContent = data.company_ice;
            }
            if (data.client_final) {
                document.getElementById('preview_client_info').style.display = 'block';
                document.getElementById('preview_client_final').textContent = data.client_final;
                if (data.client_address) {
                    document.getElementById('preview_client_address').style.display = 'block';
                    document.getElementById('preview_client_address').querySelector('span').textContent = data.client_address;
                }
                if (data.client_phone) {
                    document.getElementById('preview_client_phone').style.display = 'block';
                    document.getElementById('preview_client_phone').querySelector('span').textContent = data.client_phone;
                }
                if (data.client_ice) {
                    document.getElementById('preview_client_ice').style.display = 'block';
                    document.getElementById('preview_client_ice').querySelector('span').textContent = data.client_ice;
                }
            }
            document.getElementById('preview_numero_devis').textContent = data.numero_devis || 'N/A';
            document.getElementById('preview_date_devis').textContent = data.date_devis ? new Date(data.date_devis).toLocaleDateString('fr-FR') : 'N/A';
            if (data.objet) {
                document.getElementById('preview_objet').style.display = 'block';
                document.getElementById('preview_objet').querySelector('span').textContent = data.objet;
            }
            document.getElementById('validite_jours_preview').value = data.validite_jours || 30;
            updateValiditeText();

            const previewItems = document.getElementById('preview_items');
            previewItems.innerHTML = '';
            let totalHT = 0;
            items.forEach(item => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${item.article_id || 'N/A'}</td>
                    <td>${item.description}</td>
                    <td class="text-right">${item.quantite}</td>
                    <td class="text-right">${item.prix.toFixed(2)}</td>
                    <td class="text-right">${item.remise.toFixed(2)}</td>
                    <td class="text-right">${item.total_ligne.toFixed(2)}</td>
                `;
                previewItems.appendChild(row);
                totalHT += item.total_ligne;
            });

            const totalTVA = totalHT * 0.20;
            const totalTTC = totalHT + totalTVA;
            document.getElementById('preview_totalHT').textContent = totalHT.toFixed(2) + ' DH';
            document.getElementById('preview_totalTVA').textContent = totalTVA.toFixed(2) + ' DH';
            document.getElementById('preview_totalTTC').textContent = totalTTC.toFixed(2) + ' DH';
            document.getElementById('preview_total_in_words').textContent = 'Arrêté le présent devis à la somme de : ' + numberToWordsFrench(totalTTC) + ' Dirhams';

            document.getElementById('previewSection').style.display = 'block';
            document.querySelector('.form-container').style.display = 'none';
        }

        function backToForm() {
            document.getElementById('previewSection').style.display = 'none';
            document.querySelector('.form-container').style.display = 'block';
        }

        document.addEventListener('DOMContentLoaded', function() {
            calculateGrandTotal();
            updateValiditeText();
        });
    </script>
</body>
</html>