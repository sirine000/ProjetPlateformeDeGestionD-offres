<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250911102416 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE cv ADD id_experience_id INT NOT NULL');
        $this->addSql('ALTER TABLE cv ADD CONSTRAINT FK_B66FFE92F8C1DF42 FOREIGN KEY (id_experience_id) REFERENCES experience (id)');
        $this->addSql('CREATE INDEX IDX_B66FFE92F8C1DF42 ON cv (id_experience_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE cv DROP FOREIGN KEY FK_B66FFE92F8C1DF42');
        $this->addSql('DROP INDEX IDX_B66FFE92F8C1DF42 ON cv');
        $this->addSql('ALTER TABLE cv DROP id_experience_id');
    }
}
