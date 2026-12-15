<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261215100924 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE parametre_mensuel ADD COLUMN montant_base NUMERIC(8, 2) NOT NULL');
        $this->addSql('CREATE TEMPORARY TABLE __temp__utilisateur AS SELECT id, prenom, role, password, code_pin, solde_actuel FROM utilisateur');
        $this->addSql('DROP TABLE utilisateur');
        $this->addSql('CREATE TABLE utilisateur (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, prenom VARCHAR(50) NOT NULL, role VARCHAR(255) NOT NULL, mot_de_passe VARCHAR(255) DEFAULT NULL, code_pin VARCHAR(4) DEFAULT NULL, solde_actuel NUMERIC(8, 2) NOT NULL)');
        $this->addSql('INSERT INTO utilisateur (id, prenom, role, mot_de_passe, code_pin, solde_actuel) SELECT id, prenom, role, password, code_pin, solde_actuel FROM __temp__utilisateur');
        $this->addSql('DROP TABLE __temp__utilisateur');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__parametre_mensuel AS SELECT id, mois, est_cloture, montant_final, utilisateur_id FROM parametre_mensuel');
        $this->addSql('DROP TABLE parametre_mensuel');
        $this->addSql('CREATE TABLE parametre_mensuel (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, mois VARCHAR(7) NOT NULL, est_cloture BOOLEAN NOT NULL, montant_final NUMERIC(8, 2) DEFAULT NULL, utilisateur_id INTEGER NOT NULL, CONSTRAINT FK_B985BB6FFB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO parametre_mensuel (id, mois, est_cloture, montant_final, utilisateur_id) SELECT id, mois, est_cloture, montant_final, utilisateur_id FROM __temp__parametre_mensuel');
        $this->addSql('DROP TABLE __temp__parametre_mensuel');
        $this->addSql('CREATE INDEX IDX_B985BB6FFB88E14F ON parametre_mensuel (utilisateur_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__utilisateur AS SELECT id, prenom, role, mot_de_passe, code_pin, solde_actuel FROM utilisateur');
        $this->addSql('DROP TABLE utilisateur');
        $this->addSql('CREATE TABLE utilisateur (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, prenom VARCHAR(50) NOT NULL, role VARCHAR(255) NOT NULL, password VARCHAR(255) DEFAULT NULL, code_pin VARCHAR(4) DEFAULT NULL, solde_actuel NUMERIC(8, 2) NOT NULL)');
        $this->addSql('INSERT INTO utilisateur (id, prenom, role, password, code_pin, solde_actuel) SELECT id, prenom, role, mot_de_passe, code_pin, solde_actuel FROM __temp__utilisateur');
        $this->addSql('DROP TABLE __temp__utilisateur');
    }
}
