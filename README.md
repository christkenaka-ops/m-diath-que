# Médiathèque — PHP 8 + MySQL (MVC simple)

Projet conforme aux attentes du sujet : authentification, rôles, CRUD documents/adhérents, emprunts/retours, recherche, PDO, hashage des mots de passe, gestion d'accès par rôles.

## Installation (MAMP)
1. Copier le dossier `mediatheque/` dans `Applications/MAMP/htdocs/`
2. Démarrer MAMP (Apache + MySQL)
3. Créer la base et les tables : importer `database/schema.sql` dans phpMyAdmin
4. Configurer l'accès MySQL dans `app/config/database.php` (MAMP : souvent root / root)
5. Ouvrir : http://localhost:8888/mediatheque/public

## Créer un admin (une fois)
Aller sur : http://localhost:8888/mediatheque/public/seed
Créer un compte admin, puis supprimer ou renommer la route `/seed`.

## Comptes / Rôles
- `admin` : tout
- `bibliothecaire` : documents + emprunts
- `adherent` : consultation catalogue + ses emprunts (version minimale incluse)

## Routes
- /login, /logout, /seed
- /dashboard
- /documents (liste + recherche), /documents/create, /documents/edit?id=, /documents/delete?id=
- /adherents, /adherents/create, /adherents/edit?id=, /adherents/delete?id=
- /emprunts, /emprunts/create, /emprunts/retour?id=, /emprunts/historique?adherent_id=
