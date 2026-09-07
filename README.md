#  OptiShop 2026 — Application Web E-Commerce Opticien

Application web e-commerce complète et responsive développée
pour un opticien tunisien avec l'assistance de l'intelligence
artificielle (Cline + Claude AI dans VS Code).

##  Description

OptiShop 2026 est la version AI-assisted d'OptiShop.
Le développement a été réalisé en utilisant Cline
(extension VS Code) alimenté par Claude AI, démontrant
l'utilisation des outils d'IA générative pour accélérer
le développement logiciel tout en maintenant la qualité du code.

##  Développement AI-Assisted

Workflow de développement utilisé :

1. Claude AI (Anthropic) → génération des prompts
   précis et structurés pour chaque fonctionnalité

2. Les prompts sont donnés à Cline (extension VS Code)
   alimenté par Gemini AI

3. Cline/Gemini génère le code automatiquement
   dans VS Code

Outils utilisés :
- Claude AI    → rédaction des prompts
- Gemini AI    → génération du code
- Cline        → extension VS Code (agent IA)
- VS Code      → éditeur de code

##  Fonctionnalités

###  Espace Client
- Inscription et connexion sécurisées (bcrypt)
- Catalogue produits avec filtres et recherche textuelle
- Fiche produit détaillée avec produits similaires
- Panier dynamique AJAX (sans rechargement de page)
- Processus de commande en 3 étapes
- Paiement en ligne (Konnect/Paymee) ou à la livraison
- Historique des commandes avec statuts
- Gestion du profil personnel

###  Espace Administrateur
- Dashboard avec statistiques (CA, produits, clients)
- CRUD produits avec upload d'images
- Gestion des commandes et mise à jour des statuts
- Liste des clients
- Alertes stock faible automatiques

###  Internationalisation
- Français 🇫🇷
- Arabe 🇹🇳 (avec support RTL automatique)
- Anglais 🇬🇧

##  Stack Technologique

| Couche | Technologie |
|--------|-------------|
| Backend | PHP 8 — Architecture MVC maison |
| Base de données | MySQL 8 via PDO |
| Frontend | HTML5 + Bootstrap 5 + CSS3 |
| Interactivité | JavaScript Vanilla (AJAX) |
| Serveur local | XAMPP (Apache + PHP + MySQL) |
| Versioning | Git + GitHub |
| IA utilisée | Cline + Claude (Anthropic) |

##  Base de Données — 8 Tables

- users — clients et administrateur
- categories — 4 catégories de produits
- products — catalogue avec stock et badges
- orders — commandes clients
- order_items — détail des commandes
- cart — panier en cours
- promotions — codes promotionnels
- reviews — avis clients

##  Structure du Projet

optishop2026/
└── opticien/
    ├── app/
    │   ├── controllers/
    │   ├── models/
    │   └── views/
    ├── config/
    ├── lang/
    ├── public/
    ├── uploads/
    ├── database.sql
    ├── index.php
    └── .htaccess

##  Sécurité

- Hashage bcrypt des mots de passe
- Requêtes PDO préparées (anti injection SQL)
- Tokens CSRF sur tous les formulaires
- Validation et échappement des entrées (XSS)
- Sessions sécurisées (session_regenerate_id)
- Contrôle d'accès par rôle
- Validation upload images (MIME + taille)
- .htaccess — blocage accès dossiers sensibles

##  Installation locale

1. Cloner le repository
git clone https://github.com/HayfaBouali/optishop2026.git

2. Copier le dossier opticien/ dans htdocs de XAMPP

3. Importer la base de données
Ouvrez phpMyAdmin
Créez une BDD nommée optishop
Importez le fichier database.sql

4. Configurer le port MySQL dans config/database.php
(par défaut port 3307)

5. Lancer XAMPP (Apache + MySQL)

6. Accéder à l'application
http://localhost/opticien/

##  Compte Administrateur

Email    : admin@optishop.tn
Password : password

##  URLs Principales

- Accueil  : http://localhost/opticien/
- Catalogue: http://localhost/opticien/?page=products
- Connexion: http://localhost/opticien/?page=auth&action=login
- Panier   : http://localhost/opticien/?page=cart
- Admin    : http://localhost/opticien/?page=admin

##  Différence avec OptiShop

| | OptiShop | OptiShop 2026 |
|--|----------|---------------|
| Développement | Manuel | AI-Assisted (Cline) |
| Stack | PHP MVC | PHP MVC (identique) |
| Compétence | Dev web full-stack | Prompt Engineering + IA |
| Outil | VS Code | VS Code + Cline + Claude |

##  Auteure

Hayfa Bouali
Etudiante en Genie Logiciel — 3eme annee cycle ingenieur
ESSAT Gabes — Universite de Gabes

##  Licence

Projet academique — ESSAT Gabes 2026