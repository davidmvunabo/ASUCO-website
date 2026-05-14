<?php 
require_once("../PageHost/bd.php");
require_once("../functions.php");
session_start();

if (!$_SESSION['password']) {
    # code...
    header('Location:../login.php');
}

?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASUCO ADMIN</title>
    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="stylesheet" href="./assets/css/edition.css">
    <!-- <link rel="icon" type="flaticon" href="../PageHost/images/Logo-gesi.png" /> -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.js" integrity="sha512-gY25nC63ddE0LcLPhxUJGFxa2GoIyA5FLym4UJqHDEMHjp8RET6Zn/SHo1sltt3WuVtqfyxECP38/daUc/WVEA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>
<body>
    <!--================= Navigation =======================-->
    <div class="container">
        <div class="navigation">
            <ul>
                <li>
                    <a href="#">
                        <ion-icon name="globe-outline"></ion-icon>
                        <span class="title">ASUCO ADMINISTRATION</span>
                    </a>
                </li>
                <li>
                    <a href="./index">
                        <ion-icon name="logo-windows"></ion-icon>
                        <span class="title">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="./edition">
                        <ion-icon name="create-outline"></ion-icon>
                        <span class="title">Edition</span>
                    </a>
                </li>
                <li>
                    <a href="./message">
                        <ion-icon name="chatbox-ellipses-outline"></ion-icon>
                        <span class="title">Messages</span>
                    </a>
                </li>
                <li>
                    <a href="./social">
                        <ion-icon name="share-social-outline"></ion-icon>
                        <span class="title">Liens sociaux</span>
                    </a>
                </li>
                <li>
                    <a href="./abonnes">
                        <ion-icon name="notifications-outline"></ion-icon>
                        <span class="title">Abonnés</span>
                    </a>
                </li>
                
                <li>
                    <a href="./deconnexion">
                        <ion-icon name="exit-outline"></ion-icon>
                        <span class="title">Se déconnecter</span>
                    </a>
                </li>
            </ul>
        </div>
        <!-- ========================main========================== -->
        <div class="main">
            <div class="topbar">
                <div class="toggle">
                    <ion-icon name="menu-outline"></ion-icon>
                </div>

               
                <div class="p">
                    <a href="./imagesfond.php" class="btn"> Ajouter une image de fond</a>
                    <span><?php echo $_SESSION['email'].'  '.'est connecté(e)'?></span>
                </div>

                <div class="user">
                    <?php 
                        $sql=$pdo->prepare("SELECT * FROM fondimage");
                        $sql->execute();
                        $images=$sql->fetchAll();
                        foreach ($images as $image) {
                            # code...
                        
                    ?>
                    <img src="../PageHost/images/<?php echo $image['image']?>" alt="">
                    <?php 
                    }
                    ?>
                    
                </div>
            </div>
            
            
            <!-- =====================cards====================== -->
            <div class="cardBox">
                <div class="card">
                    <div>
                        <div class="numbers">
                            <?php
                     $sql=$pdo->prepare("SELECT *  FROM social");
                     $sql->execute();
                     $rowCount=$sql->rowCount();
                     
                        echo $rowCount;
                     ?> 
                    </div>
                        <div class="cardName">Liens Sociaux</div>
                    </div>
                    <div class="iconBox">
                        <ion-icon name="eye-sharp"></ion-icon>
                    </div>
                </div>
                <div class="card">
                    <div>
                        <div class="numbers">
                           <?php
                     $sql=$pdo->prepare("SELECT *  FROM edition");
                     $sql->execute();
                     $rowCount=$sql->rowCount();
                     
                        echo $rowCount;
                     ?>
                    </div>
                        <div class="cardName">Blog-Evénements</div>
                    </div>
                    <div class="iconBox">
                        <ion-icon name="receipt-sharp"></ion-icon>
                    </div>
                </div>
                
                
            </div>
            <div class="cardBox">
                <div class="card">
                    <div>
                        <div class="numbers">
                            <?php
                     $sql=$pdo->prepare("SELECT *  FROM messagerie");
                     $sql->execute();
                     $rowCount=$sql->rowCount();
                     
                        echo $rowCount;
                     ?> 
                    </div>
                        <div class="cardName">Messages</div>
                    </div>
                    <div class="iconBox">
                        <ion-icon name="mail-sharp"></ion-icon>
                    </div>
                </div>
                <div class="card">
                    <div>
                        <div class="numbers">
                            <?php
                     $sql=$pdo->prepare("SELECT *  FROM abonne");
                     $sql->execute();
                     $rowCount=$sql->rowCount();
                     
                        echo $rowCount;
                     ?>
                    </div>
                        <div class="cardName">Abonnés</div>
                    </div>
                    <div class="iconBox">
                        <ion-icon name="notifications-sharp"></ion-icon>
                    </div>
                </div>
               
                
                
            </div>
           
            <!-- ===================== order details list=========================== -->
            
        </div>
    </div>
    
    <script src="./assets/js/main.js"></script>
    <script src="./assets/js/opeClose.js"></script>
    <script src="./assets/js/images.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>