<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Table scoring_factor + données initiales (transfert depuis l’ancien contenu statique de la page Règle).
 */
final class Version20260403195148 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Facteurs de notation (page Règle) : table + jeu initial.';
    }

    public function up(Schema $schema): void
    {
        // Tout en executeStatement : addSql est différé, les INSERT ne doivent pas s’exécuter avant le CREATE.
        $this->connection->executeStatement(
            'CREATE TABLE scoring_factor (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, description LONGTEXT NOT NULL, weight_percent INT UNSIGNED NOT NULL, sort_order INT UNSIGNED NOT NULL, INDEX scoring_factor_sort_order_idx (sort_order), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4'
        );

        $factors = [
            [
                'Allure générale',
                'Évaluation globale du visage et de l’esthétique au premier regard : harmonie, symétrie, peau, cheveux, soin de l’apparence, mâchoire, regard et impact visuel immédiat. Mesure à quel point la personne paraît visuellement marquante sans passer au crible trait par trait. Reflète l’« aura » instantanée et l’avantage génétique perçu.',
                10,
                1,
            ],
            [
                'Échelle PSL',
                'La PSL (Physical Sexual Marketplace Level) est une note numérique d’attractivité faciale dans la culture looksmaxxing. Elle se situe souvent entre « moyen » et « élite ». Elle standardise l’évaluation et permet de comparer de façon cohérente les profils classés.',
                10,
                2,
            ],
            [
                'Charisme & attrait',
                'Mesure le charisme, le rendu en photo ou en vidéo, et l’attrait auprès du plus grand nombre — en particulier envers l’autre genre. Certain·es ont des traits très « techniques » mais un attrait plus limité. Ce critère juge à quel point la personne captive dans la vraie vie et en ligne.',
                10,
                3,
            ],
            [
                'Taille',
                'La taille influence la perception de présence et de dominance. Ce n’est pas le seul levier d’attractivité, mais une stature plus haute contribue souvent au statut perçu. Ce critère tient compte des standards actuels et de la façon dont la personne assume sa morphologie.',
                10,
                4,
            ],
            [
                'Charpente',
                'La charpente, c’est la structure osseuse : largeur d’épaules, taille marquée, clavicules, cou, proportions du buste. Une charpente masculine affirmée renforce la présence même avec peu de masse. On regarde l’ossature et les proportions, pas seulement le muscle.',
                10,
                5,
            ],
            [
                'Transformation',
                'Évalue le progrès dans le temps : perte de poids, prise de muscle, soins, style, ou travail sur le visage. Une montée nette par rapport au point de départ montre discipline et stratégie — ce que le système de classement valorise.',
                10,
                6,
            ],
            [
                'Réussite & accomplissements',
                'Succès concrets : compétitions, projets, statut social, carrière, reconnaissance publique. Dans ce cadre, le statut renforce l’attractivité perçue. Ce critère reflète la validation extérieure et la « dominance » dans le monde réel.',
                10,
                7,
            ],
            [
                'Impact',
                'Influence culturelle et dynamique en ligne : communauté, viralité, capacité à lancer des tendances, poids dans l’espace concerné. Une forte impact façonne les discussions et les critères des autres, ce qui compte dans le « verse ».',
                10,
                8,
            ],
            [
                'Physique',
                'Développement musculaire, définition, masse grasse, proportions et équilibre esthétique. On regarde taille et forme : épaules, taille, buste, bras, jambes. L’objectif est l’esthétique et la présence physique, pas seulement le poids sur la barre.',
                10,
                9,
            ],
            [
                'Personnalité',
                'Confiance, façon de communiquer, calme, perception de la dominance sociale. Le charisme et l’assurance peuvent fortement modifier l’attractivité perçue. Ce critère couvre le vécu relationnel et public de la personne.',
                10,
                10,
            ],
        ];

        foreach ($factors as [$title, $description, $weightPercent, $sortOrder]) {
            $this->connection->executeStatement(
                'INSERT INTO scoring_factor (title, description, weight_percent, sort_order) VALUES (?, ?, ?, ?)',
                [$title, $description, $weightPercent, $sortOrder]
            );
        }
    }

    public function down(Schema $schema): void
    {
        $this->connection->executeStatement('DROP TABLE scoring_factor');
    }
}
