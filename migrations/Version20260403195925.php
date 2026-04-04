<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use App\Data\LexiconInitialData;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260403195925 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create lexicon_entry table and seed initial terms.';
    }

    public function up(Schema $schema): void
    {
        $this->connection->executeStatement(
            'CREATE TABLE lexicon_entry (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, definition LONGTEXT NOT NULL, sort_order INT UNSIGNED NOT NULL, INDEX lexicon_entry_sort_idx (sort_order), INDEX lexicon_entry_title_idx (title), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB'
        );

        foreach (LexiconInitialData::getRows() as $row) {
            $this->connection->executeStatement(
                'INSERT INTO lexicon_entry (title, definition, sort_order) VALUES (?, ?, ?)',
                [$row['title'], $row['definition'], $row['sort_order']]
            );
        }
    }

    public function down(Schema $schema): void
    {
        $this->connection->executeStatement('DROP TABLE lexicon_entry');
    }
}
