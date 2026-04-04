<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260403210000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'user_vote.voter_key pour cooldown / remplacement de vote par session ou compte.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE user_vote ADD voter_key VARCHAR(128) DEFAULT \'legacy\' NOT NULL');
        $this->addSql('UPDATE user_vote SET voter_key = CONCAT(\'legacy:\', id)');
        $this->addSql('CREATE INDEX user_vote_voter_target_idx ON user_vote (voter_key, user_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP INDEX user_vote_voter_target_idx ON user_vote');
        $this->addSql('ALTER TABLE user_vote DROP voter_key');
    }
}
