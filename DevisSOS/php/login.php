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
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
} else {
    $email = $input['email'] ?? '';
    $password = $input['password'] ?? '';
}

if (empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Email et mot de passe requis']);
    exit;
}

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    // Get user with client info
    $stmt = $pdo->prepare("
        SELECT 
            ac.id_client,
            ac.email,
            ac.mot_de_passe,
            c.nom,
            c.addresse,
            c.ice,
            c.tel
        FROM authentification_client ac
        INNER JOIN client c ON ac.id_client = c.id_client
        WHERE ac.email = :email
    ");
    
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['mot_de_passe'])) {
        // Update last login
        $updateStmt = $pdo->prepare("UPDATE authentification_client SET dernier_login = NOW() WHERE id_client = :id");
        $updateStmt->bindParam(':id', $user['id_client']);
        $updateStmt->execute();
        
        // Set session variables
        $_SESSION['user_id'] = $user['id_client'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['nom'];
        
        echo json_encode([
            'success' => true,
            'message' => 'Connexion réussie',
            'redirect' => 'dashboard.php'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Email ou mot de passe incorrect']);
    }
    
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur de base de données: ' . $e->getMessage()]);
}
?>
