<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asuco Politiques</title>
</head>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');

    body {
        font-family: 'Poppins';
        background-color: #f4f4f4;
        margin: 0;
        padding: 20px;
        position:relative;
    }
    .btn{
        font-size: 16px;
        font-weight: bold;
        position: fixed;
        bottom: 40px; 
         right:20px;
        padding: 5px 10px;
        border-radius: 8px;
        color: #f4f4f4;
        background: #007BFF;
        text-decoration: none;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        transition: background 0.3s;

    }
    .btn:hover {
        background: #0056b3;
    }
    header {
        text-align: center;
        margin-bottom: 20px;
    }
    .container {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-around;
    }
    .content {
        background-color: white;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        padding: 20px;
        margin: 10px;
        width: calc(33% - 40px);
        box-sizing: border-box;
    }
    .content p {
        margin-bottom: 10px;
        font-size: 19px;
        color: #333;
    }
    .content a {
        text-decoration: none;
        color: #007BFF;
        font-size: 19px;
        font-weight: bold;
    }
    @media (max-width: 768px) {
        .container{
            display: block;
        }
        .content {
            width: 100%;
            margin: 10px 0;
        }
        
    }
</style>
<body>
    <header>
        <h1>Nos Politiques</h1>
    </header>
    <div class="container">
        <div class="content">
            <p>
                Politique ASUCO de prevention de harcelement, exploitation et abus sexuel
            </p>
            <a href="./Politiques/POLITIQUE-ASUCO-DE-PREVENTION-DE-HARCELEMENT-EXPLOITATION-ET-ABUS-SEXUELS.pdf">Telecharger</a>
        </div>
        <div class="content">
            <p>
                Politique ASUCO de lutte contre la Fraude et la corruption            
            </p>
            <a href="./Politiques/POLITIQUE-ASUCO-DE-LUTTE-CONTRE-LA-FRAUDE-ET-LA-CORRUPTION.pdf">Telecharger</a>
            
        </div>
        <div class="content">
            <p>
                Code de bonne conduite ASUCO
            </p>
            <a href="./Politiques/CODE-DE-BONNE-CONDUITE-ASUCO.pdf">Telecharger</a>
            
        </div>
    </div>
    <footer style="text-align: center; margin-top: 20px;">
        <p>&copy; <?php echo date('y') ?> ASUCO. Tous droits réservés.</p>
    </footer>
    <a class="btn"  href="./index.php">Go to home</a>
    </body>
</html>