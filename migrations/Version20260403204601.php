<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Aligne le nom d’index FK sur user_vote avec celui attendu par le mapping Doctrine.
 */
final class Version20260403204601 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Rename user_vote.user_id index to match Doctrine metadata.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE user_vote RENAME INDEX IDX_8E396E59A76ED395 TO IDX_2091C9ADA76ED395');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE user_vote RENAME INDEX IDX_2091C9ADA76ED395 TO IDX_8E396E59A76ED395');
    }
}
