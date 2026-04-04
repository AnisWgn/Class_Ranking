<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Classement & votes sur User : colonnes profil/score, votes liés à user, suppression de classmate.
 */
final class Version20260403204500 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Profil + score sur user, migration des données classmate/classmate_vote, table user_vote.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE `user` ADD first_name VARCHAR(255) NOT NULL DEFAULT \'\', ADD last_name VARCHAR(255) NOT NULL DEFAULT \'\', ADD birth_date DATE DEFAULT NULL, ADD gender VARCHAR(255) NOT NULL DEFAULT \'\', ADD bio LONGTEXT NOT NULL, ADD score INT NOT NULL DEFAULT 0, ADD previous_rank INT DEFAULT NULL');
        $this->addSql('CREATE INDEX user_score_idx ON `user` (score)');

        $this->addSql('UPDATE `user` u INNER JOIN classmate c ON LOWER(TRIM(u.email)) = LOWER(TRIM(c.email)) SET u.first_name = c.first_name, u.last_name = c.last_name, u.birth_date = c.birth_date, u.gender = c.gender, u.bio = c.bio, u.score = c.score, u.previous_rank = c.previous_rank');

        $this->addSql('CREATE TABLE user_vote (id INT AUTO_INCREMENT NOT NULL, positive TINYINT DEFAULT 1 NOT NULL, voter_display_name VARCHAR(80) DEFAULT NULL, created_at DATETIME NOT NULL, user_id INT NOT NULL, INDEX IDX_8E396E59A76ED395 (user_id), INDEX user_vote_created_idx (created_at), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE user_vote ADD CONSTRAINT FK_8E396E59A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id) ON DELETE CASCADE');

        $this->addSql('INSERT INTO user_vote (positive, voter_display_name, created_at, user_id) SELECT v.positive, v.voter_display_name, v.created_at, u.id FROM classmate_vote v INNER JOIN classmate c ON v.classmate_id = c.id INNER JOIN `user` u ON LOWER(TRIM(u.email)) = LOWER(TRIM(c.email))');

        $this->addSql('ALTER TABLE classmate_vote DROP FOREIGN KEY FK_4C6334FB1B60D683');
        $this->addSql('DROP TABLE classmate_vote');
        $this->addSql('DROP TABLE classmate');
    }

    public function down(Schema $schema): void
    {
        $this->throwIrreversibleMigrationException('La réintroduction de classmate et classmate_vote n’est pas automatisée.');
    }
}
