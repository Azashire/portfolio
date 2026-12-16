# Portfolio — Zacharie Cicorella-Revol

Portfolio personnel développé en PHP/MySQL, hébergé sur [alwaysdata](https://zacharie-cicorella.alwaysdata.net/index.php).

## Fonctionnalités

- Présentation personnelle et parcours
- Page projets avec recherche et filtrage par tags
- Modale détaillée par projet (description longue en HTML, image, PDF, date, équipe, durée)
- Projets phares mis en avant sur la page d'accueil
- Page CV avec aperçu intégré et téléchargement
- Affichage adapté aux mobiles (menu burger)
- Interface d'administration (connexion requise) :
  - ajouter, modifier, supprimer des projets (image et PDF optionnels) et des tags
  - mettre en ligne un nouveau CV, les précédents étant archivés

## Stack technique

- **PHP 8** — logique serveur
- **MySQL** — base de données
- **PDO** — accès BDD avec prepared statements
- **HTMLPurifier** — nettoyage du HTML dans les descriptions longues
- **Bootstrap Icons** — icônes
- **CSS / JS vanilla** — pas de framework front
- **Apache (mod_rewrite)** — URL sans `.php`

## Structure des fichiers

```
portfolio/
├── index.php                   ← page d'accueil
├── db.php                      ← connexion BDD (à configurer, non commité)
├── db.exemple.php              ← modèle de db.php
├── auth.php                    ← garde de session pour les pages admin
├── .htaccess                   ← URL sans .php
├── composer.json
├── vendor/                     ← dépendances (non commité)
│
├── projects.php                ← pages
├── cv.php
├── telecharger_cv.php          ← téléchargement des CV
├── contact.php
├── login.php
├── logout.php
│
├── ajouter_projet.php          ← pages admin
├── modifier_projet.php
├── gerer_tags.php
├── cv_admin.php
├── upload_pdf.php              ← enregistrement des PDF de projets
│
├── head.php                    ← includes
├── header.php
├── navbar.php
├── footer.php
│
├── assets/
│   ├── css/css.css
│   ├── js/
│   │   ├── navbar.js           ← menu burger
│   │   └── projects.js         ← recherche, filtres et modale
│   ├── images/
│   ├── Polices/
│   └── cv/                     ← CV mis en ligne (non commité)
│
├── uploads/                    ← images et PDF des projets (non commité)
│
└── setup.sql                   ← création des tables
```

## Installation en local

### Prérequis
- XAMPP (Apache + MySQL + PHP 8+)
- Composer

### Étapes

**1. Cloner le projet**
```bash
git clone https://github.com/Azashire/portfolio.git
cd portfolio
```

**2. Installer les dépendances**
```bash
composer install
```

**3. Configurer la base de données**

Copier `db.exemple.php` en `db.php` et remplir les valeurs :
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'portfolio');
define('DB_USER', 'root');
define('DB_PASS', '');
```

**4. Créer la base de données**

Dans PHPMyAdmin (`http://localhost/phpmyadmin`) :
- Créer une base nommée `portfolio`
- Onglet SQL → coller le contenu de `setup.sql` → Exécuter

**5. Créer le compte admin**

Créer un fichier temporaire `gen_hash.php` à la racine :
```php
<?php echo password_hash('ton_mot_de_passe', PASSWORD_DEFAULT);
```
Ouvrir `http://localhost/portfolio/gen_hash.php`, copier le hash affiché, puis dans PHPMyAdmin exécuter :
```sql
INSERT INTO admin (identifiant, mot_de_passe) VALUES ('admin', 'LE_HASH_COPIE');
```
Supprimer `gen_hash.php` ensuite.

**6. Lancer**

Ouvrir `http://localhost/portfolio/`.

Les dossiers `uploads/` et `assets/cv/` sont créés automatiquement au premier envoi de fichier.

> Le projet doit se trouver dans `htdocs/portfolio`. Sinon, adapter la ligne `RewriteBase /portfolio/` du `.htaccess`.

## Déploiement sur alwaysdata

**1.** Dans le panel alwaysdata → Bases de données → MySQL : créer une base et un utilisateur.

**2.** Importer `setup.sql` via phpMyAdmin alwaysdata.

**3.** Dans `db.php`, remplacer les valeurs par celles d'alwaysdata :
```php
define('DB_HOST', 'mysql-toncompte.alwaysdata.net');
define('DB_NAME', 'toncompte_portfolio');
define('DB_USER', 'toncompte_user');
define('DB_PASS', 'ton_mot_de_passe');
```

**4.** Dans `.htaccess`, adapter `RewriteBase` au chemin du site : `RewriteBase /` s'il est à la racine du domaine.

**5.** Envoyer les fichiers dans `www/` via FTP (FileZilla ou WinSCP), y compris `vendor/`. Ne pas envoyer `gen_hash.php`.

**6.** Créer le compte admin avec la requête `INSERT` de l'étape 5 de l'installation en local.

Les limites PHP `upload_max_filesize` et `post_max_size` doivent permettre l'envoi des fichiers : 5 Mo pour une image, 10 Mo pour un CV, 20 Mo pour un PDF de projet.

## Mettre à jour une installation existante

Si la base a été créée avant l'ajout des PDF aux projets, exécuter cette requête avant d'envoyer les nouveaux fichiers :
```sql
ALTER TABLE projets ADD COLUMN pdf VARCHAR(300) DEFAULT NULL AFTER image;
```
Si elle date d'avant la gestion du CV, exécuter aussi les trois `CREATE TABLE IF NOT EXISTS cv_...` à la fin de `setup.sql`.

## Fichiers non commités

| Fichier / Dossier | Raison |
|---|---|
| `db.php` | Contient les identifiants BDD |
| `config.ini` | Identifiants BDD (alternative) |
| `vendor/` | Dépendances Composer, trop lourdes |
| `uploads/` | Images et PDF des projets, envoyés depuis l'admin |
| `assets/cv/` | CV, données personnelles |
| `gen_hash.php` | Fichier dangereux, à ne jamais laisser en ligne |
| `.idea/` | Réglages de l'IDE |
| `bckup/` | Sauvegardes locales |
