<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260404124340 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Media : URL distante optionnelle, fichier local nullable.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE media ADD remote_url VARCHAR(2048) DEFAULT NULL, CHANGE file_name file_name VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE media DROP remote_url, CHANGE file_name file_name VARCHAR(255) NOT NULL');
    }
}
