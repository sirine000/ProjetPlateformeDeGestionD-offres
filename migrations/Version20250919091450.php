<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250919091450 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE cv DROP id_cv');
        $this->addSql('ALTER TABLE education ADD id_cv INT NOT NULL');
        $this->addSql('ALTER TABLE education ADD CONSTRAINT FK_DB0A5ED276120795 FOREIGN KEY (id_cv) REFERENCES cv (id)');
        $this->addSql('CREATE INDEX IDX_DB0A5ED276120795 ON education (id_cv)');
        $this->addSql('ALTER TABLE experience ADD id_cv INT NOT NULL, CHANGE date_fin date_fin DATE DEFAULT NULL');
        $this->addSql('ALTER TABLE experience ADD CONSTRAINT FK_590C10376120795 FOREIGN KEY (id_cv) REFERENCES cv (id)');
        $this->addSql('CREATE INDEX IDX_590C10376120795 ON experience (id_cv)');
        $this->addSql('ALTER TABLE recruteurs CHANGE nom_entreprise nom_entreprise VARCHAR(255) NOT NULL, CHANGE adresse adresse VARCHAR(255) NOT NULL, CHANGE description_entreprise description_entreprise VARCHAR(255) NOT NULL, CHANGE logo_entreprise logo_entreprise VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE cv ADD id_cv INT NOT NULL');
        $this->addSql('ALTER TABLE education DROP FOREIGN KEY FK_DB0A5ED276120795');
        $this->addSql('DROP INDEX IDX_DB0A5ED276120795 ON education');
        $this->addSql('ALTER TABLE education DROP id_cv');
        $this->addSql('ALTER TABLE recruteurs CHANGE nom_entreprise nom_entreprise VARCHAR(255) DEFAULT NULL, CHANGE adresse adresse VARCHAR(255) DEFAULT NULL, CHANGE description_entreprise description_entreprise VARCHAR(255) DEFAULT NULL, CHANGE logo_entreprise logo_entreprise VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE experience DROP FOREIGN KEY FK_590C10376120795');
        $this->addSql('DROP INDEX IDX_590C10376120795 ON experience');
        $this->addSql('ALTER TABLE experience DROP id_cv, CHANGE date_fin date_fin DATE NOT NULL');
    }
}
