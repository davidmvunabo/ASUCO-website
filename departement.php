<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Départements ASUCO</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;600&display=swap" rel="stylesheet">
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
    .departement {
      background: #fff;
      padding: 20px;
      margin-bottom: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }
    .departement img {
      width: 100%;
      border-radius: 8px;
      margin-bottom: 15px;
    }
    .departement h2 {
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
    .index{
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
    <h1>Nos Départements Clés</h1>
    <p>Découvrez les piliers de notre engagement communautaire</p>
  </header>

  <!-- Département 1 -->
  <section class="departement">
    <img src="./departements/educ.jpg" alt="Éducation & Protection de l'Enfance">
    <h2>Département Éducation & Protection de l'Enfance</h2>
    <p><strong>Slogan :</strong> « Former aujourd’hui des enfants éveillés et protégés pour en faire demain des leaders responsables »</p>
    <div class="grid">
      <div class="box">
        <h4>Pourquoi ce département ?</h4>
        <p>Dans l'Est de la RDC, des milliers d’enfants grandissent dans un contexte de crise, sans protection ni droits. L’accès à une éducation sûre est limité.</p>
      </div>
      <div class="box">
        <h4>Notre vision</h4>
        <p>Chaque enfant grandit dans un environnement sain, épanouissant et sécurisé. Chaque vie d’enfant est précieuse.</p>
      </div>
      <div class="box">
        <h4>Notre conviction</h4>
        <p>Chaque enfant mérite un accompagnement bienveillant et une éducation qui le rendra acteur de sa génération.</p>
      </div>
      <div class="box">
        <h4>Notre engagement</h4>
        <p>Créer des environnements sûrs et éducatifs. Soutenir les familles. Influencer les politiques publiques sur la protection des enfants.</p>
      </div>
      <div class="box">
        <h4>L’esprit du département</h4>
        <p>Placer l’enfant au cœur de chaque action, reconnaître sa dignité et son droit à l’expression, à l’écoute, à la protection et au développement.</p>
      </div>
      <div class="box">
        <h4>Nos priorités</h4>
        <ul>
          <li>Créer des espaces sûrs</li>
          <li>Accompagner les familles</li>
          <li>Renforcer les compétences de vie</li>
          <li>Prévenir les violences</li>
          <li>Documenter les violations des droits</li>
        </ul>
      </div>
      <div class="box">
        <h4>Nos actions sur le terrain</h4>
        <ul>
          <li>Clubs d’enfants et activités récréatives</li>
          <li>Renforcement parental</li>
          <li>Assistance psychosociale</li>
          <li>Référencement médical et juridique</li>
          <li>Capacitation des structures locales</li>
        </ul>
      </div>
      <div class="box">
        <h4>Une réponse concrète aux défis</h4>
        <p>ASUCO agit à travers des actions locales, mobilisant les familles, les écoles et les communautés pour bâtir un environnement protecteur.</p>
      </div>
    </div>
  </section>

  <!-- Département 2 -->
  <section class="departement">
    <img src="./departements/entreup.jpg" alt="Entrepreneuriat & Métiers">
    <h2>Département Entrepreneuriat & Métiers</h2>
    <p><strong>Slogan :</strong> « Créer, produire, transformer : les compétences au service du changement »</p>
    <div class="grid">
      <div class="box">
        <h4>Pourquoi ce département ?</h4>
        <p>La montée du chômage impose une réponse locale. L’entrepreneuriat devient une opportunité d’insertion et d’autonomisation.</p>
      </div>
      <div class="box">
        <h4>Notre vision</h4>
        <p>Tout individu peut devenir acteur économique de sa communauté par la maîtrise de compétences et la création de valeur locale.</p>
      </div>
      <div class="box">
        <h4>Notre conviction</h4>
        <p>Le changement durable passe par le renforcement des capacités locales et l’accès aux ressources de production.</p>
      </div>
      <div class="box">
        <h4>Notre engagement</h4>
        <p>Outiller les jeunes et femmes avec des compétences techniques, entrepreneuriales et financières pour créer leur propre emploi.</p>
      </div>
      <div class="box">
        <h4>L’esprit du département</h4>
        <p>Autonomiser les individus, créer un tissu économique solidaire, faire émerger des leaders locaux innovants et responsables.</p>
      </div>
      <div class="box">
        <h4>Nos priorités</h4>
        <ul>
          <li>Former aux métiers</li>
          <li>Accompagner les entrepreneurs</li>
          <li>Développer l’accès aux financements</li>
          <li>Valoriser l’artisanat local</li>
        </ul>
      </div>
      <div class="box">
        <h4>Nos actions sur le terrain</h4>
        <ul>
          <li>Formations professionnelles</li>
          <li>Coaching et mentorat</li>
          <li>Création de coopératives</li>
          <li>Accès aux équipements</li>
        </ul>
      </div>
      <div class="box">
        <h4>Une réponse concrète et durable</h4>
        <p>ASUCO développe des parcours de formation adaptés et connectés aux réalités du marché local. Chaque bénéficiaire devient créateur de solutions.</p>
      </div>
    </div>
  </section>

  <!-- Département 3 -->
  <section class="departement">
    <img src="./departements/genre.jpg" alt="Genre & Autonomisation de la Femme">
    <h2>Département Genre & Autonomisation de la Femme</h2>
    <p><strong>Slogan :</strong> « Autonomiser les femmes dans une perspective de genre équitable et face aux défis de toute une communauté »</p>
    <div class="grid">
      <div class="box">
        <h4>Pourquoi ce département ?</h4>
        <p>Les femmes sont les premières victimes des inégalités sociales et économiques. Leur autonomisation est un levier majeur de développement.</p>
      </div>
      <div class="box">
        <h4>Notre vision</h4>
        <p>Une société juste où les femmes ont les mêmes droits, les mêmes opportunités et la capacité de faire entendre leur voix.</p>
      </div>
      <div class="box">
        <h4>Notre conviction</h4>
        <p>L’autonomisation des femmes est un facteur essentiel pour briser le cycle des violences et bâtir la résilience des communautés.</p>
      </div>
      <div class="box">
        <h4>Notre engagement</h4>
        <p>Éliminer les inégalités de genre, promouvoir les droits des femmes, offrir un accompagnement psychosocial et juridique adapté.</p>
      </div>
      <div class="box">
        <h4>L’esprit du département</h4>
        <p>Inclure les femmes à tous les niveaux, défendre leur dignité, valoriser leur potentiel de leadership et d’innovation.</p>
      </div>
      <div class="box">
        <h4>Nos priorités</h4>
        <ul>
          <li>Consolider l’estime de soi</li>
          <li>Former en leadership et droits</li>
          <li>Lutter contre les violences</li>
          <li>Créer des opportunités économiques</li>
          <li>Impliquer les hommes dans le changement</li>
        </ul>
      </div>
      <div class="box">
        <h4>Nos actions sur le terrain</h4>
        <ul>
          <li>Clubs de femmes</li>
          <li>Causeries éducatives</li>
          <li>Écoute et accompagnement</li>
          <li>Sensibilisation et plaidoyer</li>
          <li>Appui à l’entrepreneuriat féminin</li>
        </ul>
      </div>
      <div class="box">
        <h4>Une réponse vivante, enracinée</h4>
        <p>Nos actions reposent sur les réalités vécues par les femmes. Chaque programme est co-construit avec les bénéficiaires et les acteurs locaux.</p>
      </div>
    </div>
  </section>
  <a href="./index.php" class="index">Home</a>
  <footer>
    &copy; <?php echo date('y') ?> ASUCO - Tous droits réservés
  </footer>
</body>
</html>
