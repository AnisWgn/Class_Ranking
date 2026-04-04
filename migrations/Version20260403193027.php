<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260403193027 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Journal d’audit des actions CRUD EasyAdmin.';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE admin_audit_log (id INT AUTO_INCREMENT NOT NULL, created_at DATETIME NOT NULL, action VARCHAR(16) NOT NULL, entity_fqcn VARCHAR(255) NOT NULL, entity_short_name VARCHAR(128) NOT NULL, entity_id VARCHAR(64) DEFAULT NULL, entity_label LONGTEXT DEFAULT NULL, actor_email VARCHAR(180) DEFAULT NULL, actor_id INT DEFAULT NULL, INDEX IDX_1F16C5C710DAF24A (actor_id), INDEX admin_audit_log_created_at_idx (created_at), INDEX admin_audit_log_action_idx (action), INDEX admin_audit_log_entity_idx (entity_short_name), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE admin_audit_log ADD CONSTRAINT FK_1F16C5C710DAF24A FOREIGN KEY (actor_id) REFERENCES `user` (id) ON DELETE SET NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE admin_audit_log DROP FOREIGN KEY FK_1F16C5C710DAF24A');
        $this->addSql('DROP TABLE admin_audit_log');
    }
}
