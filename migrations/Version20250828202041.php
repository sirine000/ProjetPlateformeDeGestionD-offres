<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250828202041 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE offre (id INT AUTO_INCREMENT NOT NULL, nom_offre VARCHAR(255) NOT NULL, adresse VARCHAR(255) NOT NULL, nbre_poste INT NOT NULL, type_emploi VARCHAR(255) NOT NULL, experience INT NOT NULL, niveau_etude VARCHAR(255) NOT NULL, renumeration INT NOT NULL, langue VARCHAR(255) NOT NULL, genre VARCHAR(255) NOT NULL, description_poste VARCHAR(255) NOT NULL, exigence VARCHAR(255) NOT NULL, type_contrat VARCHAR(255) NOT NULL, tel INT NOT NULL, email VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE user CHANGE discr discr VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE offre');
        $this->addSql('ALTER TABLE user CHANGE discr discr VARCHAR(255) DEFAULT NULL');
    }
}
