<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250927152851 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE candidature (id INT AUTO_INCREMENT NOT NULL, lette_de_motivation VARCHAR(255) NOT NULL, status VARCHAR(255) NOT NULL, reponse VARCHAR(255) NOT NULL, date_candidature DATE NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE cv DROP id_cv, CHANGE photo photo VARCHAR(255) DEFAULT NULL, CHANGE loisirs loisirs VARCHAR(255) DEFAULT NULL, CHANGE adresse adresse VARCHAR(255) DEFAULT NULL, CHANGE tel tel INT DEFAULT NULL, CHANGE langue langue VARCHAR(255) DEFAULT NULL, CHANGE description_poste description_poste VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE cv ADD CONSTRAINT FK_B66FFE928D0EB82 FOREIGN KEY (candidat_id) REFERENCES candidat (id)');
        $this->addSql('CREATE INDEX IDX_B66FFE928D0EB82 ON cv (candidat_id)');
        $this->addSql('ALTER TABLE education DROP FOREIGN KEY FK_education_cv');
        $this->addSql('ALTER TABLE education ADD CONSTRAINT FK_DB0A5ED276120795 FOREIGN KEY (id_cv) REFERENCES cv (id)');
        $this->addSql('ALTER TABLE education RENAME INDEX idx_education_cv TO IDX_DB0A5ED276120795');
        $this->addSql('ALTER TABLE experience DROP FOREIGN KEY FK_experience_cv');
        $this->addSql('ALTER TABLE experience CHANGE date_fin date_fin DATE DEFAULT NULL');
        $this->addSql('ALTER TABLE experience ADD CONSTRAINT FK_590C10376120795 FOREIGN KEY (id_cv) REFERENCES cv (id)');
        $this->addSql('ALTER TABLE experience RENAME INDEX idx_experience_cv TO IDX_590C10376120795');
        $this->addSql('ALTER TABLE offre CHANGE logo logo VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE offre ADD CONSTRAINT FK_AF86866FBB0859F1 FOREIGN KEY (recruteur_id) REFERENCES recruteurs (id)');
        $this->addSql('CREATE INDEX IDX_AF86866FBB0859F1 ON offre (recruteur_id)');
        $this->addSql('ALTER TABLE recruteurs CHANGE nom_entreprise nom_entreprise VARCHAR(255) NOT NULL, CHANGE adresse adresse VARCHAR(255) NOT NULL, CHANGE description_entreprise description_entreprise VARCHAR(255) NOT NULL, CHANGE logo_entreprise logo_entreprise VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE user CHANGE nom_et_prenom nom_et_prenom VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE candidature');
        $this->addSql('ALTER TABLE cv DROP FOREIGN KEY FK_B66FFE928D0EB82');
        $this->addSql('DROP INDEX IDX_B66FFE928D0EB82 ON cv');
        $this->addSql('ALTER TABLE cv ADD id_cv INT NOT NULL, CHANGE photo photo VARCHAR(255) NOT NULL, CHANGE loisirs loisirs VARCHAR(255) NOT NULL, CHANGE adresse adresse VARCHAR(255) NOT NULL, CHANGE tel tel INT NOT NULL, CHANGE langue langue VARCHAR(255) NOT NULL, CHANGE description_poste description_poste VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE offre DROP FOREIGN KEY FK_AF86866FBB0859F1');
        $this->addSql('DROP INDEX IDX_AF86866FBB0859F1 ON offre');
        $this->addSql('ALTER TABLE offre CHANGE logo logo VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE user CHANGE nom_et_prenom nom_et_prenom VARCHAR(255) NOT NULL');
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
