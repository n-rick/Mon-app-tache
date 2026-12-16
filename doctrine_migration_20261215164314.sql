-- Doctrine Migration File Generated on 2026-12-15 16:43:14

-- Version DoctrineMigrations\Version20261215100924
ALTER TABLE parametre_mensuel ADD COLUMN montant_base NUMERIC(8, 2) NOT NULL;
CREATE TEMPORARY TABLE __temp__utilisateur AS SELECT id, prenom, role, mot_de_passe, code_pin, solde_actuel FROM utilisateur;
DROP TABLE utilisateur;
CREATE TABLE utilisateur (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, prenom VARCHAR(50) NOT NULL, role VARCHAR(255) NOT NULL, mot_de_passe VARCHAR(255) DEFAULT NULL, code_pin VARCHAR(4) DEFAULT NULL, solde_actuel NUMERIC(8, 2) NOT NULL);
INSERT INTO utilisateur (id, prenom, role, mot_de_passe, code_pin, solde_actuel) SELECT id, prenom, role, mot_de_passe, code_pin, solde_actuel FROM __temp__utilisateur;
DROP TABLE __temp__utilisateur;
