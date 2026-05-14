<?php 
    require_once "./PageHost/bd.php";
    require_once "./functions.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Asuco apropos</title>
    <link
      href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css"
      rel="stylesheet"
    />
    <link rel="icon" type="flaticon" href="./PageHost/images/Logo-gesi.png" />
    <link rel="stylesheet" href="./style/index.css"/>
    <link rel="stylesheet" href="apropos.css">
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
    <section class="about">
        <h2>Asuco Asbl</h2>
        <p>
            Nous sommes une organisation à but non lucratif, à caractère humanitaire,
             non confessionnelle, non politique et non militaire, créee en 2016 à l'Est de la République 
             Démocratique du Congo. ASUCO vise à combattre la violence sous toutes ses formes et à créer un monde où 
             chaque personne exerce et jouit de la plénitude de ses droits et faveurs. Elle s'adresse aux enfants, aux jeunes, aux femmes et à toutes 
             les communautés vivant dans un contexte d'instabilité grandissante.
        </p>
        <p>
            Association "UGEUZI Congo Change" <span>ASUCO Asbl</span> est une organisation de droit congolais, autorisées à fonctionner sur toute l'étendue de la RDC sous le numéro F.92/42.755, avec l'arrêté n° 
            01/408/CAB/GP-NK/2019. Elle paye ses impots sous le numéro A2180833L. Elle est ouverte à toute personne sans aucune discrimination et cela par adhésion volontaire.
        </p>
    </section>
    <section class="vision2">
        <div class="left2">
            <div class="element2">
                <div class="image2">
                    <i class='bx bx-map-alt'></i>                
                </div>
                <div class="box2">
                    <h2>Vision</h2>
                    <p>
                        Bâtir un monde où chaque personne exerce
                        et jouit de la plénitude de ses droits et faveurs sans 
                        récourir à la violence.
                    </p>
                </div>
            </div>
            <div class="element2">
                <div class="image2">
                    <i class='bx bx-layer'></i>
                </div>
                <div class="box2">
                    <h2>Principe</h2>
                    <p>
                        Servir mon pays à travers mon prochain.
                    </p>
                </div>
            </div>
            <div class="element2">
                <div class="image2">
                    <i class='bx bx-line-chart'></i>
                </div>
                <div class="box2">
                    <h2>Nos Obectifs</h2>
                    <p>
                        Promouvoir l'éducation et les droits des enfants en leur procurant un environnement protecteur favorable pour leur épanouissement.
                    </p>
                    <p>
                        Accompagner la femme ainsi que les jeunes dans leur processus d'autonomisation, leur participation aux instances de prises des décisions et pour la jouissance et l'exercice de leurs droits
                    </p>
                </div>
            </div>
            
        </div>
        <div class="right2">
            <div class="element2">
                <div class="image2">
                    <i class='bx bx-git-compare'></i>
                </div>
                <div class="box2">
                    <h2>Nos Valeurs</h2>
                    <p>
                        Altruisme, service, Utilité, Compétence et Ordre.
                    </p>
                </div>
            </div>
            <div class="element2">
                <div class="image2">
                    <i class='bx bx-trophy'></i>
                </div>
                <div class="box2">
                    <h2>Notre Mission</h2>
                    <p>
                        Aider toute personne à devenir la solution à ses propres 
                        problèmes et au problèmes de sa communauté en rendant service au prochain.
                    </p>
                </div>
            </div>
            <div class="element2">
                <div class="image2">
                    <i class='bx bx-poll'></i>
                </div>
                <div class="box2">
                    <h2>Nos programmes</h2>
                    <ul>
                        <li>Education et protection de l'enfance</li>
                        <li>Entrepreneuriat et Métiers</li>
                        <li>Genre et autonomisation de la femme</li>
                    </ul>
                </div>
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
      <div class="boites2 ">
        <div class="contact ">
          <h2>Nous Contacter</h2>
          <p>
            51, Av.Maendeleo,Q.Majengo,C.Karisimbi,Ville de Goma,NK_RDC 
          </p>
        </div>
        <div class="adress ">
          <p><span class="icon">📞</span> <?php Numero()?></p>
          <p><span class="icon">✉️</span> <?php Email()?></p>
        </div>

        <div class="reseau ">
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
    <script src="./menu.js"></script>
    


  </body>
</html>
</body>
</html>