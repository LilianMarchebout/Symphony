<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240320102021 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE ts_magasins (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, nom VARCHAR(255) DEFAULT NULL)');
        $this->addSql('CREATE TABLE ts_produits_magasins (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, id_produit INTEGER NOT NULL, id_magasin INTEGER NOT NULL, quantite INTEGER DEFAULT NULL, prix_unitaire DOUBLE PRECISION DEFAULT NULL, CONSTRAINT FK_BFBA5833F7384557 FOREIGN KEY (id_produit) REFERENCES ts_produits (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_BFBA58338A32F657 FOREIGN KEY (id_magasin) REFERENCES ts_magasins (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_BFBA5833F7384557 ON ts_produits_magasins (id_produit)');
        $this->addSql('CREATE INDEX IDX_BFBA58338A32F657 ON ts_produits_magasins (id_magasin)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_BFBA5833F73845578A32F657 ON ts_produits_magasins (id_produit, id_magasin)');
        $this->addSql('DROP TABLE produit_magasin');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE produit_magasin (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, id_produit INTEGER NOT NULL, id_magasin INTEGER NOT NULL, quantite INTEGER DEFAULT NULL, prix_unitaire DOUBLE PRECISION DEFAULT NULL, CONSTRAINT FK_9254D45EF7384557 FOREIGN KEY (id_produit) REFERENCES ts_produits (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_9254D45E8A32F657 FOREIGN KEY (id_magasin) REFERENCES magasin (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_9254D45E8A32F657 ON produit_magasin (id_magasin)');
        $this->addSql('CREATE INDEX IDX_9254D45EF7384557 ON produit_magasin (id_produit)');
        $this->addSql('DROP TABLE ts_magasins');
        $this->addSql('DROP TABLE ts_produits_magasins');
    }
}
