<?php 
    session_start();
    require_once "./PageHost/bd.php";
    if($pdo==true){
        if (isset($_POST['send'])) {                 # code...
            if (!empty($_POST['email']) and !empty($_POST['password'])) {
                
                # code...
                # code...
                $pseudo=htmlspecialchars($_POST['email']);
                $mdp=sha1($_POST['password']);               
                $recupuser ='SELECT * FROM connexion WHERE email = ? AND password = ?';
                $stmt=$pdo->prepare($recupuser);
                $stmt->execute(array($pseudo,$mdp));
                                
                if ($stmt->rowCount()>0) {
                    # code...
                    $_SESSION['email']= $pseudo;
                    $_SESSION['password']= $mdp;
                    $_SESSION['id']= $stmt->fetch()['id'];
                    header("location: ./admin/index");
                    exit;
                }else {
                    # code...
                    $error[]='Username ou mot de passe incorrect';
                 
    
                }
                
            }else{
                $error[]='Verifier les champs';
               
            }
        }
    }else {
        # code...
        echo " echec de connexion aux serveurs";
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
    
    <div class="boites">
        <div class="boites1">
            <h1>ASUCO login</h1>

            <div class="sous_boite1">
                <p>Bienvenue sur le portail Asuco-connect</p>

                <span>Connectez-vous pour accéder à l'espace admin</span>
                <a href="./signUp">Créer un compte</a>

            </div>
        </div>
        
        <div class="boites2">
            <div class="sous_boit1">
                <h1>Asuco Login</h1>

            </div>
            <form action="" method="post">
                
                <div class="lign2">
                <?php 
                    if (isset($error)) {
                        # code...
                        foreach ($error as $errors) {
                            # code...
                            echo'<span class="error-msg" style="padding:20px; width:100%; background:#c74b4b;color:#fff;font-size:14px;margin-bottom:10px;border-radius:8px">'.$errors.'</span>';
                        }
                    }
                ?>
                    <div class="sousBoit1">
                        <label for="">Email</label>
                        <input type="email" name="email" id="">
                    </div>
                    <div class="sousBoit1">
                        <label for="">Mot de passe</label>
                        <input type="password" name="password" id="">
                    </div>
                    
                    <div class="sousBoit2">
                        <button type="submit" name="send">Se connecter</button>
                    </div>
                </div>
            </form>
            
        </div>
    </div>
</body>
</html>