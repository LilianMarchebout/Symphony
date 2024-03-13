<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240313105430 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__ls_produits AS SELECT id, denomination, code, data_creation, actif, descriptif, id_manuel FROM ls_produits');
        $this->addSql('DROP TABLE ls_produits');
        $this->addSql('CREATE TABLE ls_produits (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, denomination VARCHAR(255) NOT NULL, code VARCHAR(30) NOT NULL, data_creation DATETIME NOT NULL, actif BOOLEAN NOT NULL, descriptif CLOB NOT NULL, id_manuel INTEGER DEFAULT NULL)');
        $this->addSql('INSERT INTO ls_produits (id, denomination, code, data_creation, actif, descriptif, id_manuel) SELECT id, denomination, code, data_creation, actif, descriptif, id_manuel FROM __temp__ls_produits');
        $this->addSql('DROP TABLE __temp__ls_produits');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__ls_produits AS SELECT id, denomination, code, data_creation, actif, descriptif, id_manuel FROM ls_produits');
        $this->addSql('DROP TABLE ls_produits');
        $this->addSql('CREATE TABLE ls_produits (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, denomination VARCHAR(255) NOT NULL, code VARCHAR(30) NOT NULL, data_creation DATETIME NOT NULL, actif SMALLINT NOT NULL, descriptif CLOB NOT NULL, id_manuel INTEGER DEFAULT NULL)');
        $this->addSql('INSERT INTO ls_produits (id, denomination, code, data_creation, actif, descriptif, id_manuel) SELECT id, denomination, code, data_creation, actif, descriptif, id_manuel FROM __temp__ls_produits');
        $this->addSql('DROP TABLE __temp__ls_produits');
    }
}
