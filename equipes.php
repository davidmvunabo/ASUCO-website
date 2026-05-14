<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>equipe asuco</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
    }
    body {
      background: #f4f4f4;
      color: #333;
      padding: 20px;
    }
    header {
      text-align: center;
      margin-bottom: 30px;
    }
    header h1 {
      font-size: 2rem;
      color: #2a9d8f;
    }
    .departement, .equipe, .partenaires {
      background: #fff;
      padding: 20px;
      margin-bottom: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }
    .departement img, .equipe img {
      width: 100%;
      border-radius: 8px;
      margin-bottom: 15px;
    }
    .departement h2, .equipe h2, .partenaires h2 {
      color: #e76f51;
      margin-bottom: 10px;
    }
    .departement p {
      margin-bottom: 10px;
      line-height: 1.6;
    }
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }
    .box {
      background: #f1f1f1;
      padding: 15px;
      border-radius: 8px;
    }
    .box h4 {
      color: #264653;
      margin-bottom: 8px;
    }
    footer {
      text-align: center;
      margin-top: 40px;
      font-size: 0.9rem;
      color: #777;
    }
    ul {
      padding-left: 20px;
    }
    .team-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: center;
      margin-top: 20px;
    }
    .team-member {
      flex: 1 1 220px;
      background: #f1f1f1;
      border-radius: 10px;
      padding: 15px;
      text-align: center;
    }
    .team-member img {
      width: 120px;
      height: 120px;
      object-fit: cover;
      border-radius: 50%;
      margin-bottom: 10px;
    }
    .swiper {
      width: 100%;
      padding: 30px 0;
    }
    .swiper-slide {
      text-align: center;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .swiper-slide img {
      height: 60px;
      object-fit: contain;
      padding: 0 15px;
    }
    .index{
        z-index: 1000;
        position: fixed;
        bottom: 20px;
        right: 20px;
        background:#2cab52;
        color: #fff;
        padding: 10px 15px;
        text-decoration: none;
        border-radius: 5px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        transition: background 0.3s;
    }
  </style>
</head>
<body>
  <header>
    <h1>Notre equipe Clés et Nos partenaires</h1>
    <p>Découvrez les piliers de notre organisation</p>
  </header>

  <!-- Départements existants -->
  <!-- ... (contenu des départements précédemment défini reste inchangé ici) ... -->

  <!-- Équipe -->
  <section class="equipe" id="equipes">
    <h2>Notre Équipe</h2>
    <div class="team-grid">
      
      <div class="team-member">
        <img src="./equipes/F41-1.png" alt="Membre 2">
        <h4>Victorine KAWAYA</h4>
        <p>Coordonnatrice</p>
      </div>
      <div class="team-member">
        <img src="./equipes/julienne.jpg" alt="Membre 3">
        <h4>Julienne MBONEKUBE</h4>
        <p>Présidente</p>
      </div>
      <div class="team-member">
        <img src="./equipes/S21-1.png" alt="Membre 4">
        <h4>Jérémie SIMPENZWE</h4>
        <p>Visionnaire</p>
      </div>
      <div class="team-member">
        <img src="./equipes/F3-11.png" alt="Membre 1">
        <h4>Isabelle NSANGA</h4>
        <p>Conseillère</p>
      </div>
    </div>
  </section>

  <!-- Partenaires avec Swiper -->
  <section class="partenaires" id="partenaires">
    <h2>Nos Partenaires</h2>
    <div class="swiper mySwiper">
      <div class="swiper-wrapper">
        <div class="swiper-slide"><img src="./partenaires/partenaire1.png" alt="Partenaire 1"></div>
        <div class="swiper-slide"><img src="./partenaires/partenaire2.png" alt="Partenaire 2"></div>
        <div class="swiper-slide"><img src="./partenaires/partenaire3.png" alt="Partenaire 3"></div>
        <div class="swiper-slide"><img src="./partenaires/partenaire4.png" alt="Partenaire 4"></div>
        <div class="swiper-slide"><img src="./partenaires/partenaire5.png" alt="Partenaire 4"></div>
        <div class="swiper-slide"><img src="./partenaires/partenaire6.jpg" alt="Partenaire 4"></div>


      </div>
    </div>
  </section>
    <a href="./index.php" class="index">Home</a>

  <footer>
    &copy; <?php echo "20".date('y')?> ASUCO - Tous droits réservés
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
  <script>
    const swiper = new Swiper('.mySwiper', {
      slidesPerView: 2,
      spaceBetween: 30,
      loop: true,
      autoplay: {
        delay: 2500,
        disableOnInteraction: false,
      },
      breakpoints: {
        640: {
          slidesPerView: 3
        },
        768: {
          slidesPerView: 4
        },
        1024: {
          slidesPerView: 5
        }
      }
    });
  </script>
</body>
</html>
