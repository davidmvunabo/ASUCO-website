# ASUCO Website

ASUCO Asbl (Association UGEUZI Congo Change) est une organisation non gouvernementale à but non lucratif, créée en 2016 dans l'Est de la République Démocratique du Congo. Ce site web présente les activités, départements, équipes et initiatives de l'organisation.

## 📋 À propos

ASUCO est une organisation humanitaire, non confessionnelle, non politique et non militaire qui vise à combattre la violence sous toutes ses formes et à créer un monde où chaque personne exerce et jouit de la plénitude de ses droits. Elle s'adresse aux enfants, aux jeunes, aux femmes et à toutes les communautés vivant dans un contexte d'instabilité.

**Identité juridique:**
- Organisation de droit congolais
- Autorisée à fonctionner sur toute l'étendue de la RDC sous le numéro F.92/42.755
- Arrêté n° 01/408/CAB/GP-NK/2019
- Numéro d'impôt: A2180833L

## 🚀 Fonctionnalités

- **Page d'accueil** avec présentation de l'organisation
- **À propos** - Mission, vision et valeurs
- **Blog/Actualités** - Articles et rapports
- **Galerie** - Photos des activités
- **Équipes** - Présentation des membres
- **Départements** - Structure organisationnelle
- **Contact** - Formulaire de contact
- **Politiques** - Documents officiels (code de conduite, lutte contre la fraude, etc.)
- **Espace administrateur** - Gestion du contenu

## 🛠️ Technologies utilisées

- **Backend:** PHP 7+
- **Frontend:** HTML5, CSS3, JavaScript
- **Bibliothèques:** Boxicons, Swiper.js
- **Base de données:** MySQL (via bd.php)
- **Serveur:** Apache (recommandé)

## 📁 Structure du projet

```
ASUCO website/
├── admin/              # Interface d'administration
│   ├── assets/        # Ressources CSS/JS
│   └── *.php          # Pages d'administration
├── departements/      # Images des départements
├── equipes/           # Photos des équipes
├── partenaires/       # Logos des partenaires
├── Politiques/        # Documents PDF
├── rapports/          # Rapports PDF
├── PageHost/          # Images et ressources
├── *.php              # Pages publiques
├── style/             # Feuilles de style CSS
├── functions.php      # Fonctions utilitaires
├── bd.php             # Connexion base de données
└── .htaccess          # Configuration Apache
```

## ⚙️ Installation

1. **Prérequis:**
   - Serveur web (Apache/Nginx)
   - PHP 7.0 ou supérieur
   - MySQL 5.7 ou supérieur

2. **Cloner le dépôt:**
   ```bash
   git clone <repository-url>
   cd "ASUCO website"
   ```

3. **Configuration de la base de données:**
   - Importer le fichier SQL (si fourni)
   - Configurer les paramètres de connexion dans `PageHost/bd.php`

4. **Configuration du serveur:**
   - Placer les fichiers dans le répertoire racine du serveur web
   - S'assurer que le module de réécriture d'URL est activé (mod_rewrite)
   - Les URLs propres sont gérées via `.htaccess`

5. **Accéder au site:**
   - Ouvrir `http://localhost/` ou l'URL configurée
   - Interface admin: `admin/index.php`

## 🔧 Configuration

Les paramètres de contact (email, WhatsApp) sont gérés dans `functions.php`. La connexion à la base de données est établie dans `PageHost/bd.php`.

## 📝 Personnalisation

- **Styles:** Modifier les fichiers CSS dans `/style/ et les dossiers respectifs
- **Images:** Remplacer les images dans les dossiers correspondants
- **Contenu:** Utiliser l'interface d'administration ou éditer directement les fichiers PHP

## 🤝 Contribution

Les contributions sont les bienvenues ! Pour contribuer:

1. Forker le projet
2. Créer une branche pour votre fonctionnalité (`git checkout -b feature/Amelioration`)
3. Commiter vos changements (`git commit -m 'Add: Nouvelle fonctionnalité'`)
4. Pousser vers la branche (`git push origin feature/Amelioration`)
5. Ouvrir une Pull Request

## 📄 Licence

Ce projet est sous licence [LICENSE](LICENSE). Voir le fichier LICENSE pour plus de détails.

## 📞 Contact

Pour toute question ou information concernant ASUCO ou ce projet, veuillez utiliser le formulaire de contact sur le site web.

---

*Site web officiel de ASUCO Asbl - Association UGEUZI Congo Change*