<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240313105000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE ls_manuels (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, url VARCHAR(255) NOT NULL, sommaire CLOB DEFAULT NULL)');
        $this->addSql('CREATE TABLE ls_produits (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, denomination VARCHAR(255) NOT NULL, code VARCHAR(30) NOT NULL, data_creation DATETIME NOT NULL, actif SMALLINT NOT NULL, descriptif CLOB NOT NULL, id_manuel INTEGER DEFAULT NULL)');
        $this->addSql('DROP TABLE manuel');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE manuel (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, url VARCHAR(255) NOT NULL COLLATE "BINARY", sommaire CLOB DEFAULT NULL COLLATE "BINARY")');
        $this->addSql('DROP TABLE ls_manuels');
        $this->addSql('DROP TABLE ls_produits');
    }
}
