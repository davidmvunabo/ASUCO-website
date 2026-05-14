<?php 
require_once "./PageHost/bd.php";
include_once "./functions.php";
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Asuco</title>
    <link
      href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css"
      rel="stylesheet"
    />
    <link rel="icon" type="flaticon" href="./logo/image1.png" />
    <link rel="stylesheet" href="./style/index.css"/>
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
    />
  </head>
  <body>
    <header>
      <div class="nav">
        <a href="#" class="logo">Asu<span>co</span></a>
        <div class="headerBox">
          <ul class="navbar">
            <li><a href="./index">Accueil</a></li>
            <li><a href="#who">A propos</a></li>
            <li><a href="#realisation">Blog</a></li>
            <li><a href="galerie.php">Galerie</a></li>
            <li><a href="equipes.php">Equipes</a></li>
            <li><a href="departement.php">Nos departements</a></li>
            <li><a href="./contact" class="btn">contact</a></li>
            <li><a href="" class="btn">Faire un don</a></li>
            <!-- <li><div id="google_translate_element"></div></li> -->

          </ul>
          
        </div>
        <div class="toogle_menu"></div>
      </div>
    </header>

    <div class="box">
      <a href="<?php whatsapp()?>"><i class='bx d2 bxl-whatsapp' ></i></a>
      <a href="mailto:<?php Email()?>"><i class='bx d3 bxl-gmail' ></i></a>
  </div>

    <section id="menu">
      <div class="container swiper">
        <div class="home-wrapper">
          <ul class="card-list swiper-wrapper">
            <?php 
              $req="SELECT * FROM edition";
              $stmt=$pdo->prepare($req);
              $stmt->execute();
              $articles=$stmt->fetchAll();
              foreach ($articles as $article) {
                # code...
              
            ?>
            <li class="card-item swiper-slide">
              <a href="gesiBlogDetails?id=<?php echo $article['id']?>" class="card-link">
                <img
                  src="./PageHost/images/<?php echo $article['image']?>"
                  alt="Card Image"
                  class="card-image"
                />
                <div class="text">
                  <h2>
                    <?php echo $article['titre']?>
                  </h2>
                  <p>A découvrir</p>
                </div>
              </a>
            </li>
            <?php 
            }
            ?>
            
          </ul>
          <!-- <div class="swiper-pagination"></div>
          
          <div class="swiper-slide-button swiper-button-prev"></div>
          <div class="swiper-slide-button swiper-button-next"></div> -->
        </div>
      </div>
    </section>
    <section id="home" class="element">
      <div class="left element">
        <h1>Asuco asbl</h1>
        <p>
          ASUCO : Association <br />UGEUZI Congo Change 
        </p>
        <div class="btn">
          <a href="#" class="button-container">
            <!-- <span class="check-icon">✓</span> -->
            <span class="button-text">Découvrir</span>
            <span class="arrow-icon">↗</span>
          </a>
        </div>
      </div>
      <div class="right element">
      <?php 
              $req="SELECT * FROM fondimage";
              $stmt=$pdo->prepare($req);
              $stmt->execute();
              $articles=$stmt->fetchAll();
              foreach ($articles as $article) {
                # code...
              
            ?>
        <img src="./PageHost/images/<?php echo $article['image']?>" alt="" />
        <?php
              }
        ?>
      </div>
    </section>
    <section id="apropos" class="element">
      
      <div class="S-boites1 element">
        <!-- <h1>Activités</h1> -->
        <ul class="list">
          <li>Asuco Forum</li>
          <li>| Asuco Entrepreneuriat</li>
          <li>| Asuco Enfants</li>
          <li>| Asuco Autonomisation feminine</li>
        </ul>
      </div>
    </section>
    <section id="who" class="element">
      <div class="left element">
        <h1>Qui sommes-nous</h1>
        <div class="content">
          Nous sommes une organisation à but non lucratif, à caractère humanitaire, non confessionnelle, non politique et non militaire, créee en 2016 à 
          l'Est de la République Démocratique du Congo. Elle vise ...
              <p>
                <a href="./apropos" style="padding: 5px 10px; margin-top: 20px; background:#333; color: #fff;">Lire plus</a>
              </p>
        </div>
      </div>
      <div class="right element">
        <h1>Missions</h1>
        <div class="content">
          Aider toute personne à devenir solution à ses propres problèmes et aux problèmes de sa communauté en rendant service au prochain.
        </div>
      </div>
    </section>
    <div class="h222">
      <div class="h22">
        <h2 class="h2">Réalisations</h2>
      </div>
    </div>
    <section id="realisation" class="element">
    <div class="container swiper">
            <div class="card-wrapper">
                <ul class="card-list swiper-wrapper">
                    <?php
                     
                         # code...
                     
                        
                         $requete="SELECT * FROM edition ";
                         $stmtt=$pdo->prepare($requete);
                         $stmtt->execute();
                         $blogs=$stmtt->fetchAll();
                
                         foreach ($blogs as $blog) {
                    ?>
                    <li class="card-item swiper-slide">
                        <a href="gesiblogdetails?id=<?php echo $blog['id']?>" class="card-link">
                            <img src="./PageHost/images/<?php echo $blog['image']?>" alt="Card Image" class="card-image">
                            <p class="badge" style="font-size:16px;"><?php echo $blog['statut']?></p>
                            <h2 class="card-title" style="font-size:17px;"><?php echo $blog['titre']?></h2>
                            <button class="card-button"><i class='bx bx-right-arrow-alt'></i></button>
                        </a>
                    </li>
                    <?php 
                        }
                    ?>
                    
                </ul>
    
                <div class="swiper-pagination"></div>
                <div class="swiper-slide-button swiper-button-prev"></div>
                <div class="swiper-slide-button swiper-button-next"></div>
            </div>
        </div>
    </section>
    <?php include('temoignage.php');?>
    <footer>
      <div class="comment">
        <p>Newsletter</p>
        <?php 
          if (isset($_POST['subscribe'])) {
            # code...
            $email=$_POST['email'];
            $req="INSERT INTO abonne(email)VALUE(:email)";
            $stmt=$pdo->prepare($req);
            $stmt->bindParam(':email',$email);
            $stmt->execute();
            echo" <script> window.location.href=window.location.href;</script>";
          }
        ?>

        <form action="" method="post">
          <input type="email" name="email" placeholder="ex. example@gmail.com">
          <button type="submit" name="subscribe">Subscribe</button>
        </form>
      </div>
      <div class="boites2 element">
        <div class="contact element">
          <h2>Nous Contacter</h2>
          <p>
            51, Av.Maendeleo,Q.Majengo,C.Karisimbi,Ville de Goma,NK_RDC 
          </p>
        </div>
        <div class="adress element">
          <p><span class="icon">📞</span> <?php Numero()?></p>
          <p><span class="icon">✉️</span> <?php Email()?></p>
        </div>

        <div class="reseau element">
          <div class="left">
            <p>&copy; Asuco.<?php echo date('y');?>, Goma, RDC</p>
          </div>
          <div class="icon">
            <a href="<?php facebook();  ?>"><i class="bx bxl-facebook"></i></a>
            <a href="<?php linkedin();  ?>"><i class="bx bxl-linkedin"></i></a>
            <a href="https://www.youtube.com/@asucoasbl5601"><i class="bx bxl-youtube"></i></a>
            <a href="https://twitter.com/AsblAsuco?s=20"><i class="bx bxl-twitter"></i></a>
          </div>
          <div class="icon" style="font-size: 18px; color:#eee;">
            <a href="./politiques.php" style="font-size: 18px; color:#eee;">Nos politiques</a>
            <a href="./rapports.php" style="font-size: 18px; color:#eee;">Nos rapports</a>
          </div>
        </div>
      </div>
    </footer>
    <script src="./onScroll.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="script.js"></script>
    <script src="./menu.js"></script>
    <script type="text/javascript">
      function googleTranslateElementInit() {
        new google.translate.TranslateElement({pageLanguage: 'fr', includedLanguages: 'en,fr', layout: google.translate.TranslateElement.InlineLayout.SIMPLE}, 'google_translate_element');
        new google.translate.TranslateElement({
            pageLanguage: 'fr',
            includedLanguages: 'en,fr',
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
            autoDisplay: false, // Empêche l'affichage de la barre de traduction en haut
            gaTrack: false // Optionnel, désactive le suivi GA pour le widget
        }, 'google_translate_element');
      }
    </script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
    <script>
      function fetchAndUpdateHomeImages() {
          fetch('./get_fond_images.php') // Chemin vers votre nouveau script PHP
              .then(response => response.json())
              .then(data => {
                  if (data.success && data.images) {
                      const container = document.getElementById('dynamicHomeImagesContainer');
                      // Vide le conteneur avant d'ajouter les nouvelles images
                      container.innerHTML = ''; 
                      data.images.forEach(imagePath => {
                          const imgElement = document.createElement('img');
                          imgElement.src = imagePath;
                          imgElement.alt = "Image de fond Gesi-Tech"; // Vous pouvez rendre cet alt dynamique si nécessaire
                          container.appendChild(imgElement);
                      });
                  } else {
                      console.error('Erreur lors de la récupération des images de fond:', data.message);
                  }
              })
              .catch(error => {
                  console.error('Erreur AJAX pour les images de fond:', error);
              });
      }

      // Charger les images au chargement initial de la page
      document.addEventListener('DOMContentLoaded', fetchAndUpdateHomeImages);

      // Mettre à jour les images périodiquement (par exemple, toutes les 10 secondes)
      setInterval(fetchAndUpdateHomeImages, 10000); // 10000 millisecondes = 10 secondes
    </script>



  </body>
</html>
