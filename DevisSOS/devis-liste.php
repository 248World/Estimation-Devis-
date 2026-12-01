<?php
session_start();
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.html");
    exit();
}

$database = new Database();
$db = $database->getConnection();

// Get user's devis with total calculations
try {
    $query = "SELECT d.*, cf.nom as client_final_nom,
                     COALESCE(SUM(ld.quantite * ld.prix_propose * (1 - ld.remise/100)), 0) as total_ht
              FROM devis d 
              LEFT JOIN client_final cf ON d.id_client_final = cf.id_client_final 
              LEFT JOIN ligne_devis ld ON d.id_devis = ld.id_devis
              WHERE d.id_client = :user_id 
              GROUP BY d.id_devis
              ORDER BY d.id_devis DESC";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $_SESSION['user_id']);
    $stmt->execute();
    $devisList = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Calculate Total TTC for each devis
    foreach ($devisList as &$devis) {
        $total_ht = $devis['total_ht'];
        $total_tva = $total_ht * 0.20; // 20% TVA
        $devis['total_ttc'] = $total_ht + $total_tva;
    }
} catch(PDOException $exception) {
    $devisList = [];
    error_log("Error fetching devis: " . $exception->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Devis</title>
    <link rel="shortcut icon" href="img/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="page-container">
        <div class="sidebar">
            <div class="sidebar-header">
                <h1 class="d1">DEVIS</h1>
            </div>
            <div class="sidebar-main">
                <div class="logo-container">
                    <div class="logo-box">
                        <img src="img/logo.png" alt="" class="logo-image">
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
                    
                </div>
                <div class="user-info">
                    <a href="php/logout.php" class="logout-button">Déconnexion</a>
                </div>
            </div>
            <div class="table-container">
                <h2>Liste des Devis</h2>
                <a href="devis-form.php" class="add-button">+ Nouveau Devis</a>
                
                <?php if (empty($devisList)): ?>
                    <div style="text-align: center; padding: 40px; color: #666;">
                        <p>Aucun devis trouvé.</p>
                        <a href="devis-form.php" class="button primary">Créer votre premier devis</a>
                    </div>
                <?php else: ?>
                    <table id="devisTable">
                        <thead>
                            <tr>
                                <th>Numéro</th>
                                <th>Date</th>
                                <th>Client Final</th>
                                <th>Objet</th>
                                <th>Total TTC</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($devisList as $devis): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($devis['numero_devis']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($devis['date_devis'])); ?></td>
                                <td><?php echo htmlspecialchars($devis['client_final_nom'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($devis['objet'] ?? 'N/A'); ?></td>
                                <td><?php echo number_format($devis['total_ttc'], 2); ?> DH</td>
                                <td>Brouillon</td>
                                <td>
                                    <a href="view-devis.php?id=<?php echo $devis['id_devis']; ?>" class="btn-action">Voir</a>
                                    <a href="edit-devis.php?id=<?php echo $devis['id_devis']; ?>" class="btn-action">Modifier</a>
                                    <button onclick="deleteDevis(<?php echo $devis['id_devis']; ?>)" class="btn-action btn-danger">Supprimer</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        function deleteDevis(devisId) {
            if (confirm('Êtes-vous sûr de vouloir supprimer ce devis ?')) {
                fetch('php/delete_devis.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        devis_id: devisId
                    })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        alert('Devis supprimé avec succès !');
                        location.reload();
                    } else {
                        alert('Erreur: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Erreur lors de la suppression: ' + error.message);
                });
            }
        }
    </script>
    <script src="js/dashboard.js"></script>
</body>
</html>