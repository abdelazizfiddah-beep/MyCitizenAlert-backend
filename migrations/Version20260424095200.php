<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260424095200 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alert ADD title VARCHAR(255) NOT NULL, ADD description LONGTEXT DEFAULT NULL, ADD images JSON NOT NULL, ADD vocaux JSON NOT NULL, ADD sla_breached TINYINT NOT NULL, ADD sla_due_at DATETIME DEFAULT NULL, ADD reporter_id INT DEFAULT NULL, CHANGE status status VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE alert ADD CONSTRAINT FK_17FD46C1E1CFE6F5 FOREIGN KEY (reporter_id) REFERENCES users (id)');
        $this->addSql('CREATE INDEX IDX_17FD46C1E1CFE6F5 ON alert (reporter_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alert DROP FOREIGN KEY FK_17FD46C1E1CFE6F5');
        $this->addSql('DROP INDEX IDX_17FD46C1E1CFE6F5 ON alert');
        $this->addSql('ALTER TABLE alert DROP title, DROP description, DROP images, DROP vocaux, DROP sla_breached, DROP sla_due_at, DROP reporter_id, CHANGE status status VARCHAR(50) NOT NULL');
    }
}
