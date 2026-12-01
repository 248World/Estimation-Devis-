<?php
session_start();
require_once 'config/database.php';

// Ensure session is active
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Generate CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Veuillez vous connecter.";
    header("Location: connexion.html");
    exit();
}

$devis_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$devis_id) {
    $_SESSION['error'] = "Devis non spécifié.";
    header("Location: devis-liste.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

// Get devis information and verify ownership
try {
    $devisQuery = "SELECT d.*, cf.nom as client_final_nom
                   FROM devis d 
                   LEFT JOIN client_final cf ON d.id_client_final = cf.id_client_final 
                   WHERE d.id_devis = :devis_id AND d.id_client = :user_id";
    $devisStmt = $db->prepare($devisQuery);
    $devisStmt->bindParam(':devis_id', $devis_id, PDO::PARAM_INT);
    $devisStmt->bindParam(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);
    $devisStmt->execute();
    
    if ($devisStmt->rowCount() === 0) {
        $_SESSION['error'] = "Devis introuvable ou accès non autorisé.";
        header("Location: devis-liste.php");
        exit();
    }
    
    $devis = $devisStmt->fetch(PDO::FETCH_ASSOC);
    $_SESSION['current_devis_id'] = $devis_id;
} catch(PDOException $exception) {
    error_log("Database error: " . $exception->getMessage());
    $_SESSION['error'] = "Erreur lors de la récupération du devis.";
    header("Location: devis-liste.php");
    exit();
}

// Get existing devis items and calculate totals
try {
    $itemsQuery = "SELECT 
                        ld.article_reference,
                        ld.designation,
                        ld.fournisseur_nom,
                        ld.quantite,
                        ld.prix_propose,
                        ld.remise
                   FROM ligne_devis ld
                   WHERE ld.id_devis = :id_devis";
    $itemsStmt = $db->prepare($itemsQuery);
    $itemsStmt->bindParam(':id_devis', $devis_id, PDO::PARAM_INT);
    $itemsStmt->execute();
    $existingItems = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);

    // Calculate totals
    $totalHT = array_sum(array_map(function($item) {
        return $item['quantite'] * $item['prix_propose'] * (1 - $item['remise']/100);
    }, $existingItems));
    $tvaRate = 0.20;
    $totalTVA = $totalHT * $tvaRate;
    $totalTTC = $totalHT + $totalTVA;
} catch(PDOException $exception) {
    error_log("Items fetch error: " . $exception->getMessage());
    $existingItems = [];
    $totalHT = $totalTVA = $totalTTC = 0;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Devis</title>
    <link rel="shortcut icon" href="img/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        #devisTable {
            border-collapse: collapse;
            width: 100%;
        }
        #devisTable th, #devisTable td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        #devisTable tr {
            display: table-row;
        }
        #devisTable input {
            box-sizing: border-box;
            width: 100%;
        }
        .form-group span {
            display: inline-block;
            padding: 8px;
        }
    </style>
</head>
<body>
    <div class="page-container">
        <div class="sidebar">
            <div class="sidebar-header">
                <h1>DEVIS</h1>
            </div>
            <div class="sidebar-main">
                <div class="logo-container">
                    <div class="logo-box">
                        <img src="img/logo.png" alt="" srcset="" class="logo-image">
                    </div>
                </div>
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
                <div class="contact-info">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                        </div>
                        <div class="contact-text">06 61 47 46 17</div>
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
                        <div class="contact-text">Appt. 9, Imm Ghars Boujname</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="main-content">
            <div class="header">
                <div class="header-left">
                    <button id="menuButton" class="menu-button">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                    <h1 class="page-title">Modifier devis</h1>
                </div>
                <div class="user-info">
                    <a href="php/logout.php" class="logout-button">Déconnexion</a>
                </div>
            </div>
            
            <div class="form-container">
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success">
                        <?php echo htmlspecialchars($_SESSION['success']); ?>
                        <?php unset($_SESSION['success']); ?>
                    </div>
                <?php endif; ?>
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-error">
                        <?php echo htmlspecialchars($_SESSION['error']); ?>
                        <?php unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>
                <h2>Devis <?php echo htmlspecialchars($devis['numero_devis']); ?></h2>
                
                <div class="form-row">
                    <div class="form-column">
                        <h3>Informations du Devis</h3>
                        <div class="form-group">
                            <label>Client Final :</label>
                            <span><?php echo htmlspecialchars($devis['client_final_nom'] ?? 'Aucun'); ?></span>
                        </div>
                        <div class="form-group">
                            <label>Numéro de devis :</label>
                            <span><?php echo htmlspecialchars($devis['numero_devis']); ?></span>
                        </div>
                        <div class="form-group">
                            <label>Objet :</label>
                            <span><?php echo htmlspecialchars($devis['objet']); ?></span>
                        </div>
                        <div class="form-group">
                            <label>Date :</label>
                            <span><?php echo htmlspecialchars($devis['date_devis']); ?></span>
                        </div>
                    </div>
                </div>
                
                <div class="table-container" style="margin-top: 40px;">
                    <h3>Articles du Devis</h3>
                    <button id="addRow" class="add-button">+ Ajouter une ligne</button>
                    <table id="devisTable">
                        <thead>
                            <tr>
                                <th>Réf. Article</th>
                                <th>Désignation</th>
                                <th>Fournisseur</th>
                                <th>Quantité</th>
                                <th>Prix Proposé (DH)</th>
                                <th>Remise (%)</th>
                                <th>Total (DH)</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($existingItems as $item): ?>
                            <tr>
                                <td><input type="text" class="article-id" value="<?php echo htmlspecialchars($item['article_reference'] ?? ''); ?>" placeholder="Réf. article"></td>
                                <td><input type="text" class="designation" value="<?php echo htmlspecialchars($item['designation'] ?? ''); ?>" placeholder="Entrez la désignation"></td>
                                <td><input type="text" class="fournisseur" value="<?php echo htmlspecialchars($item['fournisseur_nom'] ?? ''); ?>" placeholder="Entrez le fournisseur"></td>
                                <td><input type="number" class="quantite" value="<?php echo htmlspecialchars($item['quantite']); ?>" step="0.01" min="0" onchange="calculateTotal(this)" placeholder="0"></td>
                                <td><input type="number" class="prix-propose" value="<?php echo htmlspecialchars($item['prix_propose']); ?>" step="0.01" min="0" onchange="calculateTotal(this)" placeholder="0.00"></td>
                                <td><input type="number" class="remise" value="<?php echo htmlspecialchars($item['remise']); ?>" step="0.01" min="0" max="100" onchange="calculateTotal(this)" placeholder="0"></td>
                                <td class="total-ligne"><?php echo number_format($item['quantite'] * $item['prix_propose'] * (1 - $item['remise']/100), 2); ?> DH</td>
                                <td><button onclick="removeRow(this)" class="btn-remove">Supprimer</button></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div class="totals">
                        <div class="total-item">Total HT: <span id="totalHT"><?php echo number_format($totalHT, 2); ?> DH</span></div>
                        <div class="total-item">TVA (20%): <span id="totalTVA"><?php echo number_format($totalTVA, 2); ?> DH</span></div>
                        <div class="total-item total-ttc">Total TTC: <span id="totalTTC"><?php echo number_format($totalTTC, 2); ?> DH</span></div>
                    </div>
                    <div class="form-buttons">
                        <a href="devis-liste.php" class="button precedent">Retour à la liste</a>
                        <button type="button" class="button enregistrer" id="enregistrerBtn">Enregistrer</button>
                        <a href="view-devis.php?id=<?php echo $devis_id; ?>" class="button primary" onclick="console.log('Navigating to view-devis.php?id=<?php echo $devis_id; ?>')">Aperçu</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const csrfToken = '<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>';
        const tvaRate = <?php echo $tvaRate; ?>;
        const devisId = <?php echo $devis_id; ?>;
        const debugMode = true;

        document.getElementById('addRow').addEventListener('click', function() {
            addNewRow();
        });

        document.getElementById('enregistrerBtn').addEventListener('click', function() {
            saveDevisItems();
        });

        function addNewRow() {
            const tbody = document.querySelector('#devisTable tbody');
            const row = document.createElement('tr');
            
            row.innerHTML = `
                <td><input type="text" class="article-id" placeholder="Réf. article"></td>
                <td><input type="text" class="designation" placeholder="Entrez la désignation"></td>
                <td><input type="text" class="fournisseur" placeholder="Entrez le fournisseur"></td>
                <td><input type="number" class="quantite" value="1" step="0.01" min="0" onchange="calculateTotal(this)" placeholder="0"></td>
                <td><input type="number" class="prix-propose" value="0" step="0.01" min="0" onchange="calculateTotal(this)" placeholder="0.00"></td>
                <td><input type="number" class="remise" value="0" step="0.01" min="0" max="100" onchange="calculateTotal(this)" placeholder="0"></td>
                <td class="total-ligne">0.00 DH</td>
                <td><button onclick="removeRow(this)" class="btn-remove">Supprimer</button></td>
            `;
            
            tbody.appendChild(row);
            calculateTotal(row.querySelector('.prix-propose'));
        }

        function removeRow(button) {
            const row = button.closest('tr');
            row.remove();
            calculateTotals();
        }

        function calculateTotal(input) {
            const row = input.closest('tr');
            const quantite = parseFloat(row.querySelector('.quantite').value) || 0;
            const prixPropose = parseFloat(row.querySelector('.prix-propose').value) || 0;
            const remise = parseFloat(row.querySelector('.remise').value) || 0;
            
            const total = quantite * prixPropose * (1 - remise/100);
            row.querySelector('.total-ligne').textContent = total.toFixed(2) + ' DH';
            
            calculateTotals();
        }

        function calculateTotals() {
            const rows = document.querySelectorAll('#devisTable tbody tr');
            let totalHT = 0;
            
            rows.forEach(row => {
                const prixTotalText = row.querySelector('.total-ligne').textContent;
                const prixTotal = parseFloat(prixTotalText.replace(' DH', '')) || 0;
                totalHT += prixTotal;
            });
            
            const totalTVA = totalHT * tvaRate;
            const totalTTC = totalHT + totalTVA;
            
            document.getElementById('totalHT').textContent = totalHT.toFixed(2) + ' DH';
            document.getElementById('totalTVA').textContent = totalTVA.toFixed(2) + ' DH';
            document.getElementById('totalTTC').textContent = totalTTC.toFixed(2) + ' DH';
        }

        function saveDevisItems() {
            const rows = document.querySelectorAll('#devisTable tbody tr');
            const items = [];
            
            rows.forEach(row => {
                const articleId = row.querySelector('.article-id').value;
                const designation = row.querySelector('.designation').value;
                const fournisseur = row.querySelector('.fournisseur').value;
                const quantite = row.querySelector('.quantite').value;
                const prixPropose = row.querySelector('.prix-propose').value;
                const remise = row.querySelector('.remise').value;
                
                if (designation && quantite && prixPropose) {
                    items.push({
                        article_id: articleId,
                        designation: designation,
                        fournisseur: fournisseur,
                        quantite: parseFloat(quantite),
                        prix_propose: parseFloat(prixPropose),
                        remise: parseFloat(remise) || 0
                    });
                }
            });
            
            if (items.length === 0) {
                alert('Veuillez ajouter au moins un article au devis.');
                return;
            }
            
            const saveBtn = document.getElementById('enregistrerBtn');
            saveBtn.textContent = 'Enregistrement...';
            saveBtn.disabled = true;
            
            fetch('php/save_devis_items.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({items: items, devis_id: devisId, csrf_token: csrfToken})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Articles sauvegardés avec succès !');
                    calculateTotals();
                } else {
                    alert('Erreur lors de la sauvegarde: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Erreur lors de la sauvegarde');
            })
            .finally(() => {
                saveBtn.textContent = 'Enregistrer';
                saveBtn.disabled = false;
            });
        }

        // Calculate totals on page load
        document.addEventListener('DOMContentLoaded', function() {
            calculateTotals();
        });
    </script>
    <script src="js/dashboard.js"></script>
</body>
</html>