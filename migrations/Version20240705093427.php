<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240705093427 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE command (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, site_id INT NOT NULL, command VARCHAR(100) NOT NULL, planning_date DATETIME NOT NULL, log_path VARCHAR(255) NOT NULL, status VARCHAR(70) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', launched_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_8ECAEAD4A76ED395 (user_id), INDEX IDX_8ECAEAD4F6BD1646 (site_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE crontab (id INT AUTO_INCREMENT NOT NULL, server_id INT NOT NULL, site_id INT NOT NULL, www_data TINYINT(1) NOT NULL, cmd_line VARCHAR(100) NOT NULL, log_path VARCHAR(100) NOT NULL, timing DATETIME NOT NULL, INDEX IDX_2DE1DF7E1844E6B7 (server_id), INDEX IDX_2DE1DF7EF6BD1646 (site_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE server (id INT AUTO_INCREMENT NOT NULL, host VARCHAR(70) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE site (id INT AUTO_INCREMENT NOT NULL, server_id INT NOT NULL, server_path VARCHAR(255) NOT NULL, host VARCHAR(70) NOT NULL, plateform VARCHAR(60) DEFAULT NULL, INDEX IDX_694309E41844E6B7 (server_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL COMMENT \'(DC2Type:json)\', password VARCHAR(255) NOT NULL, first_name VARCHAR(60) NOT NULL, last_name VARCHAR(60) NOT NULL, UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE command ADD CONSTRAINT FK_8ECAEAD4A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE command ADD CONSTRAINT FK_8ECAEAD4F6BD1646 FOREIGN KEY (site_id) REFERENCES site (id)');
        $this->addSql('ALTER TABLE crontab ADD CONSTRAINT FK_2DE1DF7E1844E6B7 FOREIGN KEY (server_id) REFERENCES server (id)');
        $this->addSql('ALTER TABLE crontab ADD CONSTRAINT FK_2DE1DF7EF6BD1646 FOREIGN KEY (site_id) REFERENCES site (id)');
        $this->addSql('ALTER TABLE site ADD CONSTRAINT FK_694309E41844E6B7 FOREIGN KEY (server_id) REFERENCES server (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE command DROP FOREIGN KEY FK_8ECAEAD4A76ED395');
        $this->addSql('ALTER TABLE command DROP FOREIGN KEY FK_8ECAEAD4F6BD1646');
        $this->addSql('ALTER TABLE crontab DROP FOREIGN KEY FK_2DE1DF7E1844E6B7');
        $this->addSql('ALTER TABLE crontab DROP FOREIGN KEY FK_2DE1DF7EF6BD1646');
        $this->addSql('ALTER TABLE site DROP FOREIGN KEY FK_694309E41844E6B7');
        $this->addSql('DROP TABLE command');
        $this->addSql('DROP TABLE crontab');
        $this->addSql('DROP TABLE server');
        $this->addSql('DROP TABLE site');
        $this->addSql('DROP TABLE user');
    }
}
