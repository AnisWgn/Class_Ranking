<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use App\Data\LexiconInitialData;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Remplace le contenu du lexique par la version française (titres + définitions).
 */
final class Version20260403201500 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Lexique : reseed en français (titres et définitions).';
    }

    public function up(Schema $schema): void
    {
        $this->connection->executeStatement('DELETE FROM lexicon_entry');

        foreach (LexiconInitialData::getRows() as $row) {
            $this->connection->executeStatement(
                'INSERT INTO lexicon_entry (title, definition, sort_order) VALUES (?, ?, ?)',
                [$row['title'], $row['definition'], $row['sort_order']]
            );
        }
    }

    public function down(Schema $schema): void
    {
        $this->throwIrreversibleMigrationException('Le contenu anglais du lexique n’est pas réinjecté automatiquement.');
    }
}
