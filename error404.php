<?php
    require_once "./PageHost/bd.php";
    require_once "./functions.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERREUR 404</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" type="flaticon" href="./PageHost/images/Logo-gesi.png">
    <link rel="stylesheet" href="./index.css">
    <link rel="stylesheet" href="./gesiBlogDetails.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
</head>
<body>
    <header>
        <div class="nav">
          <a href="#" class="logo">Asu<span>co</span></a>
          <div class="headerBox">
            <ul class="navbar">
              <li><a href="./index.php">Accueil</a></li>
              <li><a href="./index.php#who">A propos</a></li>
              <li><a href="./index.php#realisation">Blog</a></li>
              <li><a href="./contact.php" class="btn">contact</a></li>
            </ul>
            
          </div>
          <div class="toogle_menu"></div>
        </div>
    </header>
    <div class="error">
        <p><span>404</span> la page est introuvable sur le serveur</p>
    </div>
    <footer>
      
      <div class="boites2 element">
        <div class="contact element">
          <h2>Nous Contacter</h2>
          <p>
            Nous sommes basée au sein de l'univérsité libre des pays de grands
            lacs | ULPGL-GOMA | NORD-KIVU | 0069 | CD
          </p>
        </div>
        <div class="adress element">
          <p><span class="icon">📞</span> <?php Numero()?></p>
          <p><span class="icon">✉️</span> <?php Email()?></p>
        </div>

        <div class="reseau element">
          <div class="left">
            <p>&copy; GesiTech, Goma, RDC</p>
          </div>
          <div class="icon">
            <a href="<?php facebook();  ?>"><i class="bx bxl-facebook"></i></a>
            <a href="<?php linkedin();  ?>"><i class="bx bxl-linkedin"></i></a>
          </div>
        </div>
      </div>
    </footer>
        <script src="./onScroll.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
            <script src="./script2.js"></script>
            <script src="./menu.js"></script>
</body>
</html>