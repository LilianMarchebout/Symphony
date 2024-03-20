<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240320080936 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE asso_habitants_etablissements (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, id_habitant INTEGER NOT NULL, id_etablissement INTEGER NOT NULL, annee INTEGER NOT NULL, CONSTRAINT FK_9D5FE63ACB76111E FOREIGN KEY (id_habitant) REFERENCES habitant (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_9D5FE63A9ED58849 FOREIGN KEY (id_etablissement) REFERENCES etablissement (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_9D5FE63ACB76111E ON asso_habitants_etablissements (id_habitant)');
        $this->addSql('CREATE INDEX IDX_9D5FE63A9ED58849 ON asso_habitants_etablissements (id_etablissement)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_9D5FE63ACB76111E9ED58849DE92C5CF ON asso_habitants_etablissements (id_habitant, id_etablissement, annee)');
        $this->addSql('CREATE TABLE habitant (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, id_permis INTEGER DEFAULT NULL, id_ville INTEGER DEFAULT NULL, nom VARCHAR(255) NOT NULL, CONSTRAINT FK_9BADFD8B310F21BE FOREIGN KEY (id_permis) REFERENCES permis (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_9BADFD8BAD4698F3 FOREIGN KEY (id_ville) REFERENCES ville (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_9BADFD8B310F21BE ON habitant (id_permis)');
        $this->addSql('CREATE INDEX IDX_9BADFD8BAD4698F3 ON habitant (id_ville)');
        $this->addSql('CREATE TABLE asso_habitants_nationalites (id_habitant INTEGER NOT NULL, id_nationalite INTEGER NOT NULL, PRIMARY KEY(id_habitant, id_nationalite), CONSTRAINT FK_CC3BA8C2CB76111E FOREIGN KEY (id_habitant) REFERENCES habitant (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_CC3BA8C286D61AC8 FOREIGN KEY (id_nationalite) REFERENCES nationalite (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_CC3BA8C2CB76111E ON asso_habitants_nationalites (id_habitant)');
        $this->addSql('CREATE INDEX IDX_CC3BA8C286D61AC8 ON asso_habitants_nationalites (id_nationalite)');
        $this->addSql('CREATE TABLE nationalite (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, nom VARCHAR(255) NOT NULL)');
        $this->addSql('CREATE TABLE permis (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, prefecture VARCHAR(255) NOT NULL)');
        $this->addSql('CREATE TABLE ts_manuels (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, url VARCHAR(255) NOT NULL, sommaire CLOB DEFAULT NULL)');
        $this->addSql('CREATE TABLE ts_produits (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, denomination VARCHAR(255) NOT NULL, code VARCHAR(30) NOT NULL --code barre
        , date_creation DATETIME NOT NULL, actif BOOLEAN DEFAULT 0 NOT NULL, descriptif CLOB NOT NULL)');
        $this->addSql('CREATE TABLE ville (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, nom VARCHAR(255) NOT NULL)');
        $this->addSql('DROP TABLE ls_manuels');
        $this->addSql('DROP TABLE ls_produits');
        $this->addSql('CREATE TEMPORARY TABLE __temp__etablissement AS SELECT id, nom FROM etablissement');
        $this->addSql('DROP TABLE etablissement');
        $this->addSql('CREATE TABLE etablissement (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, nom VARCHAR(255) NOT NULL)');
        $this->addSql('INSERT INTO etablissement (id, nom) SELECT id, nom FROM __temp__etablissement');
        $this->addSql('DROP TABLE __temp__etablissement');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE ls_manuels (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, url VARCHAR(255) NOT NULL COLLATE "BINARY", sommaire CLOB DEFAULT NULL COLLATE "BINARY")');
        $this->addSql('CREATE TABLE ls_produits (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, denomination VARCHAR(255) NOT NULL COLLATE "BINARY", code VARCHAR(30) NOT NULL COLLATE "BINARY", date_creation DATETIME NOT NULL, actif BOOLEAN NOT NULL, descriptif CLOB NOT NULL COLLATE "BINARY", id_manuel INTEGER DEFAULT NULL)');
        $this->addSql('DROP TABLE asso_habitants_etablissements');
        $this->addSql('DROP TABLE habitant');
        $this->addSql('DROP TABLE asso_habitants_nationalites');
        $this->addSql('DROP TABLE nationalite');
        $this->addSql('DROP TABLE permis');
        $this->addSql('DROP TABLE ts_manuels');
        $this->addSql('DROP TABLE ts_produits');
        $this->addSql('DROP TABLE ville');
        $this->addSql('CREATE TEMPORARY TABLE __temp__etablissement AS SELECT id, nom FROM etablissement');
        $this->addSql('DROP TABLE etablissement');
        $this->addSql('CREATE TABLE etablissement (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, nom VARCHAR(255) DEFAULT NULL)');
        $this->addSql('INSERT INTO etablissement (id, nom) SELECT id, nom FROM __temp__etablissement');
        $this->addSql('DROP TABLE __temp__etablissement');
    }
}
