<?php

    function facebook() {
        global $pdo;
        $req="SELECT valeur FROM social WHERE id=1";
        $stmt= $pdo->prepare($req);
        $stmt->execute();
        $liens=$stmt->fetchAll();
        foreach ($liens as $lien) {
            echo $lien['valeur'];
          } 

    }
    function whatsapp() {
        global $pdo;
        $req="SELECT valeur FROM social WHERE id=2";
        $stmt= $pdo->prepare($req);
        $stmt->execute();
        $liens=$stmt->fetchAll();
        foreach ($liens as $lien) {
            echo $lien['valeur'];
          } 

    }
    function Numero() {
        global $pdo;
        $req="SELECT valeur FROM social WHERE id=3";
        $stmt= $pdo->prepare($req);
        $stmt->execute();
        $liens=$stmt->fetchAll();
        foreach ($liens as $lien) {
            echo $lien['valeur'];
          } 

    }
    function Email() {
        global $pdo;
        $req="SELECT valeur FROM social WHERE id=4";
        $stmt= $pdo->prepare($req);
        $stmt->execute();
        $liens=$stmt->fetchAll();
        foreach ($liens as $lien) {
            echo $lien['valeur'];
          } 

    }
    function supp(){
      global $pdo;
        if (isset($_GET['id'])) {
            # code...
            $id=$_GET['id'];
            $req="DELETE FROM abonne WHERE id=?";
            $stmt=$pdo->prepare($req);
            $stmt->execute([$id]);               
            header('location:abonnes.php');
        }             
    }
    function supprimer(){
        global $pdo;
          if (isset($_GET['id'])) {
              # code...
              $id=$_GET['id'];
              $req="DELETE FROM messagerie WHERE id=?";
              $stmt=$pdo->prepare($req);
              $stmt->execute([$id]);               
              header('location:message.php');
          }             
    }
      function supprim(){
        global $pdo;
          if (isset($_GET['id'])) {
              # code...
              $id=$_GET['id'];
              $req="DELETE FROM edition WHERE id=?";
              $stmt=$pdo->prepare($req);
              $stmt->execute([$id]);               
              header('location:edition.php');
          }             
    }
    function linkedin() {
        global $pdo;
        $req="SELECT valeur FROM social WHERE id=5";
        $stmt= $pdo->prepare($req);
        $stmt->execute();
        $liens=$stmt->fetchAll();
        foreach ($liens as $lien) {
            echo $lien['valeur'];
          } 

    }

    function message(){
        global $pdo;
        if (isset($_POST['send'])) {
            # code...
            $nom=$_POST['nom'];
            $prenom=$_POST['prenom'];
            $email=$_POST['email'];
            $message=$_POST['message'];
            $req="INSERT INTO messagerie (nom,prenom,email,message) VALUES (?,?,?,?)";
            $stmt=$pdo->prepare($req);
            $stmt->execute([$nom,$prenom,$email,$message]);
            
            $subject="GESI-TECH ADMINISTRATION";
            $m="Bonjour"." ".$nom." "." Merci de nous avoir laissé un message, notre equipe va vous repondre dans peu de temps \n \n cordialement.";
            $headers='From:'.Email()."\r\n".'Reply-To:'.Email()."\r\n".'X-Mailer:PHP/'.phpversion();
            mail($email,$subject,$m,$headers);

            $error[]="Message envoyé avec succès";

            header('location:index');
        }
    }
    function modificationEdit(){
        global $pdo;
        if (isset($_GET['id'])) {
            # code...
            $id=$_GET['id'];
            if (isset($_POST['modifier'])) {
                # code...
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
                            $stmt = $pdo->prepare("UPDATE  edition SET statut=:statut,titre=:titre,image=:fileDestination,paragraphe1=:paragraphe1,
                                                    paragraphe2=:paragraphe2,paragraphe3=:paragraphe3,paragraphe4=:paragraphe4,paragraphe5=:paragraphe5,date=NOW() WHERE id=:id");
                            $stmt->execute([':statut'=>$statut,
                                                    ':titre'=>$titre,
                                                    ':fileDestination'=>$fileDestination,
                                                    ':paragraphe1'=>$paragraphe1,
                                                    ':paragraphe2'=>$paragraphe2,
                                                    ':paragraphe3'=>$paragraphe3,
                                                    ':paragraphe4'=>$paragraphe4,
                                                    ':paragraphe5'=>$paragraphe5,
                                                    ':id'=>$id,
                        
                                                    ]);
                            header("location: edition");
                        }
                    }

                }

                
            }

        }

    }
   function emailsend(){
    global $pdo;
    $sql=$pdo->prepare("SELECT email FROM abonne");
    $sql->execute();
    if ($sql->rowCount()>0) {
        # code...
        while ($row=$sql->fetch(PDO::FETCH_ASSOC)) {
            # code...
            $email=$row['email'];
            $subject="Message importante ";
            $message="veillez consulter notre site : \n \n \n https:www.gesi-tech.com#realisation";
            $headers='From:'.Email()."\r\n".'Reply-To:'.Email()."\r\n".'X-Mailer:PHP/'.phpversion();
            mail($email,$subject,$message,$headers);
        }
        echo"<script>alert('Email envoyer avec succes')</script>";
        
        
    }
   }