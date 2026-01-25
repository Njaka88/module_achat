# Système de Gestion des Achats et Stocks (Laravel 9)

Ce projet est une application de gestion des achats, des ventes et des stocks développée avec Laravel 9, Vite et Bootstrap.

## 🛠 Prérequis

Assurez-vous d'avoir installé les éléments suivants sur votre machine :
- **PHP** >= 8.0.2
- **Composer**
- **Node.js** & **NPM**
- **MySQL** ou **MariaDB**

## 🚀 Installation

Suivez ces étapes pour mettre en place le projet localement :

### 1. Cloner ou extraire le projet
Si vous avez reçu le projet sous forme d'archive, extrayez-la dans votre dossier de travail.

### 2. Installer les dépendances PHP
Ouvrez un terminal dans le dossier du projet et exécutez :
```bash
composer install
```

### 3. Installer les dépendances JavaScript
```bash
npm install
```

### 4. Configurer l'environnement
Copiez le fichier `.env.example` vers `.env` :
```bash
cp .env.example .env
```
Générez la clé d'application :
```bash
php artisan key:generate
```

### 5. Configurer la base de données
Ouvrez le fichier `.env` et modifiez les lignes suivantes avec vos accès locaux :
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nom_de_votre_base
DB_USERNAME=votre_utilisateur
DB_PASSWORD=votre_mot_de_pape
```
*Note : Créez la base de données vide dans votre gestionnaire (ex: phpMyAdmin) avant de continuer.*

### 6. Migrations et Données de test
Exécutez les migrations pour créer les tables et générer le jeu de données massif (incluant l'administrateur) :
```bash
php artisan migrate:fresh --seed
```

## 💻 Lancement de l'application

Pour faire fonctionner le projet, vous devez lancer deux terminaux :

**Terminal 1 : Serveur PHP**
```bash
php artisan serve
```
L'application sera accessible sur [http://localhost:8000](http://localhost:8000).

**Terminal 2 : Compilation des assets (Vite)**
```bash
npm run dev
```

## 🔑 Identifiants par défaut

Après avoir exécuté le `seed`, vous pouvez vous connecter avec le compte administrateur suivant :
- **Numéro** : `0340000000`
- **Mot de passe** : `password` (par défaut pour tous les comptes générés)

## 📦 Fonctionnalités incluses
- Gestion des Produits et Catégories
- Gestion des Stocks (Dépôts, Mouvements, Virements)
- Gestion des Achats (Demandes d'achat, Bons de commande)
- Gestion des Ventes (Tickets de caisse, Panier)
- Inventaires avec calcul automatique des écarts
- Livraisons et Suivi des prix de revient
