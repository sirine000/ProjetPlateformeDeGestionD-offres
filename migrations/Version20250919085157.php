<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250919085157 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE cv DROP FOREIGN KEY FK_B66FFE92F60C803');
        $this->addSql('ALTER TABLE cv DROP FOREIGN KEY FK_B66FFE92F8C1DF42');
        $this->addSql('DROP INDEX IDX_B66FFE92F60C803 ON cv');
        $this->addSql('DROP INDEX IDX_B66FFE92F8C1DF42 ON cv');
        $this->addSql('ALTER TABLE cv DROP id_education_id, DROP id_experience_id');
        $this->addSql('ALTER TABLE education ADD cv_id INT NOT NULL');
        $this->addSql('ALTER TABLE education ADD CONSTRAINT FK_DB0A5ED2CFE419E2 FOREIGN KEY (cv_id) REFERENCES cv (id)');
        $this->addSql('CREATE INDEX IDX_DB0A5ED2CFE419E2 ON education (cv_id)');
        $this->addSql('ALTER TABLE experience ADD cv_id INT NOT NULL, CHANGE date_fin date_fin DATE DEFAULT NULL');
        $this->addSql('ALTER TABLE experience ADD CONSTRAINT FK_590C103CFE419E2 FOREIGN KEY (cv_id) REFERENCES cv (id)');
        $this->addSql('CREATE INDEX IDX_590C103CFE419E2 ON experience (cv_id)');
        $this->addSql('ALTER TABLE recruteurs CHANGE nom_entreprise nom_entreprise VARCHAR(255) NOT NULL, CHANGE adresse adresse VARCHAR(255) NOT NULL, CHANGE description_entreprise description_entreprise VARCHAR(255) NOT NULL, CHANGE logo_entreprise logo_entreprise VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE cv ADD id_education_id INT NOT NULL, ADD id_experience_id INT NOT NULL');
        $this->addSql('ALTER TABLE cv ADD CONSTRAINT FK_B66FFE92F60C803 FOREIGN KEY (id_education_id) REFERENCES education (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE cv ADD CONSTRAINT FK_B66FFE92F8C1DF42 FOREIGN KEY (id_experience_id) REFERENCES experience (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_B66FFE92F60C803 ON cv (id_education_id)');
        $this->addSql('CREATE INDEX IDX_B66FFE92F8C1DF42 ON cv (id_experience_id)');
        $this->addSql('ALTER TABLE experience DROP FOREIGN KEY FK_590C103CFE419E2');
        $this->addSql('DROP INDEX IDX_590C103CFE419E2 ON experience');
        $this->addSql('ALTER TABLE experience DROP cv_id, CHANGE date_fin date_fin DATE NOT NULL');
        $this->addSql('ALTER TABLE education DROP FOREIGN KEY FK_DB0A5ED2CFE419E2');
        $this->addSql('DROP INDEX IDX_DB0A5ED2CFE419E2 ON education');
        $this->addSql('ALTER TABLE education DROP cv_id');
        $this->addSql('ALTER TABLE recruteurs CHANGE nom_entreprise nom_entreprise VARCHAR(255) DEFAULT NULL, CHANGE adresse adresse VARCHAR(255) DEFAULT NULL, CHANGE description_entreprise description_entreprise VARCHAR(255) DEFAULT NULL, CHANGE logo_entreprise logo_entreprise VARCHAR(255) DEFAULT NULL');
    }
}
