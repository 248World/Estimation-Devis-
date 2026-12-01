<?php
// File: C:\xampp\htdocs\DevisSOS34\php\add_client_final.php
// Description: Ajoute un client final dans la table client_final et renvoie une réponse JSON
// Date: 26/05/2025

// Désactiver l’affichage des erreurs pour éviter de corrompre le JSON
ini_set('display_errors', 0);
error_reporting(E_ALL);

// Définir l’en-tête JSON
header('Content-Type: application/json; charset=UTF-8');

// Démarrer la session
session_start();
require_once '../config/database.php';

// Vérifier si l’utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Utilisateur non connecté']);
    exit;
}

// Vérifier la méthode HTTP
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

// Connexion à la base de données
try {
    $database = new Database();
    $pdo = $database->getConnection();

    // Vérifier si la colonne 'ice' existe
    $stmt = $pdo->query("SHOW COLUMNS FROM client_final LIKE 'ice'");
    if ($stmt->rowCount() === 0) {
        echo json_encode(['success' => false, 'message' => 'La colonne ICE n\'existe pas dans la table client_final']);
        exit;
    }

    // Récupérer les données JSON
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    // Vérifier si les données JSON sont valides
    if (json_last_error() !== JSON_ERROR_NONE) {
        echo json_encode(['success' => false, 'message' => 'Données JSON invalides']);
        exit;
    }

    // Vérifier le champ 'nom'
    if (!isset($data['nom']) || empty(trim($data['nom']))) {
        echo json_encode(['success' => false, 'message' => 'Le nom du client est requis']);
        exit;
    }

    // Nettoyer les données
    $nom = trim($data['nom']);
    $addresse = isset($data['addresse']) ? trim($data['addresse']) : null;
    $tel = isset($data['tel']) ? trim($data['tel']) : null;
    $ice = isset($data['ice']) ? trim($data['ice']) : null;

    // Préparer et exécuter la requête
    $stmt = $pdo->prepare("INSERT INTO client_final (nom, addresse, tel, ice) VALUES (:nom, :addresse, :tel, :ice)");
    $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
    $stmt->bindValue(':addresse', $addresse, PDO::PARAM_STR);
    $stmt->bindValue(':tel', $tel, PDO::PARAM_STR);
    $stmt->bindValue(':ice', $ice, PDO::PARAM_STR);

    if ($stmt->execute()) {
        $client_id = $pdo->lastInsertId();
        echo json_encode([
            'success' => true,
            'message' => 'Client final ajouté avec succès',
            'id' => $client_id,
            'nom' => $nom
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Échec de l\'insertion dans la base de données']);
    }

} catch (PDOException $e) {
    error_log("Erreur PDO dans add_client_final.php : " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur de base de données']);
} catch (Exception $e) {
    error_log("Erreur générale dans add_client_final.php : " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur serveur']);
}

exit;
?>