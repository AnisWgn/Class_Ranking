<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260403201536 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE classmate_vote (id INT AUTO_INCREMENT NOT NULL, positive TINYINT DEFAULT 1 NOT NULL, voter_display_name VARCHAR(80) DEFAULT NULL, created_at DATETIME NOT NULL, classmate_id INT NOT NULL, INDEX IDX_4C6334FB1B60D683 (classmate_id), INDEX classmate_vote_created_idx (created_at), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE classmate_vote ADD CONSTRAINT FK_4C6334FB1B60D683 FOREIGN KEY (classmate_id) REFERENCES classmate (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE classmate_vote DROP FOREIGN KEY FK_4C6334FB1B60D683');
        $this->addSql('DROP TABLE classmate_vote');
    }
}
