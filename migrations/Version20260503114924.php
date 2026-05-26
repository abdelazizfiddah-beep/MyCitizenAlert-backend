<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260503114924 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE alert_history (id INT AUTO_INCREMENT NOT NULL, ancien_statut VARCHAR(50) NOT NULL, nouveau_statut VARCHAR(50) NOT NULL, commentaire VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL, alert_id INT NOT NULL, auteur_id INT DEFAULT NULL, INDEX IDX_B9E9D78993035F72 (alert_id), INDEX IDX_B9E9D78960BB6FE6 (auteur_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE alert_history ADD CONSTRAINT FK_B9E9D78993035F72 FOREIGN KEY (alert_id) REFERENCES alert (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE alert_history ADD CONSTRAINT FK_B9E9D78960BB6FE6 FOREIGN KEY (auteur_id) REFERENCES users (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alert_history DROP FOREIGN KEY FK_B9E9D78993035F72');
        $this->addSql('ALTER TABLE alert_history DROP FOREIGN KEY FK_B9E9D78960BB6FE6');
        $this->addSql('DROP TABLE alert_history');
    }
}
