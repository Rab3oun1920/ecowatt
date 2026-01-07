# EcoWatt - Système Intelligent de Gestion de l'Énergie

## Description

EcoWatt est une application web Symfony 6 permettant aux utilisateurs de surveiller, contrôler et optimiser leur consommation électrique en temps réel. Le système gère des appareils connectés, génère des factures, envoie des alertes et fournit des recommandations personnalisées.

## Stack Technologique

- **Backend**: Symfony 6.4 + PHP 8.1+
- **ORM**: Doctrine
- **Frontend**: Twig + Bootstrap 5 + Bootstrap Icons + Chart.js
- **Base de données**: MySQL 8.0
- **Design**: Thème écologique moderne (vert #2ecc71, bleu #3498db)

## Prérequis

- PHP 8.1 ou supérieur
- Composer
- MySQL 8.0 ou supérieur
- Node.js et npm (optionnel pour le développement frontend)

## Installation

### 1. Cloner le projet

```bash
cd C:\xampp\htdocs\ecowatt
```

### 2. Installer les dépendances

```bash
composer install
```

### 3. Configuration de la base de données

Modifier le fichier `.env` :

```env
DATABASE_URL="mysql://root:@127.0.0.1:3306/ecowatt"
```

### 4. Créer la base de données

```bash
# Importer le fichier SQL
mysql -u root < ecowatt_database.sql
```

Ou manuellement :

```bash
# Créer la base
php bin/console doctrine:database:create

# Exécuter les migrations (si configurées)
php bin/console doctrine:migrations:migrate
```

### 5. Lancer le serveur

```bash
symfony server:start
```

Ou avec PHP :

```bash
php -S localhost:8000 -t public
```

### 6. Accéder à l'application

Ouvrir votre navigateur : `http://localhost:8000`

## Comptes de test

**Administrateur** :
- Email: admin@ecowatt.com
- Mot de passe: admin123

**Clients** :
- Email: leila@example.com / Mot de passe: password123
- Email: mohamed@example.com / Mot de passe: password123

## Fonctionnalités

### Espace Client

- **Dashboard** : Vue d'ensemble de la consommation, statistiques, graphiques
- **Gestion des appareils** : Ajouter, modifier, supprimer, contrôler les appareils
- **Gestion des lieux** : Gérer plusieurs lieux (maison, appartement, etc.)
- **Factures** : Consulter, payer et télécharger les factures
- **Alertes** : Notifications en temps réel sur la consommation
- **Recommandations** : Conseils personnalisés pour économiser l'énergie
- **Statistiques** : Analyses détaillées de la consommation
- **Programmation** : Programmer le fonctionnement des appareils

### Espace Administrateur

- **Dashboard admin** : Statistiques globales du système
- **Gestion des clients** : Gérer tous les clients
- **Gestion des appareils** : Vue d'ensemble de tous les appareils
- **Gestion des factures** : Générer et gérer les factures
- **Statistiques globales** : Analyses système complètes

## Structure du Projet

```
ecowatt/
├── config/              # Configuration Symfony
├── public/              # Point d'entrée web
├── src/
│   ├── Controller/      # 16 contrôleurs (Frontend + Admin)
│   ├── Entity/          # 15 entités Doctrine
│   ├── Form/            # 5 formulaires
│   ├── Repository/      # Repositories personnalisés
│   └── Service/         # 7 services métier
├── templates/           # Templates Twig
├── ecowatt_database.sql # Script SQL complet
└── README.md
```

## Modèle de Données

Le projet utilise 15 tables avec héritage JOINED :

- **utilisateur** (table mère)
  - client
  - administrateur
- **lieu**, **capteur**, **appareil**
- **consommation_energie**, **historique**
- **facture**, **systeme_paiement**
- **alerte**, **recommandation**
- **statistique**, **analyse**, **programmation**

## Services Principaux

1. **ConsommationService** : Gestion de la consommation énergétique
2. **FacturationService** : Génération et gestion des factures
3. **AlerteService** : Détection d'anomalies et création d'alertes
4. **RecommandationService** : Génération de recommandations personnalisées
5. **StatistiqueService** : Calcul des statistiques
6. **PaiementService** : Traitement des paiements
7. **NotificationService** : Envoi de notifications

## Commandes Utiles

```bash
# Vider le cache
php bin/console cache:clear

# Créer un nouveau contrôleur
php bin/console make:controller

# Créer une nouvelle entité
php bin/console make:entity

# Lister les routes
php bin/console debug:router

# Mise à jour du schéma de base de données
php bin/console doctrine:schema:update --force
```

## Développement

Pour développer de nouvelles fonctionnalités :

1. Créer une branche : `git checkout -b feature/nouvelle-fonctionnalite`
2. Développer la fonctionnalité
3. Tester localement
4. Créer une pull request

## Support

Pour toute question ou problème, ouvrir une issue sur le dépôt du projet.

## Licence

Projet éducatif - Tous droits réservés
