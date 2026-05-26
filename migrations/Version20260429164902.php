<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260429164902 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE alertes_population (id INT AUTO_INCREMENT NOT NULL, type VARCHAR(50) NOT NULL, niveau VARCHAR(50) NOT NULL, titre VARCHAR(255) NOT NULL, message LONGTEXT NOT NULL, zone VARCHAR(255) DEFAULT NULL, lat DOUBLE PRECISION DEFAULT NULL, lng DOUBLE PRECISION DEFAULT NULL, rayon DOUBLE PRECISION DEFAULT NULL, emetteur VARCHAR(100) NOT NULL, active TINYINT NOT NULL, created_at DATETIME NOT NULL, expires_at DATETIME DEFAULT NULL, tenant_id INT NOT NULL, INDEX IDX_6BF352849033212A (tenant_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE alertes_population ADD CONSTRAINT FK_6BF352849033212A FOREIGN KEY (tenant_id) REFERENCES tenants (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alertes_population DROP FOREIGN KEY FK_6BF352849033212A');
        $this->addSql('DROP TABLE alertes_population');
    }
}
