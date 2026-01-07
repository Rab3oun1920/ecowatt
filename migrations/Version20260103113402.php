<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260103113402 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE administrateur (id INT NOT NULL, niveau_acces VARCHAR(50) DEFAULT NULL, date_derniere_connexion DATETIME DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE alerte (id INT AUTO_INCREMENT NOT NULL, client_id INT NOT NULL, appareil_id INT DEFAULT NULL, message LONGTEXT NOT NULL, type VARCHAR(50) NOT NULL, niveau VARCHAR(20) NOT NULL, date_creation DATETIME NOT NULL, date_envoi DATETIME DEFAULT NULL, est_lue TINYINT(1) NOT NULL, INDEX IDX_3AE753A19EB6921 (client_id), INDEX IDX_3AE753ABF6A0032 (appareil_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE analyse (id INT AUTO_INCREMENT NOT NULL, client_id INT NOT NULL, type_analyse VARCHAR(50) NOT NULL, resultat LONGTEXT NOT NULL, score NUMERIC(5, 2) DEFAULT NULL, recommandations_generees INT DEFAULT 0 NOT NULL, anomalies_detectees INT DEFAULT 0 NOT NULL, date_analyse DATETIME NOT NULL, INDEX IDX_351B0C7E19EB6921 (client_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE api_admin (id INT NOT NULL, permissions JSON NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE api_alert (id INT AUTO_INCREMENT NOT NULL, device_id INT DEFAULT NULL, user_id INT NOT NULL, type VARCHAR(50) NOT NULL, message LONGTEXT NOT NULL, severity VARCHAR(20) NOT NULL, triggered_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', is_read TINYINT(1) NOT NULL, INDEX IDX_3368121194A4C7D4 (device_id), INDEX IDX_33681211A76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE api_bill (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, total_amount DOUBLE PRECISION NOT NULL, period VARCHAR(50) NOT NULL, status VARCHAR(20) NOT NULL, generated_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_5BD66F10A76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE api_consumption (id INT AUTO_INCREMENT NOT NULL, device_id INT NOT NULL, consumption_value DOUBLE PRECISION NOT NULL, timestamp DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', cost DOUBLE PRECISION NOT NULL, INDEX IDX_4688A77794A4C7D4 (device_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE api_device (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, name VARCHAR(100) NOT NULL, type VARCHAR(50) NOT NULL, status VARCHAR(20) NOT NULL, power_rating DOUBLE PRECISION NOT NULL, location VARCHAR(100) DEFAULT NULL, INDEX IDX_8FD8F10EA76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE api_history (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, action VARCHAR(100) NOT NULL, device_id INT DEFAULT NULL, timestamp DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_CA84042CA76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE api_payment (id INT AUTO_INCREMENT NOT NULL, bill_id INT NOT NULL, amount DOUBLE PRECISION NOT NULL, method VARCHAR(50) NOT NULL, transaction_id VARCHAR(100) DEFAULT NULL, paid_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', status VARCHAR(20) NOT NULL, UNIQUE INDEX UNIQ_8016F06A1A8C12F5 (bill_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE api_user (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, username VARCHAR(100) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, first_name VARCHAR(100) NOT NULL, last_name VARCHAR(100) NOT NULL, address VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', type VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_AC64A0BAE7927C74 (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE appareil (id INT AUTO_INCREMENT NOT NULL, lieu_id INT NOT NULL, capteur_id INT DEFAULT NULL, nom VARCHAR(100) NOT NULL, type VARCHAR(50) NOT NULL, statut VARCHAR(20) NOT NULL, consommation_horaire NUMERIC(10, 2) DEFAULT NULL, puissance NUMERIC(10, 2) DEFAULT NULL, localisation VARCHAR(100) DEFAULT NULL, est_programmable TINYINT(1) NOT NULL, INDEX IDX_456A601A6AB213CC (lieu_id), INDEX IDX_456A601A1708A229 (capteur_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE capteur (id INT AUTO_INCREMENT NOT NULL, lieu_id INT NOT NULL, type VARCHAR(50) NOT NULL, emplacement VARCHAR(100) DEFAULT NULL, valeur_actuelle NUMERIC(10, 2) DEFAULT NULL, unite VARCHAR(20) DEFAULT NULL, statut VARCHAR(20) NOT NULL, date_installation DATETIME NOT NULL, INDEX IDX_5B4A16956AB213CC (lieu_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE client (id INT NOT NULL, telephone VARCHAR(20) DEFAULT NULL, adresse LONGTEXT DEFAULT NULL, type_logement VARCHAR(20) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE consommation_energie (id INT AUTO_INCREMENT NOT NULL, appareil_id INT NOT NULL, consommation NUMERIC(10, 3) NOT NULL, puissance_instantanee NUMERIC(10, 2) DEFAULT NULL, date_heure DATETIME NOT NULL, duree_minutes INT DEFAULT NULL, INDEX IDX_40FB734BF6A0032 (appareil_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE facture (id INT AUTO_INCREMENT NOT NULL, client_id INT NOT NULL, lieu_id INT DEFAULT NULL, montant_total NUMERIC(10, 2) NOT NULL, periode VARCHAR(7) NOT NULL, statut VARCHAR(20) NOT NULL, date_envoi DATETIME NOT NULL, date_paiement DATETIME DEFAULT NULL, date_echeance DATETIME DEFAULT NULL, montant_ht NUMERIC(10, 2) NOT NULL, montant_tva NUMERIC(10, 2) NOT NULL, consommation_totale NUMERIC(10, 2) DEFAULT NULL, fichier_pdf VARCHAR(255) DEFAULT NULL, INDEX IDX_FE86641019EB6921 (client_id), INDEX IDX_FE8664106AB213CC (lieu_id), UNIQUE INDEX unique_facture (client_id, periode), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE historique (id INT AUTO_INCREMENT NOT NULL, appareil_id INT NOT NULL, utilisateur_id INT DEFAULT NULL, action VARCHAR(255) NOT NULL, valeur_avant VARCHAR(100) DEFAULT NULL, valeur_apres VARCHAR(100) DEFAULT NULL, date_action DATETIME NOT NULL, INDEX IDX_EDBFD5ECBF6A0032 (appareil_id), INDEX IDX_EDBFD5ECFB88E14F (utilisateur_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE lieu (id INT AUTO_INCREMENT NOT NULL, client_id INT NOT NULL, nom VARCHAR(100) NOT NULL, adresse LONGTEXT NOT NULL, surface NUMERIC(10, 2) DEFAULT NULL, code_postal VARCHAR(10) DEFAULT NULL, ville VARCHAR(100) DEFAULT NULL, INDEX IDX_2F577D5919EB6921 (client_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE programmation (id INT AUTO_INCREMENT NOT NULL, appareil_id INT NOT NULL, nom VARCHAR(100) NOT NULL, heure_debut TIME NOT NULL, heure_fin TIME NOT NULL, jours_semaine JSON NOT NULL, action VARCHAR(20) NOT NULL, est_actif TINYINT(1) NOT NULL, INDEX IDX_5E9F80E3BF6A0032 (appareil_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE recommandation (id INT AUTO_INCREMENT NOT NULL, client_id INT NOT NULL, contenu LONGTEXT NOT NULL, categorisation VARCHAR(50) NOT NULL, priorite VARCHAR(20) NOT NULL, economie_estimee NUMERIC(10, 2) DEFAULT NULL, pourcentage_economie NUMERIC(5, 2) DEFAULT NULL, date_generation DATETIME NOT NULL, est_appliquee TINYINT(1) NOT NULL, date_application DATETIME DEFAULT NULL, INDEX IDX_C7782A2819EB6921 (client_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE statistique (id INT AUTO_INCREMENT NOT NULL, client_id INT DEFAULT NULL, lieu_id INT DEFAULT NULL, type_stat VARCHAR(50) NOT NULL, periode_debut DATE DEFAULT NULL, periode_fin DATE DEFAULT NULL, valeur NUMERIC(10, 2) NOT NULL, unite VARCHAR(50) DEFAULT NULL, details JSON DEFAULT NULL, date_calcul DATETIME NOT NULL, INDEX IDX_73A038AD19EB6921 (client_id), INDEX IDX_73A038AD6AB213CC (lieu_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE systeme_paiement (id INT AUTO_INCREMENT NOT NULL, facture_id INT NOT NULL, moyen_paiement VARCHAR(50) NOT NULL, statut_paiement VARCHAR(20) NOT NULL, date_transaction DATETIME NOT NULL, montant NUMERIC(10, 2) NOT NULL, reference_transaction VARCHAR(100) DEFAULT NULL, details_transaction JSON DEFAULT NULL, UNIQUE INDEX UNIQ_E3122532940047E5 (reference_transaction), INDEX IDX_E31225327F2DEE08 (facture_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE utilisateur (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, nom VARCHAR(100) NOT NULL, prenom VARCHAR(100) NOT NULL, is_connected TINYINT(1) DEFAULT 0 NOT NULL, date_inscription DATETIME NOT NULL, type VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_1D1C63B3E7927C74 (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE administrateur ADD CONSTRAINT FK_32EB52E8BF396750 FOREIGN KEY (id) REFERENCES utilisateur (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE alerte ADD CONSTRAINT FK_3AE753A19EB6921 FOREIGN KEY (client_id) REFERENCES client (id)');
        $this->addSql('ALTER TABLE alerte ADD CONSTRAINT FK_3AE753ABF6A0032 FOREIGN KEY (appareil_id) REFERENCES appareil (id)');
        $this->addSql('ALTER TABLE analyse ADD CONSTRAINT FK_351B0C7E19EB6921 FOREIGN KEY (client_id) REFERENCES client (id)');
        $this->addSql('ALTER TABLE api_admin ADD CONSTRAINT FK_AC9B59A6BF396750 FOREIGN KEY (id) REFERENCES api_user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE api_alert ADD CONSTRAINT FK_3368121194A4C7D4 FOREIGN KEY (device_id) REFERENCES api_device (id)');
        $this->addSql('ALTER TABLE api_alert ADD CONSTRAINT FK_33681211A76ED395 FOREIGN KEY (user_id) REFERENCES api_user (id)');
        $this->addSql('ALTER TABLE api_bill ADD CONSTRAINT FK_5BD66F10A76ED395 FOREIGN KEY (user_id) REFERENCES api_user (id)');
        $this->addSql('ALTER TABLE api_consumption ADD CONSTRAINT FK_4688A77794A4C7D4 FOREIGN KEY (device_id) REFERENCES api_device (id)');
        $this->addSql('ALTER TABLE api_device ADD CONSTRAINT FK_8FD8F10EA76ED395 FOREIGN KEY (user_id) REFERENCES api_user (id)');
        $this->addSql('ALTER TABLE api_history ADD CONSTRAINT FK_CA84042CA76ED395 FOREIGN KEY (user_id) REFERENCES api_user (id)');
        $this->addSql('ALTER TABLE api_payment ADD CONSTRAINT FK_8016F06A1A8C12F5 FOREIGN KEY (bill_id) REFERENCES api_bill (id)');
        $this->addSql('ALTER TABLE appareil ADD CONSTRAINT FK_456A601A6AB213CC FOREIGN KEY (lieu_id) REFERENCES lieu (id)');
        $this->addSql('ALTER TABLE appareil ADD CONSTRAINT FK_456A601A1708A229 FOREIGN KEY (capteur_id) REFERENCES capteur (id)');
        $this->addSql('ALTER TABLE capteur ADD CONSTRAINT FK_5B4A16956AB213CC FOREIGN KEY (lieu_id) REFERENCES lieu (id)');
        $this->addSql('ALTER TABLE client ADD CONSTRAINT FK_C7440455BF396750 FOREIGN KEY (id) REFERENCES utilisateur (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE consommation_energie ADD CONSTRAINT FK_40FB734BF6A0032 FOREIGN KEY (appareil_id) REFERENCES appareil (id)');
        $this->addSql('ALTER TABLE facture ADD CONSTRAINT FK_FE86641019EB6921 FOREIGN KEY (client_id) REFERENCES client (id)');
        $this->addSql('ALTER TABLE facture ADD CONSTRAINT FK_FE8664106AB213CC FOREIGN KEY (lieu_id) REFERENCES lieu (id)');
        $this->addSql('ALTER TABLE historique ADD CONSTRAINT FK_EDBFD5ECBF6A0032 FOREIGN KEY (appareil_id) REFERENCES appareil (id)');
        $this->addSql('ALTER TABLE historique ADD CONSTRAINT FK_EDBFD5ECFB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE lieu ADD CONSTRAINT FK_2F577D5919EB6921 FOREIGN KEY (client_id) REFERENCES client (id)');
        $this->addSql('ALTER TABLE programmation ADD CONSTRAINT FK_5E9F80E3BF6A0032 FOREIGN KEY (appareil_id) REFERENCES appareil (id)');
        $this->addSql('ALTER TABLE recommandation ADD CONSTRAINT FK_C7782A2819EB6921 FOREIGN KEY (client_id) REFERENCES client (id)');
        $this->addSql('ALTER TABLE statistique ADD CONSTRAINT FK_73A038AD19EB6921 FOREIGN KEY (client_id) REFERENCES client (id)');
        $this->addSql('ALTER TABLE statistique ADD CONSTRAINT FK_73A038AD6AB213CC FOREIGN KEY (lieu_id) REFERENCES lieu (id)');
        $this->addSql('ALTER TABLE systeme_paiement ADD CONSTRAINT FK_E31225327F2DEE08 FOREIGN KEY (facture_id) REFERENCES facture (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE administrateur DROP FOREIGN KEY FK_32EB52E8BF396750');
        $this->addSql('ALTER TABLE alerte DROP FOREIGN KEY FK_3AE753A19EB6921');
        $this->addSql('ALTER TABLE alerte DROP FOREIGN KEY FK_3AE753ABF6A0032');
        $this->addSql('ALTER TABLE analyse DROP FOREIGN KEY FK_351B0C7E19EB6921');
        $this->addSql('ALTER TABLE api_admin DROP FOREIGN KEY FK_AC9B59A6BF396750');
        $this->addSql('ALTER TABLE api_alert DROP FOREIGN KEY FK_3368121194A4C7D4');
        $this->addSql('ALTER TABLE api_alert DROP FOREIGN KEY FK_33681211A76ED395');
        $this->addSql('ALTER TABLE api_bill DROP FOREIGN KEY FK_5BD66F10A76ED395');
        $this->addSql('ALTER TABLE api_consumption DROP FOREIGN KEY FK_4688A77794A4C7D4');
        $this->addSql('ALTER TABLE api_device DROP FOREIGN KEY FK_8FD8F10EA76ED395');
        $this->addSql('ALTER TABLE api_history DROP FOREIGN KEY FK_CA84042CA76ED395');
        $this->addSql('ALTER TABLE api_payment DROP FOREIGN KEY FK_8016F06A1A8C12F5');
        $this->addSql('ALTER TABLE appareil DROP FOREIGN KEY FK_456A601A6AB213CC');
        $this->addSql('ALTER TABLE appareil DROP FOREIGN KEY FK_456A601A1708A229');
        $this->addSql('ALTER TABLE capteur DROP FOREIGN KEY FK_5B4A16956AB213CC');
        $this->addSql('ALTER TABLE client DROP FOREIGN KEY FK_C7440455BF396750');
        $this->addSql('ALTER TABLE consommation_energie DROP FOREIGN KEY FK_40FB734BF6A0032');
        $this->addSql('ALTER TABLE facture DROP FOREIGN KEY FK_FE86641019EB6921');
        $this->addSql('ALTER TABLE facture DROP FOREIGN KEY FK_FE8664106AB213CC');
        $this->addSql('ALTER TABLE historique DROP FOREIGN KEY FK_EDBFD5ECBF6A0032');
        $this->addSql('ALTER TABLE historique DROP FOREIGN KEY FK_EDBFD5ECFB88E14F');
        $this->addSql('ALTER TABLE lieu DROP FOREIGN KEY FK_2F577D5919EB6921');
        $this->addSql('ALTER TABLE programmation DROP FOREIGN KEY FK_5E9F80E3BF6A0032');
        $this->addSql('ALTER TABLE recommandation DROP FOREIGN KEY FK_C7782A2819EB6921');
        $this->addSql('ALTER TABLE statistique DROP FOREIGN KEY FK_73A038AD19EB6921');
        $this->addSql('ALTER TABLE statistique DROP FOREIGN KEY FK_73A038AD6AB213CC');
        $this->addSql('ALTER TABLE systeme_paiement DROP FOREIGN KEY FK_E31225327F2DEE08');
        $this->addSql('DROP TABLE administrateur');
        $this->addSql('DROP TABLE alerte');
        $this->addSql('DROP TABLE analyse');
        $this->addSql('DROP TABLE api_admin');
        $this->addSql('DROP TABLE api_alert');
        $this->addSql('DROP TABLE api_bill');
        $this->addSql('DROP TABLE api_consumption');
        $this->addSql('DROP TABLE api_device');
        $this->addSql('DROP TABLE api_history');
        $this->addSql('DROP TABLE api_payment');
        $this->addSql('DROP TABLE api_user');
        $this->addSql('DROP TABLE appareil');
        $this->addSql('DROP TABLE capteur');
        $this->addSql('DROP TABLE client');
        $this->addSql('DROP TABLE consommation_energie');
        $this->addSql('DROP TABLE facture');
        $this->addSql('DROP TABLE historique');
        $this->addSql('DROP TABLE lieu');
        $this->addSql('DROP TABLE programmation');
        $this->addSql('DROP TABLE recommandation');
        $this->addSql('DROP TABLE statistique');
        $this->addSql('DROP TABLE systeme_paiement');
        $this->addSql('DROP TABLE utilisateur');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
