<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['current_devis_id'])) {
    header('Location: devis-form.php');
    exit();
}

$database = new Database();
$pdo = $database->getConnection();

// Get articles and suppliers
try {
    $stmt = $pdo->query("
        SELECT a.id_article, a.designation, f.nom as fournisseur_nom, f.id_fournisseur
        FROM article a
        LEFT JOIN fournisseur f ON a.id_fournisseur = f.id_fournisseur
        ORDER BY a.designation
    ");
    $articles = $stmt->fetchAll();
} catch(PDOException $e) {
    $articles = [];
}

// Get existing devis items if editing
$existing_items = [];
try {
    $stmt = $pdo->prepare("
        SELECT ld.*, a.designation, f.nom as fournisseur_nom 
        FROM ligne_devis ld
        LEFT JOIN article a ON ld.id_article = a.id_article
        LEFT JOIN fournisseur f ON a.id_fournisseur = f.id_fournisseur
        WHERE ld.id_devis = :id_devis
    ");
    $stmt->bindParam(':id_devis', $_SESSION['current_devis_id']);
    $stmt->execute();
    $existing_items = $stmt->fetchAll();
} catch(PDOException $e) {
    // No existing items
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Articles du Devis</title>
    <link rel="shortcut icon" href="img/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="css/styles.css">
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
                    <a href="devis-form.php" class="menu-item active">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                            <polyline points="10 9 9 9 8 9"></polyline>
                        </svg>
                        Nouveau devis
                    </a>
                    <a href="devis-liste.php" class="menu-item">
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
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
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
                </div>
                <div class="user-info">
                    <span class="user-name">Bonjour, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    <a href="php/logout.php" class="logout-button">Déconnexion</a>
                </div>
            </div>
            <div class="table-container">
                <h2>Articles du Devis
                    <button class="add-button" onclick="addRow()">+ Ajouter une ligne</button>
                </h2>
                <table id="devisTable">
                    <thead>
                        <tr>
                            <th>Article</th>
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
                        <?php foreach($existing_items as $item): ?>
                        <tr>
                            <td><input type="text" class="article-id" value="<?php echo htmlspecialchars($item['id_article'] ?? ''); ?>" placeholder="Réf. article"></td>
                            <td><input type="text" class="designation" value="<?php echo htmlspecialchars($item['designation'] ?? ''); ?>" placeholder="Entrez la désignation"></td>
                            <td><input type="text" class="fournisseur" value="<?php echo htmlspecialchars($item['fournisseur_nom'] ?? ''); ?>" placeholder="Entrez le fournisseur"></td>
                            <td><input type="number" class="quantite" value="<?php echo (int)$item['quantite']; ?>" step="1" min="0" onchange="calculateTotal(this)" placeholder="0"></td>
                            <td><input type="number" class="prix-propose" value="<?php echo $item['prix_propose']; ?>" step="0.01" min="0" onchange="calculateTotal(this)" placeholder="0.00"></td>
                            <td><input type="number" class="remise" value="<?php echo $item['remise']; ?>" step="0.01" min="0" max="100" onchange="calculateTotal(this)" placeholder="0"></td>
                            <td class="total-ligne"><?php echo number_format($item['quantite'] * $item['prix_propose'] * (1 - $item['remise']/100), 2); ?> DH</td>
                            <td><button class="btn-action" style="background: rgb(110, 1, 1); color: white;" onclick="removeRow(this)">Supprimer</button></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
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
                    <a href="devis-form.php" class="button precedent">Précédent</a>
                    <button type="button" class="button enregistrer" onclick="saveDevis()">Enregistrer et Aperçu</button>
                </div>
            </div>
        </div>
    </div>
    <script src="js/dashboard.js"></script>
    <script>
        function addRow() {
            const tbody = document.querySelector('#devisTable tbody');
            const row = document.createElement('tr');
            row.innerHTML = `
                <td><input type="text" class="article-id" placeholder="Réf. article"></td>
                <td><input type="text" class="designation" placeholder="Entrez la désignation"></td>
                <td><input type="text" class="fournisseur" placeholder="Entrez le fournisseur"></td>
                <td><input type="number" class="quantite" value="1" step="1" min="0" onchange="calculateTotal(this)" placeholder="0"></td>
                <td><input type="number" class="prix-propose" value="0" step="0.01" min="0" onchange="calculateTotal(this)" placeholder="0.00"></td>
                <td><input type="number" class="remise" value="0" step="0.01" min="0" max="100" onchange="calculateTotal(this)" placeholder="0"></td>
                <td class="total-ligne">0.00 DH</td>
                <td><button class="btn-action" style="background: rgb(110, 1, 1); color: white;" onclick="removeRow(this)">Supprimer</button></td>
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
            const quantiteInput = row.querySelector('.quantite');
            let quantite = parseInt(quantiteInput.value) || 0;

            // Force integer value
            if (quantiteInput.value !== quantite.toString()) {
                quantiteInput.value = quantite;
            }

            const prix = parseFloat(row.querySelector('.prix-propose').value) || 0;
            const remise = parseFloat(row.querySelector('.remise').value) || 0;

            const total = quantite * prix * (1 - remise/100);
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

            const totalTVA = totalHT * 0.20; // 20% TVA
            const totalTTC = totalHT + totalTVA;

            document.getElementById('totalHT').textContent = totalHT.toFixed(2) + ' DH';
            document.getElementById('totalTVA').textContent = totalTVA.toFixed(2) + ' DH';
            document.getElementById('grandTotal').textContent = totalTTC.toFixed(2) + ' DH';
        }

        function saveDevis() {
            const rows = document.querySelectorAll('#devisTable tbody tr');
            const items = [];

            rows.forEach(row => {
                const articleId = row.querySelector('.article-id').value.trim();
                const designation = row.querySelector('.designation').value.trim();
                const fournisseur = row.querySelector('.fournisseur').value.trim();
                const quantite = row.querySelector('.quantite').value;
                const prix = row.querySelector('.prix-propose').value;
                const remise = row.querySelector('.remise').value;

                if (designation && quantite && prix) {
                    items.push({
                        article_id: articleId,
                        designation: designation,
                        fournisseur: fournisseur,
                        quantite: parseInt(quantite) || 0,
                        prix_propose: parseFloat(prix),
                        remise: parseFloat(remise) || 0
                    });
                }
            });

            if (items.length === 0) {
                alert('Veuillez ajouter au moins un article au devis.');
                return;
            }

            const saveBtn = document.querySelector('.button.enregistrer');
            const originalText = saveBtn.textContent;
            saveBtn.textContent = 'Enregistrement...';
            saveBtn.disabled = true;

            fetch('php/save_devis_items.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({items: items})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'apercu.php';
                } else {
                    alert('Erreur: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Erreur lors de la sauvegarde');
            })
            .finally(() => {
                saveBtn.textContent = originalText;
                saveBtn.disabled = false;
            });
        }

        // Calculate initial totals
        document.addEventListener('DOMContentLoaded', function() {
            calculateGrandTotal();
        });
    </script>
</body>
</html>