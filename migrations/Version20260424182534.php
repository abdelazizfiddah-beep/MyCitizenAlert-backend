<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260424182534 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE alert_audits (id INT AUTO_INCREMENT NOT NULL, action VARCHAR(60) NOT NULL, payload JSON NOT NULL, created_at DATETIME NOT NULL, alert_id INT NOT NULL, actor_id INT DEFAULT NULL, INDEX IDX_5777F6B93035F72 (alert_id), INDEX IDX_5777F6B10DAF24A (actor_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE alert_comments (id INT AUTO_INCREMENT NOT NULL, content LONGTEXT NOT NULL, internal TINYINT NOT NULL, created_at DATETIME NOT NULL, alert_id INT NOT NULL, author_id INT DEFAULT NULL, INDEX IDX_2A6A661193035F72 (alert_id), INDEX IDX_2A6A6611F675F31B (author_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE institutions (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(150) NOT NULL, type VARCHAR(80) NOT NULL, phone VARCHAR(20) DEFAULT NULL, email VARCHAR(180) DEFAULT NULL, tenant_id INT NOT NULL, INDEX IDX_CB5446649033212A (tenant_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE institution_category (institution_id INT NOT NULL, category_id INT NOT NULL, INDEX IDX_1829155F10405986 (institution_id), INDEX IDX_1829155F12469DE2 (category_id), PRIMARY KEY (institution_id, category_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE users (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, display_name VARCHAR(80) NOT NULL, phone VARCHAR(20) DEFAULT NULL, online_at DATETIME DEFAULT NULL, anonymous_alerts TINYINT NOT NULL, consent_given TINYINT NOT NULL, consent_at DATETIME DEFAULT NULL, tenant_id INT NOT NULL, UNIQUE INDEX UNIQ_1483A5E9E7927C74 (email), INDEX IDX_1483A5E99033212A (tenant_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE alert_audits ADD CONSTRAINT FK_5777F6B93035F72 FOREIGN KEY (alert_id) REFERENCES alert (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE alert_audits ADD CONSTRAINT FK_5777F6B10DAF24A FOREIGN KEY (actor_id) REFERENCES users (id)');
        $this->addSql('ALTER TABLE alert_comments ADD CONSTRAINT FK_2A6A661193035F72 FOREIGN KEY (alert_id) REFERENCES alert (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE alert_comments ADD CONSTRAINT FK_2A6A6611F675F31B FOREIGN KEY (author_id) REFERENCES users (id)');
        $this->addSql('ALTER TABLE institutions ADD CONSTRAINT FK_CB5446649033212A FOREIGN KEY (tenant_id) REFERENCES tenants (id)');
        $this->addSql('ALTER TABLE institution_category ADD CONSTRAINT FK_1829155F10405986 FOREIGN KEY (institution_id) REFERENCES institutions (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE institution_category ADD CONSTRAINT FK_1829155F12469DE2 FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE users ADD CONSTRAINT FK_1483A5E99033212A FOREIGN KEY (tenant_id) REFERENCES tenants (id)');
        $this->addSql('ALTER TABLE alert ADD danger_level INT NOT NULL, DROP updated_at, CHANGE tenant_id tenant_id INT NOT NULL, CHANGE category_id category_id INT NOT NULL, CHANGE priority_id priority_id INT NOT NULL, CHANGE images images JSON NOT NULL, CHANGE vocaux vocaux JSON NOT NULL, CHANGE sla_breached sla_breached TINYINT NOT NULL, CHANGE description description LONGTEXT DEFAULT NULL, CHANGE status status VARCHAR(255) NOT NULL, CHANGE created_at created_at DATETIME NOT NULL, CHANGE online online TINYINT NOT NULL');
        $this->addSql('ALTER TABLE alert ADD CONSTRAINT FK_17FD46C112469DE2 FOREIGN KEY (category_id) REFERENCES categories (id)');
        $this->addSql('ALTER TABLE alert ADD CONSTRAINT FK_17FD46C1497B19F9 FOREIGN KEY (priority_id) REFERENCES priorities (id)');
        $this->addSql('ALTER TABLE alert ADD CONSTRAINT FK_17FD46C19033212A FOREIGN KEY (tenant_id) REFERENCES tenants (id)');
        $this->addSql('ALTER TABLE alert ADD CONSTRAINT FK_17FD46C1E1CFE6F5 FOREIGN KEY (reporter_id) REFERENCES users (id)');
        $this->addSql('CREATE INDEX IDX_17FD46C112469DE2 ON alert (category_id)');
        $this->addSql('CREATE INDEX IDX_17FD46C1497B19F9 ON alert (priority_id)');
        $this->addSql('CREATE INDEX IDX_17FD46C19033212A ON alert (tenant_id)');
        $this->addSql('CREATE INDEX IDX_17FD46C1E1CFE6F5 ON alert (reporter_id)');
        $this->addSql('ALTER TABLE categories DROP created_at, DROP updated_at, CHANGE label label VARCHAR(80) NOT NULL, CHANGE icon icon VARCHAR(40) NOT NULL, CHANGE color color VARCHAR(7) NOT NULL, CHANGE institution_type institution_type VARCHAR(80) DEFAULT NULL, CHANGE force_anonymous force_anonymous TINYINT NOT NULL');
        $this->addSql('ALTER TABLE priorities DROP created_at, DROP updated_at, CHANGE label label VARCHAR(40) NOT NULL');
        $this->addSql('ALTER TABLE tenants DROP created_at, DROP updated_at, CHANGE name name VARCHAR(150) NOT NULL, CHANGE slug slug VARCHAR(100) NOT NULL, CHANGE subdomain subdomain VARCHAR(50) DEFAULT NULL, CHANGE active active TINYINT NOT NULL');
        $this->addSql('ALTER TABLE tenants RENAME INDEX slug TO UNIQ_B8FC96BB989D9B62');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alert_audits DROP FOREIGN KEY FK_5777F6B93035F72');
        $this->addSql('ALTER TABLE alert_audits DROP FOREIGN KEY FK_5777F6B10DAF24A');
        $this->addSql('ALTER TABLE alert_comments DROP FOREIGN KEY FK_2A6A661193035F72');
        $this->addSql('ALTER TABLE alert_comments DROP FOREIGN KEY FK_2A6A6611F675F31B');
        $this->addSql('ALTER TABLE institutions DROP FOREIGN KEY FK_CB5446649033212A');
        $this->addSql('ALTER TABLE institution_category DROP FOREIGN KEY FK_1829155F10405986');
        $this->addSql('ALTER TABLE institution_category DROP FOREIGN KEY FK_1829155F12469DE2');
        $this->addSql('ALTER TABLE users DROP FOREIGN KEY FK_1483A5E99033212A');
        $this->addSql('DROP TABLE alert_audits');
        $this->addSql('DROP TABLE alert_comments');
        $this->addSql('DROP TABLE institutions');
        $this->addSql('DROP TABLE institution_category');
        $this->addSql('DROP TABLE users');
        $this->addSql('DROP TABLE messenger_messages');
        $this->addSql('ALTER TABLE alert DROP FOREIGN KEY FK_17FD46C112469DE2');
        $this->addSql('ALTER TABLE alert DROP FOREIGN KEY FK_17FD46C1497B19F9');
        $this->addSql('ALTER TABLE alert DROP FOREIGN KEY FK_17FD46C19033212A');
        $this->addSql('ALTER TABLE alert DROP FOREIGN KEY FK_17FD46C1E1CFE6F5');
        $this->addSql('DROP INDEX IDX_17FD46C112469DE2 ON alert');
        $this->addSql('DROP INDEX IDX_17FD46C1497B19F9 ON alert');
        $this->addSql('DROP INDEX IDX_17FD46C19033212A ON alert');
        $this->addSql('DROP INDEX IDX_17FD46C1E1CFE6F5 ON alert');
        $this->addSql('ALTER TABLE alert ADD updated_at DATETIME DEFAULT NULL, DROP danger_level, CHANGE description description TEXT DEFAULT NULL, CHANGE images images JSON DEFAULT NULL, CHANGE vocaux vocaux JSON DEFAULT NULL, CHANGE online online TINYINT DEFAULT 1 NOT NULL, CHANGE status status VARCHAR(50) DEFAULT \'pending\' NOT NULL, CHANGE sla_breached sla_breached TINYINT DEFAULT 0 NOT NULL, CHANGE created_at created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL, CHANGE category_id category_id INT DEFAULT NULL, CHANGE priority_id priority_id INT DEFAULT NULL, CHANGE tenant_id tenant_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE categories ADD created_at DATETIME DEFAULT NULL, ADD updated_at DATETIME DEFAULT NULL, CHANGE label label VARCHAR(255) NOT NULL, CHANGE icon icon VARCHAR(255) DEFAULT NULL, CHANGE color color VARCHAR(7) DEFAULT NULL, CHANGE institution_type institution_type VARCHAR(50) DEFAULT NULL, CHANGE force_anonymous force_anonymous TINYINT DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE priorities ADD created_at DATETIME DEFAULT NULL, ADD updated_at DATETIME DEFAULT NULL, CHANGE label label VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE tenants ADD created_at DATETIME DEFAULT NULL, ADD updated_at DATETIME DEFAULT NULL, CHANGE slug slug VARCHAR(255) NOT NULL, CHANGE name name VARCHAR(255) NOT NULL, CHANGE subdomain subdomain VARCHAR(255) DEFAULT NULL, CHANGE active active TINYINT DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE tenants RENAME INDEX uniq_b8fc96bb989d9b62 TO slug');
    }
}
