<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260404180000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Vues article : délai 12 h entre deux vues comptées par visiteur (clé user/sess).';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE article_viewer_last_counted (id INT AUTO_INCREMENT NOT NULL, viewer_key VARCHAR(128) NOT NULL, last_counted_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', article_id INT NOT NULL, UNIQUE INDEX article_viewer_last_counted_article_key (article_id, viewer_key), INDEX IDX_article_viewer_article (article_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE article_viewer_last_counted ADD CONSTRAINT FK_AVLC_ARTICLE FOREIGN KEY (article_id) REFERENCES article (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE article_viewer_last_counted DROP FOREIGN KEY FK_AVLC_ARTICLE');
        $this->addSql('DROP TABLE article_viewer_last_counted');
    }
}
