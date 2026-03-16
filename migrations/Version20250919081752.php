<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250919081752 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE cv DROP FOREIGN KEY FK_B66FFE92F8C1DF42');
        $this->addSql('DROP INDEX IDX_B66FFE92F8C1DF42 ON cv');
        $this->addSql('ALTER TABLE cv CHANGE id_experience_id id_cv INT NOT NULL');
        $this->addSql('ALTER TABLE experience ADD id_exper_id INT NOT NULL');
        $this->addSql('ALTER TABLE experience ADD CONSTRAINT FK_590C10370B382A6 FOREIGN KEY (id_exper_id) REFERENCES cv (id)');
        $this->addSql('CREATE INDEX IDX_590C10370B382A6 ON experience (id_exper_id)');
        $this->addSql('ALTER TABLE recruteurs CHANGE nom_entreprise nom_entreprise VARCHAR(255) NOT NULL, CHANGE adresse adresse VARCHAR(255) NOT NULL, CHANGE description_entreprise description_entreprise VARCHAR(255) NOT NULL, CHANGE logo_entreprise logo_entreprise VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE cv CHANGE id_cv id_experience_id INT NOT NULL');
        $this->addSql('ALTER TABLE cv ADD CONSTRAINT FK_B66FFE92F8C1DF42 FOREIGN KEY (id_experience_id) REFERENCES experience (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_B66FFE92F8C1DF42 ON cv (id_experience_id)');
        $this->addSql('ALTER TABLE experience DROP FOREIGN KEY FK_590C10370B382A6');
        $this->addSql('DROP INDEX IDX_590C10370B382A6 ON experience');
        $this->addSql('ALTER TABLE experience DROP id_exper_id');
        $this->addSql('ALTER TABLE recruteurs CHANGE nom_entreprise nom_entreprise VARCHAR(255) DEFAULT NULL, CHANGE adresse adresse VARCHAR(255) DEFAULT NULL, CHANGE description_entreprise description_entreprise VARCHAR(255) DEFAULT NULL, CHANGE logo_entreprise logo_entreprise VARCHAR(255) DEFAULT NULL');
    }
}
