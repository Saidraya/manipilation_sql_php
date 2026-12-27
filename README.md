# VeilleHub

## Présentation

VeilleHub est une application web développée dans le cadre d'un projet de formation à YouCode. Elle permet aux formateurs de gérer les apprenants, les sujets de veille et les présentations, tout en suivant les résultats grâce à un tableau de bord.

## Fonctionnalités

### Authentification
- Connexion et déconnexion des formateurs.
- Vérification des identifiants.
- Protection des pages avec les sessions PHP.

### Gestion des apprenants
- Ajouter un apprenant.
- Modifier ses informations.
- Supprimer un apprenant.
- Afficher la liste des apprenants.

### Gestion des sujets
- Ajouter, modifier et supprimer des sujets.
- Définir la catégorie et le niveau de difficulté.
- Afficher et filtrer les sujets.

### Gestion des présentations
- Associer un apprenant à un sujet.
- Enregistrer une note et un commentaire.
- Consulter les présentations.

### Tableau de bord
- Nombre total d'apprenants.
- Nombre total de sujets.
- Nombre total de présentations.
- Moyenne générale.
- Statistiques des présentations et des résultats.

## Technologies utilisées

- **Frontend :** HTML, Tailwind CSS, JavaScript.
- **Backend :** PHP.
- **Base de données :** MySQL.
- **Connexion à la base de données :** PDO.

## Sécurité

- Utilisation des requêtes préparées pour éviter les injections SQL.
- Hachage des mots de passe avec `password_hash()`.
- Vérification des mots de passe avec `password_verify()`.
- Gestion des sessions PHP pour protéger les pages.

## Installation

1. Cloner le projet.
2. Créer la base de données MySQL.
3. Importer le fichier SQL.
4. Configurer les informations de connexion dans `database.php`.
5. Lancer le serveur depuis le dossier `veillehub-front` :

```bash
php -S localhost:8000
```

6. Accéder à l'application :

```text
http://localhost:8000
```

## Objectif du projet

Ce projet m'a permis de pratiquer PHP et MySQL, de travailler avec PDO, de créer des opérations CRUD, de gérer les relations entre les tables et de mettre en place un système d'authentification avec les sessions.
