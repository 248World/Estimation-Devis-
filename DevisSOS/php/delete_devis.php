<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
$devis_id = isset($input['devis_id']) ? (int)$input['devis_id'] : 0;

if (!$devis_id) {
    echo json_encode(['success' => false, 'message' => 'ID de devis invalide']);
    exit();
}

$database = new Database();
$db = $database->getConnection();

try {
    // Start transaction
    $db->beginTransaction();

    // Delete related ligne_devis entries first
    $query = "DELETE FROM ligne_devis WHERE id_devis = :devis_id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':devis_id', $devis_id);
    $stmt->execute();

    // Delete the devis
    $query = "DELETE FROM devis WHERE id_devis = :devis_id AND id_client = :user_id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':devis_id', $devis_id);
    $stmt->bindParam(':user_id', $_SESSION['user_id']);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $db->commit();
        echo json_encode(['success' => true, 'message' => 'Devis supprimé avec succès']);
    } else {
        $db->rollBack();
        echo json_encode(['success' => false, 'message' => 'Devis non trouvé ou non autorisé']);
    }
} catch(PDOException $e) {
    $db->rollBack();
    error_log("Error deleting devis: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression']);
}
?>