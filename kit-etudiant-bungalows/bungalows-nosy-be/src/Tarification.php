<?php
declare(strict_types=1);

namespace Bungalows;

final class Tarification
{
    /**
     * Retourne le coefficient tarifaire applicable à une nuit.
     *
     * 150 : haute saison
     * 120 : moyenne saison
     * 100 : basse saison
     */
    public static function coefficientSaison(string $nuit): int
    {
        $date = Dates::lire($nuit);

        if ($date === null) {
            throw new \InvalidArgumentException("Date invalide : $nuit");
        }

        $mois = (int) $date->format('m');
        $jour = (int) $date->format('d');

        // Haute saison : du 15 juillet au 15 septembre
        if (
            ($mois === 7 && $jour >= 15) ||
            $mois === 8 ||
            ($mois === 9 && $jour <= 15)
        ) {
            return 150;
        }

        // Haute saison : du 15 décembre au 5 janvier
        if (
            ($mois === 12 && $jour >= 15) ||
            ($mois === 1 && $jour <= 5)
        ) {
            return 150;
        }

        // Moyenne saison : du 1er mai au 14 juillet
        if (
            ($mois >= 5 && $mois <= 6) ||
            ($mois === 7 && $jour <= 14)
        ) {
            return 120;
        }

        // Moyenne saison : du 16 septembre au 30 novembre
        if (
            ($mois === 9 && $jour >= 16) ||
            $mois === 10 ||
            $mois === 11
        ) {
            return 120;
        }

        return 100;
    }
}
