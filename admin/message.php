<?php

require_once("../PageHost/bd.php");
require_once "../functions.php";
supprimer();
session_start();

if (!$_SESSION['password']) {
    # code...
    header('Location:../login.php');
}
if (isset($_POST['envoyer'])) {
    # code...
    $to=$_POST['email'];
    $subject="ASUCO ADMINISTRATION";
    $message=$_POST['message'];
    $headers='From:'.Email()."\r\n".'Reply-To:'.Email()."\r\n".'X-Mailer:PHP/'.phpversion();
    mail($to,$subject,$message,$headers);
    echo"<script>alert('Message envoyer avec succes')</script>";
    header('location:message.php');
}
?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASUCO Messagerie</title>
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
                        <span class="title">ASUCO-MESSAGES</span>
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
                        <input type="text" id="filtreMois" placeholder="Filtrer par date">
                    </label>
               </div>
                
            </div>
            <!-- =====================cards====================== -->
            <div class="popup">
                <div class="popup-close" onclick="closeLoginForm()">&times;</div>
                <form class="form" method="post">
                    
                    <div class="header">
                        Send SMS
                    </div>
                    <div class="element">
                        <label for="username">Email</label>
                        <input type="email" id="username" name="email" required>
                    </div>
                    <div class="element">
                        <label for="text">Message</label>
                        <textarea name="message" id="" cols="30" rows="10" required></textarea>
                    </div>
                    <div class="element">
                        <button type="submit" name="envoyer">Envoyer</button>
                    </div>
                </form>
            </div>
            <!-- ===================== order details list=========================== -->
            <div class="details">
                <div class="recentOrders">
                    <div class="cardHeader">
                        <h2>ASUCO Messagerie</h2>
                        <a href="#" class="btn" onclick="openLoginForm()"> Répondre</a>
                    </div>

                    <table id="tableau">
                        <thead>
                            <tr>
                                <td>Id</td>
                                <td>Nom</td>
                                <td>Prénom</td>
                                <td>Email</td>
                                <td>Messages</td>
                                <td>date</td>
                                <td>Action</td>
                            </tr>
                        </thead>
                        <tbody>
                            
                        <?php
                        $stmt = $pdo->prepare("SELECT * FROM messagerie");
                        $stmt->execute();
                        $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        if (isset($_POST['delete'])) {
                            $id= $_POST['id'];
                            $query=$pdo->prepare('DELETE FROM messagerie WHERE id=:id');
                            $query->execute(array('id'=>$id));
                            
                        }
                        foreach($articles as $article){
                           
                        
                        ?>  
                        <tr>
                                <td><?php echo $article['id']?></td>
                                <td><?php echo $article['nom']?></td>
                                <td><?php echo $article['prenom']?></td>
                                <td><?php echo $article['email']?></td>
                                <td><?php echo $article['message']?></td>
                                <td><?php echo $article['date']?></td>
                                <td class="action">
                                    <a href="message.php?id=<?php echo $article['id']?>"><i class='bx a2 bxs-message-square-x'></i></a>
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
              let dateCell = row.querySelector('td:nth-child(6)');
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
    <script src="./assets/js/opeClose.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</body>
</html>