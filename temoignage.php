<!-- <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Témoignages des bénéficiaires</title>

   1. Lien vers le CSS de Swiper.js (essentiel pour le style du carrousel) 
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" /> -->

    <style>
        /* --- Styles Généraux --- */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,600;0,700;1,400&display=swap');

        main {
            font-family: 'Poppins', sans-serif;
            background-color: #fdfdfd;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        /* --- Section des Témoignages --- */
        .testimonials-section {
            width: 100%;
            max-width: 900px;
            padding: 40px 20px;
            text-align: center;
            overflow: hidden; /* Important pour le swiper */
        }

        .section-header h2 {
            color: #2c5b7b; /* Couleur bleu-gris du titre */
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0;
            text-transform: uppercase;
        }

        .section-header h3 {
            color: #2c5b7b;
            font-size: 2.5rem;
            font-weight: 700;
            margin-top: 5px;
            margin-bottom: 10px;
        }

        .section-header .stars {
            color: #f7b32b; /* Couleur dorée pour les étoiles */
            font-size: 1.5rem;
            margin-bottom: 30px;
        }

        /* --- Styles du Swiper --- */
        .swiper {
            width: 100%;
            padding-top: 60px; /* Espace pour la photo qui dépasse */
            padding-bottom: 40px;
        }

        .swiper-slide {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        /* --- Styles de la Carte de Témoignage --- */
        .testimonial-card {
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.07);
            padding: 40px;
            padding-top: 60px; /* Espace pour la photo */
            max-width: 600px;
            position: relative;
            text-align: center;
        }

        .testimonial-photo {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid #ffffff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            position: absolute;
            top: 0;
            left: 50%;
            transform: translate(-50%, -50%); /* Centre et place la photo à mi-chemin */
        }

        .testimonial-quote {
            font-style: italic;
            color: #555;
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .testimonial-card .stars {
            color: #f7b32b;
            font-size: 1.2rem;
            margin-bottom: 15px;
        }

        .testimonial-name {
            font-weight: 700;
            font-size: 1.1rem;
            color: #2c5b7b;
            margin-bottom: 5px;
        }

        .testimonial-description {
            font-size: 0.9rem;
            color: #777;
        }

        /* --- Styles des flèches de navigation --- */
        .swiper-button-prev,
        .swiper-button-next {
            color: #a0a0a0; /* Couleur des flèches comme dans l'image */
            transform: scale(0.8);
        }

        /* --- Responsive Design --- */
        @media (max-width: 768px) {
            .section-header h3 {
                font-size: 2rem;
            }

            .testimonial-card {
                padding: 40px 20px 20px 20px;
            }

            .testimonial-photo {
                width: 80px;
                height: 80px;
            }
            
            /* Cache les flèches sur mobile pour privilégier le balayage */
            .swiper-button-prev,
            .swiper-button-next {
                display: none;
            }
        }
    </style>

<main>

    <section class="testimonials-section">
        <div class="section-header">
            <h2>Les bénéficiaires</h2>
            <h3>Ce qu'ils disent sur nous</h3>
            <div class="stars">★★★★★</div>
        </div>

        <!-- 2. Structure HTML du Swiper -->
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">

                <!-- Slide 1: Esther (d'après votre image) -->
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <img src="woman.png" alt="Photo de Esther" class="testimonial-photo">
                        <p class="testimonial-quote">
                            "J'ai appris la couture, mais je ne pouvais pas trouver de travail pour subvenir à mes besoins ainsi qu'à ceux de ma famille. Mais grâce à ASUCO, nous avons pu trouver des matériels qui nous permettent de produire des bandes hygiéniques. Et maintenant, je peux répondre à mes besoins élémentaires, aux besoins de scolarisation de mon enfant et besoins alimentaires grâce au travail que je réalise dans l'unité de production mise en place par ASUCO avec l'appui financier du FFC."
                        </p>
                        <div class="stars">★★★★★</div>
                        <p class="testimonial-name">Esther</p>
                        <p class="testimonial-description">Jeune femme réinsérée dans une unité de production des bandes hygiéniques réutilisables</p>
                    </div>
                </div>

                <!-- Slide 2: Exemple pour montrer le fonctionnement du carrousel -->
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <img src="woman.png" alt="Photo de Jean" class="testimonial-photo">
                        <p class="testimonial-quote">
                            "Je passais tout mon temps à la maison sans occupation. Grâce à ma sélection parmi les bénéficiaires du projet de ASUCO, je suis maintenant capable de subvenir à mes besoins de première nécessité, inclus également la garantie de ma bonne santé. Je suis ainsi prête à aider beaucoup d'autres filles et femmes en leur apprenant comment se produire des bandes hygiéniques pour leur propre autonomie sanitaire et financière et pour qu'elles aident à leur tour beaucoup d'autres autour d'elles."
                        </p>
                        <div class="stars">★★★★★</div>
                        <p class="testimonial-name">Prisca</p>
                        <p class="testimonial-description"> jeune fille bénéficiaire du projet d'accès à la bonne santé sexuelle et reproductive</p>
                    </div>
                </div>

                <!-- Slide 3: Autre exemple -->
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <img src="woman.png" alt="Photo de Marie" class="testimonial-photo">
                        <p class="testimonial-quote">
                            "Je n'avais jamais entendu parler de menstruation ni de la part de mes parents ni à l'école avant ma participation à la formation de ASUCO ASBL. C'était le même cas pour nombreuses de mes amies avec qui j'étudie. Après participation aux formations organisées par ASUCO j'ai décidé de partager l'enseignement avec mon amie de l'école qui a 10 ans. En lui expliquant les enseignants sur l'hygiène menstruelle, mon amie m'a raconté qu'elle venait à peine d'avoir ses règles et qu'elle ne voudrait même pas en parler aux parents car elle pensait que c'était une conséquence de faire pipis au lit. C'est alors que je lui ai informé comment elle devrait se comporter et que c'était normal d'en avoir et d'en parler aux parents pour une bonne hygiène. Dès lors, j'ai pris la décision de parler à mes condisciples et à mes amies du quartier à propos de la nécessité de garder une bonne hygiène menstruelle et s'y préparer comme étant une étape normale de leur croissance."                        </p>
                        <div class="stars">★★★★★</div>
                        <p class="testimonial-name">Miracle</p>
                        <p class="testimonial-description">Fille de 12 ans, élève à une des écoles partenaires de ASUCO à Goma</p>
                    </div>
                </div>

            </div>
            <!-- Flèches de navigation -->
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </section>

    <!-- 3. Lien vers le JavaScript de Swiper.js -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- 4. Initialisation du Swiper -->
    <script>
        var swiper = new Swiper(".mySwiper", {
            // Affiche 1 seule slide à la fois
            slidesPerView: 1,
            // Espace entre les slides
            spaceBetween: 30,
            // Permet de boucler à l'infini
            loop: true,
            // Active les flèches de navigation
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
             // Fait défiler le carrousel automatiquement
            autoplay: {
                delay: 7000, // temps en ms (7 secondes)
                disableOnInteraction: false, // Continue même si l'utilisateur interagit
            },
        });
    </script>

</main>
