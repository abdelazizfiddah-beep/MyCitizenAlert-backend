<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260429173410 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alertes_population ADD photos JSON DEFAULT NULL, ADD description_physique LONGTEXT DEFAULT NULL, ADD vehicule VARCHAR(255) DEFAULT NULL, ADD contact_dedie VARCHAR(20) DEFAULT NULL, ADD dernier_lieu_vu VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alertes_population DROP photos, DROP description_physique, DROP vehicule, DROP contact_dedie, DROP dernier_lieu_vu');
    }
}
