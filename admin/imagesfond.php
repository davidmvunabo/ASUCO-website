<?php 

    session_start();

    if (!$_SESSION['password']) {
        # code...
        header('Location:../login.php');
    }
    require_once("../PageHost/bd.php");
    if (isset($_POST['ajoute'])) {
        # code...
        if (isset($_FILES['fond'])) {
            # code...
            $image = $_FILES['fond'];
            $fileName=$image['name'];
            $fileTmpName=$image['tmp_name'];
            $fileSize = $image["size"];
            $fileError=$image['error'];
            //verification du format
            $fileExt=strtolower(pathinfo($fileName,PATHINFO_EXTENSION));
            if ($fileExt=='jpg'|| $fileExt=='png') {
                if ($fileError===0) {
                    if (true) {
                        # code...
                        //nom unique pour le fichier
                        $fileDestination=uniqid().'_'.$fileName;
                        //deplacement du fichier vers la destination
                        move_uploaded_file($fileTmpName,'../PageHost/images/'.$fileDestination);
                        // Insertion dans la base de données
                        $req = "UPDATE fondimage SET image=:fileDestination WHERE id=1";
                        $stmt=$pdo->prepare($req);
                        $stmt->bindParam(':fileDestination',$fileDestination);
                        $stmt->execute();
                        header('location:index.php');
                    }
                }
            }
        }else {
            echo 'erreur d\'image';
        }
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASUCO IMAGE</title>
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
                        <span class="title">ASUCO-IMAGE</span>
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

               
                
            </div>
            <!-- =====================cards====================== -->
            
            
            <!-- ===================== order details list=========================== -->
            
            
            <div class="details">
                <div class="recentOrders">
                    
                    <div class="cardHeader">
                        <h2>Inserer une image de fond</h2>
                        
                    </div>

                </div>
                <div class="form">
                
                <form class="form" method="post" enctype="multipart/form-data">
                    <div class="element">
                        <label for="images" id="img" class="label"> <ion-icon name="image-outline"></ion-icon><p id="Imagelabel">Choisir une image de fond</p></label>
                        <input type="file" name="fond" id="images" >
                    </div>
                    <div class="element">
                        <button type="submit" name="ajoute">Ajouter une image de fond</button>
                    </div>
                </form>

                </div>
            
            </div>
    <script src="./assets/js/main.js"></script>
    <script src="./assets/js/images.js"></script>
    <script src="./assets/js/images2.js"></script>
    <script src="./assets/js/opeClose.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>