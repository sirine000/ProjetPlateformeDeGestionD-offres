<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250920122253 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE cv CHANGE photo photo VARCHAR(255) DEFAULT NULL, CHANGE loisirs loisirs VARCHAR(255) DEFAULT NULL, CHANGE adresse adresse VARCHAR(255) DEFAULT NULL, CHANGE tel tel INT DEFAULT NULL, CHANGE langue langue VARCHAR(255) DEFAULT NULL, CHANGE description_poste description_poste VARCHAR(255) NOT NULL, CHANGE id_cv candidat_id INT NOT NULL');
        $this->addSql('ALTER TABLE cv ADD CONSTRAINT FK_B66FFE928D0EB82 FOREIGN KEY (candidat_id) REFERENCES candidat (id)');
        $this->addSql('CREATE INDEX IDX_B66FFE928D0EB82 ON cv (candidat_id)');
        $this->addSql('ALTER TABLE education DROP FOREIGN KEY FK_education_cv');
        $this->addSql('ALTER TABLE education ADD CONSTRAINT FK_DB0A5ED276120795 FOREIGN KEY (id_cv) REFERENCES cv (id)');
        $this->addSql('ALTER TABLE education RENAME INDEX idx_education_cv TO IDX_DB0A5ED276120795');
        $this->addSql('ALTER TABLE experience DROP FOREIGN KEY FK_experience_cv');
        $this->addSql('ALTER TABLE experience CHANGE date_fin date_fin DATE DEFAULT NULL');
        $this->addSql('ALTER TABLE experience ADD CONSTRAINT FK_590C10376120795 FOREIGN KEY (id_cv) REFERENCES cv (id)');
        $this->addSql('ALTER TABLE experience RENAME INDEX idx_experience_cv TO IDX_590C10376120795');
        $this->addSql('ALTER TABLE recruteurs CHANGE nom_entreprise nom_entreprise VARCHAR(255) NOT NULL, CHANGE adresse adresse VARCHAR(255) NOT NULL, CHANGE description_entreprise description_entreprise VARCHAR(255) NOT NULL, CHANGE logo_entreprise logo_entreprise VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE cv DROP FOREIGN KEY FK_B66FFE928D0EB82');
        $this->addSql('DROP INDEX IDX_B66FFE928D0EB82 ON cv');
        $this->addSql('ALTER TABLE cv CHANGE photo photo VARCHAR(255) NOT NULL, CHANGE loisirs loisirs VARCHAR(255) NOT NULL, CHANGE adresse adresse VARCHAR(255) NOT NULL, CHANGE tel tel INT NOT NULL, CHANGE langue langue VARCHAR(255) NOT NULL, CHANGE description_poste description_poste VARCHAR(255) DEFAULT NULL, CHANGE candidat_id id_cv INT NOT NULL');
        $this->addSql('ALTER TABLE recruteurs CHANGE nom_entreprise nom_entreprise VARCHAR(255) DEFAULT NULL, CHANGE adresse adresse VARCHAR(255) DEFAULT NULL, CHANGE description_entreprise description_entreprise VARCHAR(255) DEFAULT NULL, CHANGE logo_entreprise logo_entreprise VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE education DROP FOREIGN KEY FK_DB0A5ED276120795');
        $this->addSql('ALTER TABLE education ADD CONSTRAINT FK_education_cv FOREIGN KEY (id_cv) REFERENCES cv (id) ON UPDATE NO ACTION ON DELETE CASCADE');
        $this->addSql('ALTER TABLE education RENAME INDEX idx_db0a5ed276120795 TO IDX_education_cv');
        $this->addSql('ALTER TABLE experience DROP FOREIGN KEY FK_590C10376120795');
        $this->addSql('ALTER TABLE experience CHANGE date_fin date_fin DATE NOT NULL');
        $this->addSql('ALTER TABLE experience ADD CONSTRAINT FK_experience_cv FOREIGN KEY (id_cv) REFERENCES cv (id) ON UPDATE NO ACTION ON DELETE CASCADE');
        $this->addSql('ALTER TABLE experience RENAME INDEX idx_590c10376120795 TO IDX_experience_cv');
    }
}
