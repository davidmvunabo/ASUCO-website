<?php 

require_once "./PageHost/bd.php";
require_once "./functions.php";
message();        

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="./contact.css">
    <link rel="shortcut icon" href="./PageHost/images/Logo-gesi.png" type="image/x-icon">
    <title>Sign up</title>
</head>
<body>
    
    <div class="boites">
        <div class="boites1">
            <h1>Asuco Contact</h1>

            <div class="sous_boite1">
                <p>Bienvenue sur le portail Asuco-contact</p>

                <span>Voudriez-vous nous laisser un message ? Merci de renseigner les champs * </span>
                <a href="./index">Retourner à l'Accueil</a>

            </div>
        </div>
        
        <div class="boites2">
            
            <div class="sous_boit1">
                <h1>Asuco Contact</h1>

            </div>

            <form action="" method="post">
                <div class="lign1">
                    <div class="boit_1">
                        <label for="">Nom</label>
                        <input type="text" name="nom" id="" required>
                    </div>
                    <div class="boit_1">
                        <label for="">Prenom</label>
                        <input type="text" name="prenom" id="" required>
                    </div>
                </div>
                <div class="lign2">
                    <div class="sousBoit1">
                        <label for="">Email</label>
                        <input type="email" name="email" id="" required>
                    </div>
                    <div class="sousBoit1">
                        <label for="">Texte | Message</label>
                        <textarea name="message" id="" required></textarea>
                    </div>
                    <div class="sousBoit2">
                        <button type="submit" name="send">Envoyer</button>
                    </div>
                </div>
            </form>
            <p class="us">Ou Contactez-nous directement via les reseaux sociaux  </p>
            <div class="icon">
                <a href="<?php facebook() ?>"><i class='bx bxl-facebook'></i></a>
                <a href="mailto:<?php Email() ?>"><i class='bx bxl-gmail' ></i></a>
                <a href="<?php whatsapp() ?>"><i class='bx bxl-whatsapp' ></i></a>
            </div>
        </div>
    </div>
    
</body>
</html>