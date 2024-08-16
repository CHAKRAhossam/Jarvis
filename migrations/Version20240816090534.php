<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240816090534 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
       
        $this->addSql('ALTER TABLE crontab ADD owner_id INT DEFAULT NULL, ADD status VARCHAR(70) NOT NULL, CHANGE created_at created_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE crontab ADD CONSTRAINT FK_2DE1DF7E7E3C61F9 FOREIGN KEY (owner_id) REFERENCES user (id)');
        $this->addSql('CREATE INDEX IDX_2DE1DF7E7E3C61F9 ON crontab (owner_id)');
        $this->addSql('ALTER TABLE server ADD created_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE site ADD created_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE user ADD created_at DATETIME DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE action RENAME INDEX idx_47cc8c92a76ed395 TO IDX_548F1EFA76ED395');
        $this->addSql('ALTER TABLE crontab DROP FOREIGN KEY FK_2DE1DF7E7E3C61F9');
        $this->addSql('DROP INDEX IDX_2DE1DF7E7E3C61F9 ON crontab');
        $this->addSql('ALTER TABLE crontab DROP owner_id, DROP status, CHANGE created_at created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE server DROP created_at');
        $this->addSql('ALTER TABLE site DROP created_at');
        $this->addSql('ALTER TABLE user DROP created_at');
    }
}
