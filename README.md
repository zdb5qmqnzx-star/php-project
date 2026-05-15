# VoyagePlan - Application de Gestion de Voyages

Application web complète de gestion et planification de voyages pour une agence de voyage moderne, développée avec PHP natif, PostgreSQL, HTML5, CSS3 et JavaScript natif.

## 🎯 Fonctionnalités

### Utilisateurs
- Inscription / Connexion
- Gestion de profil
- Recherche de destinations
- Réservation d'hôtels, restaurants, transports, activités
- Planificateur de budget intelligent
- Panier de voyage

### Administrateur
- Dashboard avec statistiques
- CRUD complet pour toutes les entités
- Gestion des utilisateurs

## 🛠️ Stack Technique

- **Backend:** PHP 8+ (PDO)
- **Base de données:** PostgreSQL
- **Frontend:** HTML5, CSS3, JavaScript natif
- **Architecture:** MVC (sans framework)

## 📦 Installation

### Prérequis
- PHP 8+
- PostgreSQL
- Serveur web (Apache, Nginx) ou PHP built-in server

### Étapes

1. **Créer la base de données:**
```bash
psql -U postgres
CREATE DATABASE voyageplan;
\q
```

2. **Importer le schéma:**
```bash
psql -U postgres -d voyageplan -f sql/schema.sql
```

3. **Importer les données de démonstration:**
```bash
psql -U postgres -d voyageplan -f sql/seed_data.sql
```

4. **Configurer la connexion:**
Éditez `config/database.php` avec vos identifiants PostgreSQL:
```php
$user = 'postgres';
$password = 'votre_mot_de_passe';
```

5. **Démarrer le serveur:**
```bash
cd "C:/Users/salah/Desktop/projet php"
php -S localhost:8000
```

6. **Accéder à l'application:**
- Frontend: http://localhost:8000
- Admin: http://localhost:8000/admin/login

## 🔐 Comptes de test

### Administrateur
- Username: admin
- Password: admin123

### Utilisateurs
- ahmed@email.ma / password123
- fatima@email.ma / password123
- youssef@email.ma / password123

## 📁 Structure du Projet

```
projet php/
├── config/           # Configuration (DB, app, routes)
├── controllers/      # Contrôleurs MVC
├── models/          # Modèles de données
├── views/           # Vues (public + admin)
├── assets/
│   ├── css/         # Styles
│   ├── js/          # JavaScript
│   └── images/      # Images statiques
├── uploads/         # Images uploadées
├── sql/             # Schéma et données SQL
├── index.php        # Front controller
└── README.md
```

## 🎨 Design

- Palette: Terracotta cuivré + Navy profond + Cream
- Typographie: Playfair Display + DM Sans
- Animations: Staggered reveals, parallax, hover effects

## 📄 Licence

MIT License
