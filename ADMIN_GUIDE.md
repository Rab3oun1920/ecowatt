# Guide Administrateur - EcoWatt

## 🎯 Administrateur créé avec succès!

### 📧 Informations de connexion par défaut

```
Email:        admin@ecowatt.com
Username:     admin
Password:     admin123
Rôles:        ROLE_USER, ROLE_ADMIN
```

## 🚀 Accès à l'interface Admin

1. **Se connecter:**
   - Ouvrir: http://localhost:8000/login.html
   - Utiliser l'email `admin@ecowatt.com` et le mot de passe `admin123`
   - Vous serez redirigé vers le dashboard admin

2. **Pages admin disponibles:**
   - 📊 **Dashboard Admin:** http://localhost:8000/admin-dashboard.html
   - 👥 **Gestion Utilisateurs:** http://localhost:8000/admin-users.html
   - 📱 **Gestion Appareils:** http://localhost:8000/admin-devices.html
   - 💰 **Gestion Factures:** http://localhost:8000/admin-bills.html

## 🔧 Créer un nouvel administrateur

### Méthode 1: Fichier batch (Windows)
```bash
# Double-cliquer sur:
CREATE_API_ADMIN.bat
```

### Méthode 2: Ligne de commande
```bash
# Mode interactif (vous posera des questions)
php bin/console app:create-api-admin

# Mode automatique (valeurs par défaut)
php bin/console app:create-api-admin --no-interaction
```

## 📋 Fonctionnalités Admin

### 👥 Gestion des Utilisateurs
- ✅ Créer des utilisateurs
- ✅ Modifier les informations (nom, email, mot de passe)
- ✅ Promouvoir/Rétrograder admin
- ✅ Supprimer des utilisateurs
- 🔍 Rechercher par nom, email, username

### 📱 Gestion des Appareils
- ✅ Créer des appareils pour n'importe quel utilisateur
- ✅ Modifier les appareils (nom, type, puissance, statut)
- ✅ Réassigner des appareils à d'autres utilisateurs
- ✅ Supprimer des appareils
- 🔍 Rechercher par nom, type, utilisateur

### 💰 Gestion des Factures
- ✅ Créer des factures pour n'importe quel utilisateur
- ✅ Modifier les factures (période, montant, statut)
- ✅ Changer le statut (Payé/Impayé)
- ✅ Supprimer des factures
- 🔍 Rechercher et filtrer par utilisateur/statut

### 📊 Statistiques
- Utilisateurs totaux / actifs
- Appareils totaux / actifs
- Factures totales
- Consommation totale (kWh)
- Revenu total (€)
- Consommation moyenne

## 🔐 Sécurité

- Tous les endpoints admin requièrent le rôle `ROLE_ADMIN`
- Protection JWT sur toutes les requêtes API
- Vérification des permissions côté backend
- L'admin ne peut pas se supprimer lui-même

## 🛠️ API Endpoints

### Utilisateurs
```
GET    /api/admin/users           - Liste des utilisateurs
GET    /api/admin/users/{id}      - Détails d'un utilisateur
POST   /api/admin/users           - Créer un utilisateur
PUT    /api/admin/users/{id}      - Modifier un utilisateur
DELETE /api/admin/users/{id}      - Supprimer un utilisateur
```

### Appareils
```
GET    /api/admin/devices         - Liste des appareils
GET    /api/admin/devices/{id}    - Détails d'un appareil
POST   /api/admin/devices         - Créer un appareil
PUT    /api/admin/devices/{id}    - Modifier un appareil
DELETE /api/admin/devices/{id}    - Supprimer un appareil
```

### Factures
```
GET    /api/admin/bills           - Liste des factures
GET    /api/admin/bills/{id}      - Détails d'une facture
POST   /api/admin/bills           - Créer une facture
PUT    /api/admin/bills/{id}      - Modifier une facture
DELETE /api/admin/bills/{id}      - Supprimer une facture
```

### Statistiques
```
GET    /api/admin/stats           - Statistiques globales
```

## 📝 Notes importantes

1. **Mot de passe par défaut:** Changez le mot de passe admin après la première connexion
2. **Rôles:** Un admin a toujours `ROLE_USER` ET `ROLE_ADMIN`
3. **Base de données:** Les migrations sont déjà exécutées
4. **Token JWT:** Le token expire après un certain temps, reconnectez-vous si nécessaire

## 🆘 Aide

Si vous avez oublié le mot de passe admin, vous pouvez:
1. Créer un nouvel admin avec `CREATE_API_ADMIN.bat`
2. Ou promouvoir un utilisateur existant en admin

---

✅ **Système complet et opérationnel!**
