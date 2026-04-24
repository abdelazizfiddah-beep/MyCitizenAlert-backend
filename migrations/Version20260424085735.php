<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260424085735 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alert ADD online TINYINT NOT NULL, ADD status VARCHAR(50) NOT NULL, ADD created_at DATETIME NOT NULL, ADD address VARCHAR(255) DEFAULT NULL, ADD category_id INT NOT NULL, ADD tenant_id INT NOT NULL');
        $this->addSql('ALTER TABLE alert ADD CONSTRAINT FK_17FD46C112469DE2 FOREIGN KEY (category_id) REFERENCES categories (id)');
        $this->addSql('ALTER TABLE alert ADD CONSTRAINT FK_17FD46C19033212A FOREIGN KEY (tenant_id) REFERENCES tenants (id)');
        $this->addSql('CREATE INDEX IDX_17FD46C112469DE2 ON alert (category_id)');
        $this->addSql('CREATE INDEX IDX_17FD46C19033212A ON alert (tenant_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alert DROP FOREIGN KEY FK_17FD46C112469DE2');
        $this->addSql('ALTER TABLE alert DROP FOREIGN KEY FK_17FD46C19033212A');
        $this->addSql('DROP INDEX IDX_17FD46C112469DE2 ON alert');
        $this->addSql('DROP INDEX IDX_17FD46C19033212A ON alert');
        $this->addSql('ALTER TABLE alert DROP online, DROP status, DROP created_at, DROP address, DROP category_id, DROP tenant_id');
    }
}
