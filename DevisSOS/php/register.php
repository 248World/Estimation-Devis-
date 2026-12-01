<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    $nom = $_POST['nom'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $addresse = $_POST['addresse'] ?? '';
    $ice = $_POST['ice'] ?? '';
    $tel = $_POST['tel'] ?? '';
} else {
    $nom = $input['nom'] ?? '';
    $email = $input['email'] ?? '';
    $password = $input['password'] ?? '';
    $addresse = $input['addresse'] ?? '';
    $ice = $input['ice'] ?? '';
    $tel = $input['tel'] ?? '';
}

// Validation
if (empty($nom) || empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Nom, email et mot de passe requis']);
    exit;
}

if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Le mot de passe doit contenir au moins 6 caractères']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Format d\'email invalide']);
    exit;
}

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    // Check if email already exists
    $checkStmt = $pdo->prepare("SELECT id_client FROM authentification_client WHERE email = :email");
    $checkStmt->bindParam(':email', $email);
    $checkStmt->execute();
    
    if ($checkStmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Cet email est déjà utilisé']);
        exit;
    }
    
    $pdo->beginTransaction();
    
    // Insert client
    $clientStmt = $pdo->prepare("
        INSERT INTO client (nom, addresse, ice, tel) 
        VALUES (:nom, :addresse, :ice, :tel)
    ");
    $clientStmt->bindParam(':nom', $nom);
    $clientStmt->bindParam(':addresse', $addresse);
    $clientStmt->bindParam(':ice', $ice);
    $clientStmt->bindParam(':tel', $tel);
    
    if (!$clientStmt->execute()) {
        throw new Exception('Erreur lors de la création du client');
    }
    
    $client_id = $pdo->lastInsertId();
    
    // Insert authentication
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $authStmt = $pdo->prepare("
        INSERT INTO authentification_client (id_client, email, mot_de_passe) 
        VALUES (:id_client, :email, :mot_de_passe)
    ");
    $authStmt->bindParam(':id_client', $client_id);
    $authStmt->bindParam(':email', $email);
    $authStmt->bindParam(':mot_de_passe', $hashedPassword);
    
    if (!$authStmt->execute()) {
        throw new Exception('Erreur lors de la création des identifiants');
    }
    
    $pdo->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Inscription réussie',
        'redirect' => 'connexion.html'
    ]);
    
} catch(PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo json_encode(['success' => false, 'message' => 'Erreur de base de données: ' . $e->getMessage()]);
} catch(Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
