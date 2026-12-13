<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261213212601 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE modele_tache ADD COLUMN montant NUMERIC(8, 2) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__modele_tache AS SELECT id, code, nom, icone, duree_par_defaut FROM modele_tache');
        $this->addSql('DROP TABLE modele_tache');
        $this->addSql('CREATE TABLE modele_tache (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, code VARCHAR(20) NOT NULL, nom VARCHAR(100) NOT NULL, icone VARCHAR(10) NOT NULL, duree_par_defaut INTEGER DEFAULT NULL)');
        $this->addSql('INSERT INTO modele_tache (id, code, nom, icone, duree_par_defaut) SELECT id, code, nom, icone, duree_par_defaut FROM __temp__modele_tache');
        $this->addSql('DROP TABLE __temp__modele_tache');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_364B126A77153098 ON modele_tache (code)');
    }
}
