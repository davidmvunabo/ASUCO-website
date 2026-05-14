<?php
header('Content-Type: application/json');

require_once './PageHost/bd.php'; // Include your database connection file

try {
  
    // Récupérer uniquement les articles avec photo
    $stmt = $pdo->query("SELECT 
                            id, 
                            titre AS title, 
                            image AS image_path, 
                            paragraphe1 AS description, 
                            statut AS category, 
                            date AS created_at 
                          FROM edition 
                          WHERE image IS NOT NULL AND image != '' 
                          ORDER BY date DESC");
    $photos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($photos);
} catch(PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}


?>