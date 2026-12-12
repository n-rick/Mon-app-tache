<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261212222239 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE journal (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, date_operation DATETIME NOT NULL, montant NUMERIC(8, 2) NOT NULL, type VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, utilisateur_id INTEGER NOT NULL, CONSTRAINT FK_C1A7E74DFB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_C1A7E74DFB88E14F ON journal (utilisateur_id)');
        $this->addSql('CREATE TABLE modele_tache (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, code VARCHAR(20) NOT NULL, nom VARCHAR(100) NOT NULL, icone VARCHAR(10) NOT NULL, duree_par_defaut INTEGER DEFAULT NULL)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_364B126A77153098 ON modele_tache (code)');
        $this->addSql('CREATE TABLE parametre_mensuel (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, mois VARCHAR(7) NOT NULL, est_cloture BOOLEAN NOT NULL, montant_final NUMERIC(8, 2) DEFAULT NULL, utilisateur_id INTEGER NOT NULL, CONSTRAINT FK_B985BB6FFB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_B985BB6FFB88E14F ON parametre_mensuel (utilisateur_id)');
        $this->addSql('CREATE TABLE statut_tache (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, code VARCHAR(20) NOT NULL, libelle VARCHAR(50) NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_A17A4F0B77153098 ON statut_tache (code)');
        $this->addSql('CREATE TABLE tache_planifiee (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, date_prevue DATE NOT NULL, penalite VARCHAR(255) NOT NULL, est_partagee BOOLEAN NOT NULL, duree_reelle INTEGER DEFAULT NULL, modele_tache_id INTEGER NOT NULL, statut_id INTEGER NOT NULL, CONSTRAINT FK_3E39818DBAFB633B FOREIGN KEY (modele_tache_id) REFERENCES modele_tache (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_3E39818DF6203804 FOREIGN KEY (statut_id) REFERENCES statut_tache (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_3E39818DBAFB633B ON tache_planifiee (modele_tache_id)');
        $this->addSql('CREATE INDEX IDX_3E39818DF6203804 ON tache_planifiee (statut_id)');
        $this->addSql('CREATE TABLE tache_assignation (tache_planifiee_id INTEGER NOT NULL, utilisateur_id INTEGER NOT NULL, PRIMARY KEY(tache_planifiee_id, utilisateur_id), CONSTRAINT FK_41A99BAEF2316CDF FOREIGN KEY (tache_planifiee_id) REFERENCES tache_planifiee (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_41A99BAEFB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_41A99BAEF2316CDF ON tache_assignation (tache_planifiee_id)');
        $this->addSql('CREATE INDEX IDX_41A99BAEFB88E14F ON tache_assignation (utilisateur_id)');
        $this->addSql('CREATE TABLE utilisateur (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, prenom VARCHAR(50) NOT NULL, role VARCHAR(255) NOT NULL, password VARCHAR(255) DEFAULT NULL, code_pin VARCHAR(4) DEFAULT NULL, solde_actuel NUMERIC(8, 2) NOT NULL)');
        $this->addSql('CREATE TABLE messenger_messages (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, body CLOB NOT NULL, headers CLOB NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL)');
        $this->addSql('CREATE INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 ON messenger_messages (queue_name, available_at, delivered_at, id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE journal');
        $this->addSql('DROP TABLE modele_tache');
        $this->addSql('DROP TABLE parametre_mensuel');
        $this->addSql('DROP TABLE statut_tache');
        $this->addSql('DROP TABLE tache_planifiee');
        $this->addSql('DROP TABLE tache_assignation');
        $this->addSql('DROP TABLE utilisateur');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
