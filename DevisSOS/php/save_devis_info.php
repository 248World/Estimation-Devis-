<?php
// File: C:\xampp\htdocs\DevisSOS34\php\save_devis_info.php
// Description: Enregistre les informations du devis dans la base de données
// Date: 26/05/2025

session_start();
require_once '../config/database.php';

// Vérifier si l’utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: ../connexion.html');
    exit;
}

// Vérifier la méthode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../devis-form.php?error=invalid_method');
    exit;
}

// Récupérer et valider les données
$client_final = isset($_POST['client_final']) ? (int)$_POST['client_final'] : 0;
$numero_devis = isset($_POST['numero_devis']) ? trim($_POST['numero_devis']) : '';
$objet = isset($_POST['objet']) ? trim($_POST['objet']) : '';
$date_devis = isset($_POST['date_devis']) ? trim($_POST['date_devis']) : '';

// Valider les champs requis
if ($client_final <= 0) {
    $_SESSION['devis_form_data'] = $_POST;
    header('Location: ../devis-form.php?error=client_final_required');
    exit;
}
if (empty($numero_devis)) {
    $_SESSION['devis_form_data'] = $_POST;
    header('Location: ../devis-form.php?error=numero_devis_required');
    exit;
}
if (empty($date_devis)) {
    $_SESSION['devis_form_data'] = $_POST;
    header('Location: ../devis-form.php?error=date_devis_required');
    exit;
}

// Connexion à la base de données
try {
    $database = new Database();
    $pdo = $database->getConnection();

    // Vérifier si le client final existe
    $stmt = $pdo->prepare("SELECT id_client_final FROM client_final WHERE id_client_final = :id");
    $stmt->bindParam(':id', $client_final, PDO::PARAM_INT);
    $stmt->execute();
    if ($stmt->rowCount() === 0) {
        $_SESSION['devis_form_data'] = $_POST;
        header('Location: ../devis-form.php?error=invalid_client_final');
        exit;
    }

    // Insérer le devis
    $query = "INSERT INTO devis (id_client_final, id_client, numero_devis, objet, date_devis) 
              VALUES (:client_final, :user_id, :numero_devis, :objet, :date_devis)";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':client_final', $client_final, PDO::PARAM_INT);
    $stmt->bindParam(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);
    $stmt->bindParam(':numero_devis', $numero_devis, PDO::PARAM_STR);
    $stmt->bindParam(':objet', $objet, PDO::PARAM_STR);
    $stmt->bindParam(':date_devis', $date_devis, PDO::PARAM_STR);

    if ($stmt->execute()) {
        // Stocker l’ID du devis dans la session
        $_SESSION['current_devis_id'] = $pdo->lastInsertId();
        // Effacer les données du formulaire
        unset($_SESSION['devis_form_data']);
        // Rediriger vers la page suivante (par exemple, ajout d’articles)
        header('Location: ../devis-table.php');
    } else {
        $_SESSION['devis_form_data'] = $_POST;
        header('Location: ../devis-form.php?error=save_failed');
    }
} catch (PDOException $e) {
    error_log("Erreur PDO dans save_devis_info.php : " . $e->getMessage());
    $_SESSION['devis_form_data'] = $_POST;
    header('Location: ../devis-form.php?error=database_error');
}

exit;
?>