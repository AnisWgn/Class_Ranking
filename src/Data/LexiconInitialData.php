<?php

declare(strict_types=1);

namespace App\Data;

/**
 * Jeu initial du lexique. Ordre = sort_order.
 *
 * @return list<array{title: string, definition: string, sort_order: int}>
 */
final class LexiconInitialData
{
    public static function getRows(): array
    {
        return [
            [
                'title' => 'Chad',
                'definition' => 'Homme au sommet de l’attractivité physique, de l’assurance et de la dominance sociale. Plus haut niveau de la hiérarchie esthétique masculine (sauf le « Vrai Adam »). Environ 1 % de la population.',
                'sort_order' => 1,
            ],
            [
                'title' => 'Sous-3',
                'definition' => 'Note inférieure à 3/10 : très peu attirant, traits faciaux ou structure fortement défavorables — environ les 5 % les moins bien classés au niveau mondial. Certains extrémistes qualifient ce palier de « sous-humain ».',
                'sort_order' => 2,
            ],
            [
                'title' => 'Sous-5',
                'definition' => 'Clairement sous la moyenne : défauts visibles, forte masse grasse, faible séduction — environ 20 % de la population mondiale.',
                'sort_order' => 3,
            ],
            [
                'title' => 'LTN',
                'definition' => 'Low-Tier Normie (« normie » bas de gamme) : légèrement sous la moyenne ou simplement moyen (5/10), se fond dans la foule — environ 25 % de la population.',
                'sort_order' => 4,
            ],
            [
                'title' => 'MTN',
                'definition' => 'Mid-Tier Normie (« normie » milieu de tableau) : moyenne réelle ou légèrement au-dessus (5,5/10), rien de très remarquable ni très négatif — environ 30 % de la population.',
                'sort_order' => 5,
            ],
            [
                'title' => 'HTN',
                'definition' => 'High-Tier Normie (« normie » haut de gamme) : au-dessus de la moyenne (6 à 6,5/10), bonne harmonie ou carrure, attire le regard — environ 15 % de la population mondiale, peut-être moins.',
                'sort_order' => 6,
            ],
            [
                'title' => 'Chadlite',
                'definition' => 'Clairement attirant, traits ou physique marqués, nettement au-dessus de la moyenne (7/10) — environ le top 5 % de la population mondiale.',
                'sort_order' => 7,
            ],
            [
                'title' => 'Vrai Adam',
                'definition' => 'Cas génétique extrême : en théorie, statistiquement, un seul « Vrai Adam » pourrait exister (probabilité de l’ordre de 1 sur 10 milliards). 10/10 sur tous les aspects physiques.',
                'sort_order' => 8,
            ],
            [
                'title' => 'LTB',
                'definition' => 'Low Tier Becky — équivalent féminin du normie bas de gamme (LTN).',
                'sort_order' => 9,
            ],
            [
                'title' => 'MTB',
                'definition' => 'Mid Tier Becky — équivalent féminin du normie milieu (MTN).',
                'sort_order' => 10,
            ],
            [
                'title' => 'HTB',
                'definition' => 'High Tier Becky — équivalent féminin du normie haut de gamme (HTN).',
                'sort_order' => 11,
            ],
            [
                'title' => 'Stacylite',
                'definition' => 'Équivalent féminin du Chadlite.',
                'sort_order' => 12,
            ],
            [
                'title' => 'Stacy',
                'definition' => 'Équivalent féminin du Chad.',
                'sort_order' => 13,
            ],
            [
                'title' => 'Vraie Ève',
                'definition' => 'Équivalent féminin du Vrai Adam. Là encore, un seul cas théorique parmi toutes les femmes au niveau mondial.',
                'sort_order' => 14,
            ],
            [
                'title' => 'Looksmaxxing',
                'definition' => 'Pratique visant à optimiser son apparence physique : sport, soins, coiffure, peau, chirurgie ou médecine esthétique, etc.',
                'sort_order' => 15,
            ],
            [
                'title' => 'Échelle PSL',
                'definition' => 'À l’origine « Puahate Slut League » sur d’anciens forums ; aujourd’hui, désigne surtout un système de notation type PrettyScale / looksmax. Échelle de 1 à 10 pour estimer l’esthétique faciale (structure osseuse, symétrie, harmonie, etc.).',
                'sort_order' => 16,
            ],
            [
                'title' => 'Mog / mogging',
                'definition' => 'Écraser quelqu’un sur le plan du physique, de la présence ou du statut. Exemple : « Il a mog tout le monde à la soirée. »',
                'sort_order' => 17,
            ],
            [
                'title' => 'Carrure (frame)',
                'definition' => 'Largeur d’épaules et structure squelettique globale. Une carrure large est très valorisée dans l’esthétique masculine.',
                'sort_order' => 18,
            ],
            [
                'title' => 'Inclinaison canthale',
                'definition' => 'Angle entre le coin externe et le coin interne de l’œil. Une inclinaison positive (coin externe plus haut) est souvent jugée plus attractive.',
                'sort_order' => 19,
            ],
            [
                'title' => 'Yeux hunter',
                'definition' => 'Yeux enfoncés, paupières « capuchonnées », fente plutôt étroite et inclinaison canthale positive, donnant un regard intense et masculin.',
                'sort_order' => 20,
            ],
            [
                'title' => 'Ligne de mâchoire',
                'definition' => 'Contour net de la mâchoire inférieure. Une mâchoire forte et anguleuse est un marqueur classique de masculinité et d’attractivité.',
                'sort_order' => 21,
            ],
            [
                'title' => 'Zygos',
                'definition' => 'Os zygomatiques (pommettes). Pommettes hautes et saillantes qui sculptent le visage et créent des ombres.',
                'sort_order' => 22,
            ],
            [
                'title' => 'Maxillaire',
                'definition' => 'Os de la mâchoire supérieure. Une projection maxillaire vers l’avant renforce le relief du visage et compte beaucoup en esthétique faciale.',
                'sort_order' => 23,
            ],
            [
                'title' => 'Angle gonial',
                'definition' => 'Angle formé à l’arrière de la mâchoire. Un angle plus aigu (plus proche de 90°) donne une mâchoire plus marquée et « masculine ».',
                'sort_order' => 24,
            ],
            [
                'title' => 'Tiers du visage',
                'definition' => 'Le visage découpé en trois hauteurs égales : front jusqu’aux sourcils, sourcils au bout du nez, bout du nez au menton. L’idéal est souvent présenté comme trois tiers équilibrés.',
                'sort_order' => 25,
            ],
            [
                'title' => 'Effet de halo',
                'definition' => 'Biais psychologique : les personnes perçues comme attirantes sont aussi jugées plus souvent compétentes, gentilles ou fiables.',
                'sort_order' => 26,
            ],
            [
                'title' => 'Blackpill',
                'definition' => 'Croyance selon laquelle la génétique et l’apparence déterminent surtout la réussite amoureuse ou sexuelle, avec peu de marge de manœuvre.',
                'sort_order' => 27,
            ],
            [
                'title' => 'Failos',
                'definition' => 'Traits du visage ou du corps qui font fortement baisser l’attractivité globale.',
                'sort_order' => 28,
            ],
            [
                'title' => 'Harmonie',
                'definition' => 'Manière dont les traits s’assemblent entre eux. Des détails isolés peuvent être beaux, mais l’harmonie fixe l’impression générale.',
                'sort_order' => 29,
            ],
            [
                'title' => 'Dimorphisme sexuel',
                'definition' => 'Différences marquées entre visages « typiquement » masculins et féminins. Un dimorphisme plus prononcé est en général associé à une attractivité plus lue.',
                'sort_order' => 30,
            ],
            [
                'title' => 'Phénotype (pheno)',
                'definition' => 'Phénotype : ce que donne l’apparence ethnique ou régionale (traits associés à une origine géographique).',
                'sort_order' => 31,
            ],
            [
                'title' => 'Coloris',
                'definition' => 'Combinaison teint de peau, couleur des yeux et des cheveux. Contraste et cohérence du coloris influencent l’attractivité.',
                'sort_order' => 32,
            ],
            [
                'title' => 'Rizz',
                'definition' => 'Charisme, aisance sociale et capacité à séduire par la personnalité et l’interaction, pas seulement par le physique.',
                'sort_order' => 33,
            ],
            [
                'title' => 'Jestermaxxing',
                'definition' => 'Compenser un faible niveau d’attractivité par de l’humour excessif ou « clownesque » pour capter l’attention.',
                'sort_order' => 34,
            ],
            [
                'title' => 'Jestergooning',
                'definition' => 'Pousser le jestermaxxing jusqu’à l’humiliation ou au spectacle absurde pour l’attention ou la validation.',
                'sort_order' => 35,
            ],
            [
                'title' => 'Foid',
                'definition' => 'Terme dégradant issu de milieux incel / blackpill pour désigner les femmes (déformation de « female humanoid »). À manier comme signal de discours hostile.',
                'sort_order' => 36,
            ],
            [
                'title' => 'Mog de carrure',
                'definition' => 'Dominer visuellement quelqu’un grâce à une structure osseuse supérieure (épaules, taille, carrure globale).',
                'sort_order' => 37,
            ],
            [
                'title' => 'Monter en gamme (ascend)',
                'definition' => 'Monter nettement d’un palier en attractivité ou en statut social (looksmaxxing, style de vie, etc.).',
                'sort_order' => 38,
            ],
            [
                'title' => 'Peptides',
                'definition' => 'Chaînes d’acides aminés produites par l’organisme ; certaines sont aussi utilisées en compléments ou protocoles « biohacking », souvent liées à l’hormone de croissance.',
                'sort_order' => 39,
            ],
            [
                'title' => 'Bonesmashing',
                'definition' => 'Pratique controversée consistant à frapper les os du visage dans l’espoir d’en modifier la forme. Non validée médicalement et déconseillée. Parfois justifiée par une lecture abusive de la loi de Wolff (après fracture, l’os peut se remodeler plus épais).',
                'sort_order' => 40,
            ],
            [
                'title' => 'Changement de rang',
                'definition' => 'Évolution visible du classement d’attractivité de quelqu’un, à la hausse (ascension) ou à la baisse.',
                'sort_order' => 41,
            ],
            [
                'title' => 'Gymcel',
                'definition' => 'Personne qui s’entraîne sérieusement et a un physique musclé mais peine encore dans la vie amoureuse, souvent à cause du visage ou des compétences sociales.',
                'sort_order' => 42,
            ],
            [
                'title' => 'Makeupcel',
                'definition' => 'Personne qui dépend fortement du maquillage pour paraître attirante, avec un écart marqué entre apparence maquillée et naturelle.',
                'sort_order' => 43,
            ],
        ];
    }
}
