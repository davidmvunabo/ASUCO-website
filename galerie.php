<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galerie ASUCO</title>
    <link rel="stylesheet" href="styles1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <a href="index.php" class="btn">Home</a>
    <header>
        <h1>Galerie Photo Asuco</h1>
        <div class="filter-controls">
            <select id="category-filter">
                <option value="all">Toutes les catégories</option>
                <?php
                // Connexion à la base de données
                require_once './PageHost/bd.php';
                
                    
                    // Récupérer les catégories distinctes
                    $stmt = $pdo->query("SELECT DISTINCT statut FROM edition WHERE image IS NOT NULL AND image != ''");
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo '<option style="color:#000;" value="'.htmlspecialchars($row['statut']).'">'.htmlspecialchars($row['statut']).'</option>';
                    }
                ?>
            </select>
            <input type="text" id="search-input" placeholder="Rechercher...">
        </div>
    </header>

    <main>
        <div class="gallery-container" id="gallery-container">
            <!-- Les photos seront chargées ici via JavaScript -->
        </div>
    </main>

    <div class="lightbox" id="lightbox">
        <span class="close-btn" id="close-btn">&times;</span>
        <img class="lightbox-img" id="lightbox-img">
        <div class="lightbox-nav">
            <button id="prev-btn"><i class="fas fa-chevron-left"></i></button>
            <button id="next-btn"><i class="fas fa-chevron-right"></i></button>
        </div>
        <div class="photo-info" id="photo-info"></div>
    </div>

    <script src="script3.js"></script>
</body>
</html>