<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || !isset($_SESSION['current_devis_id'])) {
    echo json_encode(['success' => false, 'message' => 'Session invalide']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Database();
    $pdo = $database->getConnection();
    
    try {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['items']) || !is_array($input['items'])) {
            echo json_encode(['success' => false, 'message' => 'Données invalides']);
            exit();
        }
        
        $devis_id = $_SESSION['current_devis_id'];
        
        $pdo->beginTransaction();
        
        // Delete existing items
        $deleteStmt = $pdo->prepare("DELETE FROM ligne_devis WHERE id_devis = :id_devis");
        $deleteStmt->bindParam(':id_devis', $devis_id);
        $deleteStmt->execute();
        
        // Insert new items
        foreach ($input['items'] as $item) {
            // Get the article reference from user input or generate one
            $article_reference = !empty($item['article_id']) ? $item['article_id'] : 'ART-' . time() . '-' . rand(100, 999);
            
            // Try to find existing article by designation to get the database ID
            $articleStmt = $pdo->prepare("SELECT id_article FROM article WHERE designation = :designation LIMIT 1");
            $articleStmt->bindParam(':designation', $item['designation']);
            $articleStmt->execute();
            $existingArticle = $articleStmt->fetch();
            
            if ($existingArticle) {
                $db_article_id = $existingArticle['id_article'];
            } else {
                // Create new article entry
                $insertArticleStmt = $pdo->prepare("INSERT INTO article (designation, id_fournisseur) VALUES (:designation, NULL)");
                $insertArticleStmt->bindParam(':designation', $item['designation']);
                $insertArticleStmt->execute();
                $db_article_id = $pdo->lastInsertId();
            }
            
            // Insert into ligne_devis with all the information stored directly
            $insertStmt = $pdo->prepare("
                INSERT INTO ligne_devis (
                    id_devis, 
                    id_article, 
                    article_reference, 
                    designation, 
                    fournisseur_nom, 
                    quantite, 
                    prix_propose, 
                    remise
                ) VALUES (
                    :id_devis, 
                    :id_article, 
                    :article_reference, 
                    :designation, 
                    :fournisseur_nom, 
                    :quantite, 
                    :prix_propose, 
                    :remise
                )
            ");
            
            $insertStmt->bindParam(':id_devis', $devis_id);
            $insertStmt->bindParam(':id_article', $db_article_id);
            $insertStmt->bindParam(':article_reference', $article_reference);
            $insertStmt->bindParam(':designation', $item['designation']);
            $insertStmt->bindParam(':fournisseur_nom', $item['fournisseur']);
            $insertStmt->bindParam(':quantite', $item['quantite']);
            $insertStmt->bindParam(':prix_propose', $item['prix_propose']);
            $insertStmt->bindParam(':remise', $item['remise']);
            
            $insertStmt->execute();
        }
        
        $pdo->commit();
        echo json_encode(['success' => true, 'message' => 'Devis sauvegardé avec succès']);
        
    } catch(PDOException $e) {
        $pdo->rollback();
        echo json_encode(['success' => false, 'message' => 'Erreur de base de données: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
}
?>
