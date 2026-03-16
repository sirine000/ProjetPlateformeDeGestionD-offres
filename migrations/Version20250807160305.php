<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250807160305 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE candidat ADD id INT NOT NULL, ADD PRIMARY KEY (id)');
        $this->addSql('ALTER TABLE candidat ADD CONSTRAINT FK_6AB5B471BF396750 FOREIGN KEY (id) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE recruteurs ADD id INT NOT NULL, ADD PRIMARY KEY (id)');
        $this->addSql('ALTER TABLE recruteurs ADD CONSTRAINT FK_FF2BD367BF396750 FOREIGN KEY (id) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE user ADD type VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE candidat DROP FOREIGN KEY FK_6AB5B471BF396750');
        $this->addSql('DROP INDEX `primary` ON candidat');
        $this->addSql('ALTER TABLE candidat DROP id');
        $this->addSql('ALTER TABLE recruteurs DROP FOREIGN KEY FK_FF2BD367BF396750');
        $this->addSql('DROP INDEX `primary` ON recruteurs');
        $this->addSql('ALTER TABLE recruteurs DROP id');
        $this->addSql('ALTER TABLE user DROP type');
    }
}
