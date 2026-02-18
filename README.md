# PHP E-Commerce - Kayak Shop

Un site e-commerce 100% PHP pour la vente de kayaks, réalisé comme projet final du module PHP.

## Prérequis
- **PHP 8+**
- **XAMPP/MAMP/LAMP** (Apache + MySQL)

## Installation

1. **Cloner le dépôt** (ou copier les fichiers) dans le dossier racine de votre serveur web (ex : `C:\xampp\htdocs\php_exam`).
2. **Configuration de la base de données** :
    - Ouvrez **PhpMyAdmin** (généralement `http://localhost/phpmyadmin`).
    - Créez une nouvelle base de données nommée `php_exam_db`.
    - Importez le fichier `database.sql` situé à la racine du projet.
    - *Ou bien*, collez le contenu de `database.sql` dans l'onglet SQL de PhpMyAdmin.
    - *Ou encore*, lancez le script automatique : `http://localhost/php_exam/setup.php`
3. **Configuration** :
    - Vérifiez `config/db.php` et assurez-vous que les identifiants correspondent à votre configuration locale.
    - Par défaut : `root` / `` (mot de passe vide).
4. **Lancer le projet** :
    - Ouvrez votre navigateur et accédez à `http://localhost/php_exam`.

## Fonctionnalités
- Authentification (Connexion / Inscription / Déconnexion)
- Catalogue de kayaks (Accueil)
- Détail d'un produit
- Panier (Ajout / Suppression / Quantité)
- Validation de commande & Facturation
- Gestion du compte utilisateur
- Panneau d'administration (Gestion des utilisateurs et des articles)
