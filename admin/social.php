 <?php 
require_once("../PageHost/bd.php");
session_start();

if (!$_SESSION['password']) {
    # code...
    header('Location:../login.php');
}
if (isset($_POST['modif'])) {
    # code...
    $option=$_POST['option'];
    $valeur=$_POST['valeur'];
    if($option=='Facebook'){
        $req=$pdo->prepare('UPDATE social SET valeur=:valeur WHERE id=1');
        $req->bindParam(':valeur',$valeur);
        $req->execute();
        header('location:social.php');
    }elseif($option=='Whatsapp'){
        $req=$pdo->prepare('UPDATE social SET valeur=:valeur WHERE id=2');
        $req->bindParam(':valeur',$valeur);
        $req->execute();
        header('location:social.php');
    
    }elseif($option=='Numero'){
        $req=$pdo->prepare('UPDATE social SET valeur=:valeur WHERE id=3');
        $req->bindParam(':valeur',$valeur);
        $req->execute();
        header('location:social.php');
    }
    elseif($option=='Email'){
        $req=$pdo->prepare('UPDATE social SET valeur=:valeur WHERE id=4');
        $req->bindParam(':valeur',$valeur);
        $req->execute();

    }
    elseif($option=='Linkedin'){
        $req=$pdo->prepare('UPDATE social SET valeur=:valeur WHERE id=5');
        $req->bindParam(':valeur',$valeur);
        $req->execute();
        header('location:social.php');
    }
}
?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASUCO liens</title>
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
                        <span class="title">ASUCO-LINKS</span>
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
                        <input type="text" placeholder="Filtrer">
                    </label>
               </div>
                
            </div>
            <!-- =====================cards====================== -->
            <div class="popup">
                <div class="popup-close" onclick="closeLoginForm()">&times;</div>
                <form class="form" method="post">
                    
                    <div class="header">
                        ASUCO
                    </div>
                    <div class="element">
                        <select name="option" id="">
                            <option value="Facebook" selected>Facebook</option>
                            <option value="Whatsapp">Whatsapp</option>
                            <option value="Numero">Numero</option>
                            <option value="Email">Email</option>
                            <option value="Linkedin">Linkedin</option>
                        </select>
                    </div>
                    <div class="element">
                        <input type="text" name="valeur" placeholder="Copier ici">
                    </div>
                    <div class="element">
                        <button type="submit" name="modif">Modifier</button>
                    </div>
                </form>
            </div>
            <!-- ===================== order details list=========================== -->
            <div class="details">
                <div class="recentOrders">
                    <div class="cardHeader">
                        <h2>ASUCO Social</h2>
                        <a href="#" class="btn" onclick="openLoginForm()"> Mise à jour</a>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <td>Id</td>
                                <td>Nom</td>
                                <td>Valeurs</td>
                            </tr>
                        </thead>
                        <tbody>
                         <?php
                        $stmt = $pdo->prepare("SELECT * FROM social");
                        $stmt->execute();
                        $articles = $stmt->fetchAll();
                        
                        foreach($articles as $article){
                            
                            echo '<tr>';
                            echo '<td>'.$article['id'].'</td>';
                            echo '<td>'.$article['nom'].'</td>';
                            echo '<td>'.$article['valeur'].'</td>';
                            
                            echo'</tr>';
                        }
                        ?> 
                        </tbody>
                    </table>
                </div>
                
            </div>
            
        </div>
    </div>
    <script src="./assets/js/main.js"></script>
    <script src="./assets/js/opeClose.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>