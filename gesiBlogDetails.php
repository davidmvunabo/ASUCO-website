<?php 
    require_once "./PageHost/bd.php";
    require_once "./functions.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo "Asuco"."Blog".$_GET['id']; ?></title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" type="flaticon" href="./PageHost/images/Logo-gesi.png">
    <link rel="stylesheet" href="./style/index.css">
    <link rel="stylesheet" href="./gesiBlogDetails.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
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
            <li><a href="" class="btne">Faire un don</a></li>
            <!-- <li><div id="google_translate_element"></div></li> -->

          </ul>
            
          </div>
          <div class="toogle_menu"></div>
        </div>
      </header>
    
    <section id="blog-image" class="boitesP">
        <?php 
            if (isset($_GET['id'])) {
                # code...
                $id=$_GET['id'];
                $req="SELECT * FROM edition WHERE id=:id";
                $stmt=$pdo->prepare($req);
                $stmt->bindParam(':id',$id);
                $stmt->execute();
                $articles=$stmt->fetchAll();

                foreach ($articles as $article) {
                    # code...
                
        ?>
        <div class="top">
            <h1>
                <?php echo $article['titre']?>
            </h1>
            <div class="cont">
                <p class="badge"><?php echo $article['statut']?></p>
                <p class="badge1">Publié le <?php echo $article['date']?></p>
            </div>
        </div>
        <div class="bottom">
            <img src="./PageHost/images/<?php echo $article['image']?>" alt="">
        </div>

    </section>
    <div class="box">
        <a href="<?php whatsapp()?>"><i class='bx d2 bxl-whatsapp' ></i></a>
        <a href="mailto:<?php Email()?>"><i class='bx d3 bxl-gmail' ></i></a>
        <!-- <img src="./PageHost/images/Logo-gesi.png" alt=""> -->
    </div>
    <section id="SecParagraphe" class="contentPages">
        <div class="paragraphe">
            <p><?php echo $article['paragraphe1']?></p>
        </div>
        <div class="paragraphe">
            <p><?php echo $article['paragraphe2']?></p>
        </div>
        <div class="paragraphe">
            <p><?php echo $article['paragraphe3']?></p>
        </div>
        <div class="paragraphe">
            <p><?php echo $article['paragraphe4']?></p>
        </div>
        <div class="paragraphe">
            <p><?php echo $article['paragraphe5']?></p>
        </div>
        
        <?php
            }
        }
    ?> 
    </section>
    <h2 class="h2"> Lire d'autres articles</h2>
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
            <a href="<?php linkedin();  ?>"><i class="bx bxl-youtube"></i></a>
            <a href="<?php linkedin();  ?>"><i class="bx bxl-twitter"></i></a>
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