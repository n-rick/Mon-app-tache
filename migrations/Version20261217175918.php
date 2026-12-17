<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261217175918 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE configuration (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, montant_base_defaut NUMERIC(8, 2) NOT NULL, jour_debut SMALLINT NOT NULL, duree_cycle_jours INTEGER NOT NULL)');
        $this->addSql('CREATE TABLE periode (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, date_debut DATE NOT NULL, date_fin DATE NOT NULL, libelle VARCHAR(100) DEFAULT NULL, montant_base NUMERIC(8, 2) NOT NULL, est_cloture BOOLEAN NOT NULL, montant_final NUMERIC(8, 2) DEFAULT NULL, utilisateur_id INTEGER NOT NULL, CONSTRAINT FK_93C32DF3FB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_93C32DF3FB88E14F ON periode (utilisateur_id)');
        $this->addSql('CREATE TABLE prime (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, code VARCHAR(50) NOT NULL, libelle VARCHAR(150) NOT NULL, montant_defaut NUMERIC(8, 2) NOT NULL, actif BOOLEAN NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_544B0F5777153098 ON prime (code)');
        $this->addSql('DROP TABLE parametre_mensuel');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE parametre_mensuel (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, mois VARCHAR(7) NOT NULL COLLATE "BINARY", est_cloture BOOLEAN NOT NULL, montant_final NUMERIC(8, 2) DEFAULT NULL, utilisateur_id INTEGER NOT NULL, montant_base NUMERIC(8, 2) NOT NULL, CONSTRAINT FK_B985BB6FFB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_B985BB6FFB88E14F ON parametre_mensuel (utilisateur_id)');
        $this->addSql('DROP TABLE configuration');
        $this->addSql('DROP TABLE periode');
        $this->addSql('DROP TABLE prime');
    }
}
