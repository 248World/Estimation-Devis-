<?php
// File: C:\xampp\htdocs\DevisSOS34\devis-form.php
// Démarrer la session pour gérer les données utilisateur
session_start();
require_once 'config/database.php';

// Vérifier si l'utilisateur est connecté, sinon rediriger vers la page de connexion
if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.html');
    exit();
}

// Initialiser la connexion à la base de données
$database = new Database();
$pdo = $database->getConnection();

// Récupérer la liste des clients finaux depuis la table client_final
try {
    $stmt = $pdo->query("SELECT id_client_final, nom FROM client_final ORDER BY nom");
    $clients_finaux = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $clients_finaux = [];
    error_log("Erreur lors de la récupération des clients finaux : " . $e->getMessage());
}

// Charger les données du formulaire depuis la session, ou initialiser par défaut
$form_data = $_SESSION['devis_form_data'] ?? [
    'client_final' => '',
    'numero_devis' => '',
    'objet' => '',
    'date_devis' => date('Y-m-d')
];

// Gérer les messages d'erreur passés via l'URL
$error_message = '';
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'client_final_required':
            $error_message = 'Veuillez sélectionner un client final.';
            break;
        case 'numero_devis_required':
            $error_message = 'Veuillez entrer un numéro de devis.';
            break;
        case 'save_failed':
            $error_message = 'Erreur lors de l\'enregistrement du devis.';
            break;
        case 'database_error':
            $error_message = 'Erreur de base de données. Veuillez réessayer.';
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <!-- Configuration de la page -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau Devis</title>
    <link rel="shortcut icon" href="img/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        /* Style pour la modale, cachée par défaut */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            align-items: center;
            justify-content: center;
        }
        /* Contenu de la modale */
        .modal-content {
            max-height: 80vh;
            overflow-y: auto;
            background: white;
            padding: 20px;
            border-radius: 5px;
            width: 90%;
            max-width: 500px;
        }
        /* En-tête de la modale */
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        /* Bouton de fermeture */
        .close {
            cursor: pointer;
            font-size: 24px;
            color: #333;
        }
        /* Pied de page de la modale */
        .modal-footer {
            text-align: right;
            margin-top: 15px;
        }
        /* Style pour les messages d'erreur */
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        /* Bouton secondaire */
        .btn-secondary {
            background: #6c757d;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 10px;
        }
        /* Bouton principal */
        .btn-primary {
            background: rgb(110, 1, 1);
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        /* Marge supérieure */
        .mt-1 {
            margin-top: 0.25rem;
        }
    </style>
</head>
<body>
    <!-- Conteneur principal -->
    <div class="page-container">
        <!-- Barre latérale -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h1>NOUVEAU DEVIS</h1>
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
                <!-- Informations de contact -->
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
        <!-- Contenu principal -->
        <div class="main-content">
            <!-- En-tête -->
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
            <!-- Conteneur du formulaire -->
            <div class="form-container">
                <!-- Afficher les messages d'erreur -->
                <?php if ($error_message): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error_message); ?></div>
                <?php endif; ?>
                <!-- Formulaire pour les informations du devis -->
                <form action="php/save_devis_info.php" method="POST">
                    <div class="form-row">
                        <div class="form-column">
                            <h3>Informations du Devis</h3>
                            <!-- Champ pour sélectionner un client final -->
                            <div class="form-group">
                                <label for="client_final">Client final :</label>
                                <select id="client_final" name="client_final" required>
                                    <option value="">Sélectionner un client final</option>
                                    <?php foreach($clients_finaux as $client): ?>
                                        <option value="<?php echo htmlspecialchars($client['id_client_final']); ?>" 
                                            <?php echo $form_data['client_final'] == $client['id_client_final'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($client['nom']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <!-- Bouton pour ouvrir la modale d'ajout de client -->
                                <button type="button" class="btn btn-secondary mt-1" onclick="openClientModal()">
                                    Ajouter un nouveau client final
                                </button>
                            </div>
                            <!-- Champ pour le numéro de devis -->
                            <div class="form-group">
                                <label for="numero_devis">Numéro de devis :</label>
                                <input type="text" id="numero_devis" name="numero_devis" 
                                    value="<?php echo htmlspecialchars($form_data['numero_devis']); ?>" required>
                            </div>
                            <!-- Champ pour l'objet du devis -->
                            <div class="form-group">
                                <label for="objet">Objet :</label>
                                <input type="text" id="objet" name="objet" 
                                    value="<?php echo htmlspecialchars($form_data['objet']); ?>">
                            </div>
                            <!-- Champ pour la date du devis -->
                            <div class="form-group">
                                <label for="date_devis">Date :</label>
                                <input type="date" id="date_devis" name="date_devis" 
                                    value="<?php echo htmlspecialchars($form_data['date_devis']); ?>" required>
                            </div>
                        </div>
                    </div>
                    <!-- Boutons de navigation -->
                    <div class="form-buttons">
                        <a href="dashboard.php" class="button precedent">Précédent</a>
                        <button type="submit" class="button suivant">Suivant</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modale pour ajouter un nouveau client final -->
    <div id="clientModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Ajouter un nouveau client final</h3>
                <!-- Bouton pour fermer la modale -->
                <span class="close" onclick="closeClientModal()">×</span>
            </div>
            <!-- Formulaire pour ajouter un client -->
            <form id="clientForm">
                <div class="form-group">
                    <label for="client_nom">Nom :</label>
                    <input type="text" id="client_nom" name="nom" required>
                </div>
                <div class="form-group">
                    <label for="client_addresse">Adresse :</label>
                    <textarea id="client_addresse" name="addresse" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label for="client_tel">Téléphone :</label>
                    <input type="tel" id="client_tel" name="tel">
                </div>
                <div class="form-group">
                    <label for="client_ice">ICE :</label>
                    <input type="text" id="client_ice" name="ice">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeClientModal()">Annuler</button>
                    <button type="submit" class="btn btn-primary">Ajouter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Scripts JavaScript -->
    <script src="js/dashboard.js"></script>
    <script>
        // Fonction pour ouvrir la modale
        function openClientModal() {
            document.getElementById('clientModal').style.display = 'flex';
        }

        // Fonction pour fermer la modale
        function closeClientModal() {
            document.getElementById('clientModal').style.display = 'none';
        }

        // Gestionnaire pour l'envoi du formulaire d'ajout de client
        document.getElementById('clientForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const data = Object.fromEntries(formData);
            
            // Envoyer les données au serveur via fetch
            fetch('php/add_client_final.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Erreur HTTP ${response.status}: ${response.statusText}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Ajouter le nouveau client au menu déroulant
                    const select = document.getElementById('client_final');
                    const option = document.createElement('option');
                    option.value = data.id;
                    option.textContent = data.nom;
                    option.selected = true;
                    select.appendChild(option);
                    
                    // Fermer la modale et réinitialiser le formulaire
                    closeClientModal();
                    this.reset();
                    alert('Client final ajouté avec succès !');
                } else {
                    alert('Erreur : ' + data.message);
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Erreur lors de l\'ajout du client final : ' + error.message);
            });
        });

        // Fermer la modale en cliquant à l'extérieur
        window.onclick = function(event) {
            const modal = document.getElementById('clientModal');
            if (event.target == modal) {
                closeClientModal();
            }
        }
    </script>
</body>
</html>