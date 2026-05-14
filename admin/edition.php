<?php 

session_start();

if (!$_SESSION['password']) {
    # code...
    header('Location:../login.php');
}
require_once("../PageHost/bd.php");
require_once "../functions.php";
supprim();
if (isset($_POST['ajouter'])) {
    
        $file=$_FILES['image'];
        $fileName=$file['name'];
        $fileTmpName=$file['tmp_name'];
        $fileSize = $file["size"];
        $fileError=$file['error'];
        //verification du format
        $fileExt=strtolower(pathinfo($fileName,PATHINFO_EXTENSION));
        if ($fileExt=='jpg'|| $fileExt=='png') {
            if ($fileError===0) {
                if (true) {
                    //nom unique pour le fichier
                    $fileDestination=uniqid('',true).'_'.$fileName;
                    //deplacement du fichier vers la destination
                    move_uploaded_file($fileTmpName,'../pageHost/images/'.$fileDestination);
                    // Récupération des données du formulaire
                    $titre = $_POST["titre"];
                    $statut= $_POST['statut'];
                    $paragraphe1 = $_POST["paragraphe1"];
                    $paragraphe2 = $_POST["paragraphe2"];
                    $paragraphe3 = $_POST["paragraphe3"];
                    $paragraphe4 = $_POST["paragraphe4"];
                    $paragraphe5 = $_POST["paragraphe5"];
                    
                    
            
                    // Insertion dans la base de données
                    $stmt = $pdo->prepare("INSERT INTO edition (statut,titre,image,paragraphe1,paragraphe2,paragraphe3,paragraphe4,paragraphe5,date) VALUES (?,?,?,?,?,?,?,?,NOW())");
                    $stmt->execute([$statut,$titre,$fileDestination,$paragraphe1,$paragraphe2,$paragraphe3,$paragraphe4,$paragraphe5]);
                    emailsend();
                    header("location: edition.php");
                }
            }
        }

}
?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASUCO Edition</title>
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
                        <span class="title">ASUCO-EDITION</span>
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

               <div class="search">
                    <label for="">
                        <input type="text" id="filtreMois" placeholder="Filtrer par titre">
                    </label>
               </div>
                
            </div>
            <!-- =====================cards====================== -->
            
            <div class="popup">
                <div class="popup-close" onclick="closeLoginForm()">&times;</div>
                <form class="form" method="post" enctype="multipart/form-data">
                    
                    <div class="element">
                        <input type="text"  placeholder="Titre" name="titre">
                    </div>
                    <div class="element">
                        <input type="text"  placeholder="Statut" name="statut">
                    </div>
                    <div class="element">
                        <label for="images" id="img" class="label"> <ion-icon name="image-outline"></ion-icon><p id="Imagelabel">Choisir une image</p></label>
                        <input type="file" id="images" name="image" >
                    </div>
                    
                    
                    <div class="element">
                        <textarea name="paragraphe1" id="" cols="30" rows="10" placeholder="paragraphe1"></textarea>
                    </div>
                    <div class="element">
                        <textarea name="paragraphe2" id="" cols="30" rows="10" placeholder="paragraphe2"></textarea>
                    </div>
                    <div class="element">
                        <textarea name="paragraphe3" id="" cols="30" rows="10" placeholder="paragraphe3"></textarea>
                    </div>
                    <div class="element">
                        <textarea name="paragraphe4" id="" cols="30" rows="10" placeholder="paragraphe4"></textarea>
                    </div>
                    <div class="element">
                        <textarea name="paragraphe5" id="" cols="30" rows="10" placeholder="paragraphe5"></textarea>
                    </div>
                    <div class="element">
                        <button type="submit" name="ajouter">Ajouter</button>
                    </div>
                    
                </form>
            </div>
            <!-- ===================== order details list=========================== -->
            <div class="details">
                <div class="recentOrders">
                    <div class="cardHeader">
                        <h2>Les articles postés</h2>
                        <a href="#" class="btn" onclick="openLoginForm()"> + Ajouter</a>
                    </div>

                    <table id="tableau">
                        <thead>
                            <tr>
                                <td>Id</td>
                                <td>Statut</td>
                                <td>Titre</td>
                                <td>date</td>
                                <td>Action</td>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $req="SELECT * FROM edition";
                                $stmt=$pdo->prepare($req);
                                $stmt->execute();
                                $articles=$stmt->fetchAll();

                                foreach ($articles as $article) {
                                    # code...
                                

                            ?>
                            <tr>
                                <td><?php echo $article['id']?></td>
                                <td><?php echo $article['statut']?></td>
                                <td><?php echo $article['titre']?></td>
                                <td><?php echo $article['date']?></td>
                                <td class="action">
                                    <a href="./modification?id=<?php echo $article['id']?>"><i class='bx a1 bxs-edit'></i></a>
                                    <a href="./edition?id=<?php echo $article['id']?>"><i class='bx a2 bxs-message-square-x'></i></a>
                                </td>
                            </tr>
                            <?php 
                            }
                            ?>
                        
                        
                            
                        </tbody>
                    </table>
                </div>
                
            </div>
            
        </div>
    </div>
    <script>
        document.getElementById('filtreMois').addEventListener('keyup', function() {
            let inputValue = this.value.toLowerCase();
            let rows = document.querySelectorAll('#tableau tbody tr');
            
            rows.forEach(function(row) {
              let dateCell = row.querySelector('td:nth-child(3)');
              let dateValue = dateCell.textContent || dateCell.innerText;
              
              if (dateValue.toLowerCase().indexOf(inputValue) > -1) {
                row.style.display = '';
              } else {
                row.style.display = 'none';
              }
            });
          });
    </script>
    <script src="./assets/js/main.js"></script>
    <script src="./assets/js/images.js"></script>
    <script src="./assets/js/images2.js"></script>
    <script src="./assets/js/opeClose.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>