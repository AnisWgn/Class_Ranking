<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260403184816 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Compteur de vues par article et par jour (Actualité / trending).';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE article_daily_view (id INT AUTO_INCREMENT NOT NULL, stat_date DATE NOT NULL, view_count INT UNSIGNED NOT NULL, article_id INT NOT NULL, INDEX IDX_8622659A7294869C (article_id), UNIQUE INDEX article_daily_view_article_date (article_id, stat_date), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE article_daily_view ADD CONSTRAINT FK_8622659A7294869C FOREIGN KEY (article_id) REFERENCES article (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE article_daily_view DROP FOREIGN KEY FK_8622659A7294869C');
        $this->addSql('DROP TABLE article_daily_view');
    }
}
