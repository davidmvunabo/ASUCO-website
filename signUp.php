<?php
session_start();
require_once "./PageHost/bd.php";
require_once "./functions.php";
if (isset($_POST['send'])) {

        
      
    if ($_POST['gesipass']=="035ASUCO@@3459!!" ) {
                    # code...
        if (!empty($_POST['email']) and !empty($_POST['password']) and !empty($_POST['confpass'])) {
            if ($_POST['password']==$_POST['confpass']) {
                            # code...
                            # code...
                
                $email=$_POST['email'];
                $mdp=sha1($_POST['password']);
                
                $insertUser= $pdo->prepare('INSERT INTO connexion(email, password) VALUES (?,?)');
                $insertUser->execute(params: array($email,$mdp));
                        
                $recupuser = $pdo->prepare('SELECT * FROM connexion WHERE email = ? AND password = ?' );
                $recupuser->execute(array($email,$mdp));
                # code...
                $to=$email;
                $subject="GESI TECH ADMINISTRATION";
                $message="Bonjour votre nom utilisateur est ".$email. "\n et votre mot de passe :  ".$mdp."\n  Gardez les coordonnees en lieu sur";
                $headers='From:'.Email()."\r\n".'Reply-To:'.Email()."\r\n".'X-Mailer:PHP/'.phpversion();
                mail($to,$subject,$message,$headers);      
                if ($recupuser->rowCount()>0) {
                                # code...
                    $_SESSION['email']= $email;
                    $_SESSION['password']= $mdp;
                    $_SESSION['id']= $recupuser->fetch()['id'];
                }
                header("location:./login");
            }else{
                $error[]='le mot de passe doit etre le même pour les deux champs';
                

            }
                        
        }else {
            $error[]='veuillez completer tout les champs';
                        # code...
          
        }
    }else{
        $error[]='verifier le code-ASUCO fourni par l\'admin';

    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="./contact.css">
    <link rel="shortcut icon" href="./PageHost/images/Logo-gesi.png" type="image/x-icon">
    <title>Sign in</title>
</head>
<body>
    
    <div class="boites ">
        <div class="boites1" style="background:#1d6a97;">
            <h1>Asuco Sign-up</h1>

            <div class="sous_boite1">
                <p>Bienvenue sur le portail asuco-Sign-up</p>

                <span>Inscrivez-vous pour accéder à l'espace admin</span>
                <a href="./login">Se connecter</a>

            </div>
        </div>
        
        <div class="boites2">
            <div class="sous_boit1">
                <h1>asuco Sign-up</h1>

            </div>
            <form action="" method="post">
                <?php 
                    if (isset($error)) {
                        # code...
                        foreach ($error as $errors) {
                            # code...
                            echo'<span class="error-msg" style="padding:20px; width:100%; background:#c74b4b;color:#fff;font-size:14px;margin-bottom:30px;border-radius:8px">'.$errors.'</span>';
                        }
                    }
                ?>
                <div class="lign2">
                    <div class="sousBoit1" style="margin-top:20px">
                        <label for="">Email</label>
                        <input type="email" name="email" id="">
                    </div>
                    <div class="sousBoit1">
                        <label for="">Mot de passe</label>
                        <input type="password" name="password" id="">
                    </div>
                    <div class="sousBoit1">
                        <label for="">Confirmation du mot de passe</label>
                        <input type="password" name="confpass" id="">
                    </div>
                    <div class="sousBoit1">
                        <label for="">Code-asuco</label>
                        <input type="password" name="gesipass" id="">
                    </div>
                    <div class="sousBoit2">
                        <button type="submit" name="send" style="background:#1d6a97;">S'inscrire</button>
                    </div>
                </div>
            </form>
            
        </div>
    </div>
</body>
</html>