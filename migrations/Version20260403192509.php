<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260403192509 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'User : dernière connexion, IP, copie mot de passe (super admin).';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE `user` ADD password_plain_snapshot LONGTEXT DEFAULT NULL, ADD last_login_at DATETIME DEFAULT NULL, ADD last_login_ip VARCHAR(45) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE `user` DROP password_plain_snapshot, DROP last_login_at, DROP last_login_ip');
    }
}
