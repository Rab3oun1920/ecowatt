
  # 1. Aller dans le dossier du projet
  cd C:\xampp\htdocs\ecowatt

  # 2. Installer les dépendances
  composer install

  # 3. Créer la base de données
  php bin/console doctrine:database:create

  # 4. Créer les tables (schéma)
  php bin/console doctrine:schema:create

  # 5. Créer l'administrateur (avec la commande que j'ai créée)
  php bin/console app:create-admin

  # Il va vous demander:
  # Email: admin@ecowatt.com (ou votre choix)
  # Mot de passe: admin123 (ou votre choix)
  # Nom: Admin
  # Prénom: Super

  # 6. Créer un client de test (optionnel)
  php bin/console app:create-client

  # 7. Lancer le serveur
  php -S localhost:8000 -t public

  # 8. Accéder au site
  # http://localhost:8000
http://localhost:8000/ecowatt.html

//📊 Ce mois (kWh) : Consommation réelle du mois en cours
    - 💰 Coût estimé : Montant calculé (consommation × 0.15 EUR)
    - ⚡ Consommation actuelle : Somme de la puissance des appareils allumés
    - 📱 Appareils connectés : Nombre d'appareils de l'utilisateur
