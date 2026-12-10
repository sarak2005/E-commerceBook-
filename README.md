[README.txt](https://github.com/user-attachments/files/36172607/README.txt)
📚 Web Dev Book Store

Plateforme web de vente de livres en ligne avec :

Authentification (client / admin)

Catalogue de livres

Panier

Commandes

Dashboard administrateur pour gérer les livres



🏗️ Architecture du projet
web-dev-book/
│
├── public/                 # Frontend + points d’entrée du site
│   │
│   ├── index.php           # Catalogue des livres
│   ├── login.php           # Connexion
│   ├── register.php        # Inscription
│   ├── logout.php          # Déconnexion
│   ├── cart.php            # Panier
│   ├── checkout.php        # Validation de la commande
│   ├── orders.php          # Historique des commandes
│   ├── cards.php           # Détails d’un livre
│   │
│   ├── admin/              # Interface administrateur
│   │   ├── admin.php       # Dashboard
│   │   ├── add.php         # Ajouter un livre
│   │   ├── edit.php        # Modifier un livre
│   │   └── delete.php      # Supprimer un livre
│   │
│   ├── assets/             # CSS et styles
│   ├── img/                # Images des livres
│   └── uploads/            # Images uploadées par l’admin
│
├── src/
│   ├── auth.php            # Gestion des sessions et rôles
│   └── db.php              # Connexion PDO à MySQL
│
└── README.md

🧠 Principe de fonctionnement
🔐 Authentification

Les utilisateurs s’inscrivent via register.php

Connexion via login.php

Les rôles sont stockés dans la table users

auth.php protège les pages :

requireLogin() → utilisateur connecté

requireAdmin() → admin uniquement

📚 Catalogue

index.php affiche les livres

Filtre par catégorie et recherche

Clic sur un livre → cards.php

🛒 Panier

cart.php gère :

Ajouter un livre

Modifier quantité

Supprimer

Vider le panier

Chaque utilisateur a une commande Pending

Les lignes sont stockées dans order_details

📦 Commandes

checkout.php :

Change le statut Pending → Shipped

orders.php :

Affiche l’historique de l’utilisateur

🛠️ Administration

Accessible uniquement si role = admin

Fonctionnalités :

Ajouter un livre (add.php)

Modifier (edit.php)

Supprimer (delete.php)

Voir tous les livres (admin.php)

Upload des images :

public/uploads/

🗄️ Base de données

La base s’appelle :

book_store


Tables principales :

Table	Rôle
users	Comptes (client / admin)
person	Informations personnelles
books	Livres
category	Catégories
author	Auteurs
orders	Commandes
order_details	Détails des commandes

Relations :

Un user → plusieurs orders

Une order → plusieurs order_details

Un book → plusieurs order_details

⚙️ Installation
1️⃣ Prérequis

XAMPP / WAMP / Laragon

PHP 8+

MySQL

phpMyAdmin

2️⃣ Importer la base de données

Ouvrir phpMyAdmin

Créer la base :

book_store


Importer le fichier SQL fourni

3️⃣ Configurer la connexion

Dans src/db.php :

$host = "localhost";
$dbname = "book_store";
$user = "root";
$password = "";


Adapter selon ton PC.

4️⃣ Lancer le projet

Placer le dossier dans :

wamp64\www/web-dev-book


Puis ouvrir dans le navigateur :

http://localhost/web-dev-book/public/register.php

👤 Comptes

Créer un compte via register.php
Pour un admin, modifier dans la DB :

UPDATE users SET role='admin' WHERE email='admin@mail.com';

🧪 Fonctionnalités couvertes

Inscription / Connexion

Gestion des rôles

Catalogue dynamique

Upload images

Panier

Commandes

Admin CRUD

🔐 Sécurité

Mots de passe hashés (password_hash)

Requêtes PDO préparées

Accès admin protégé par session
