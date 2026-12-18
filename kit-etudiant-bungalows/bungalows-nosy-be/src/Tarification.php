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

        /**
     * Calcule le prix d'une nuit selon la saison et le jour de la semaine.
     *
     * Vendredi et samedi : majoration de 20 %.
     * Les coefficients saison et week-end se multiplient.
     */
    public static function prixNuit(int $prixBase, string $nuit): int
    {
        if ($prixBase < 0) {
            throw new \InvalidArgumentException(
                'Le prix de base ne peut pas être négatif.'
            );
        }

        $date = Dates::lire($nuit);

        if ($date === null) {
            throw new \InvalidArgumentException("Date invalide : $nuit");
        }

        $coefficientSaison = self::coefficientSaison($nuit);

        // 5 = vendredi, 6 = samedi
        $jourSemaine = (int) $date->format('N');

        $coefficientWeekEnd = in_array($jourSemaine, [5, 6], true)
            ? 120
            : 100;

        $prix = ($prixBase * $coefficientSaison * $coefficientWeekEnd) / 10000;

        return (int) round($prix, 0, PHP_ROUND_HALF_UP);
    }


    /**
     * Retourne le nombre minimal de nuits exigé pour un séjour.
     *
     * 5 nuits : au moins une nuit entre le 24 décembre et le 1er janvier inclus.
     * 3 nuits : sinon, au moins une nuit de haute saison.
     * 1 nuit : dans les autres cas.
     */
    public static function nuitsMinimales(string $arrivee, string $depart): int
    {
        $nuits = Dates::nuits($arrivee, $depart);

        foreach ($nuits as $nuit) {
            $date = Dates::lire($nuit);

            if ($date === null) {
                throw new \InvalidArgumentException("Date invalide : $nuit");
            }

            $mois = (int) $date->format('m');
            $jour = (int) $date->format('d');

            // Période spéciale : du 24 décembre au 1er janvier inclus
            if (
                ($mois === 12 && $jour >= 24) ||
                ($mois === 1 && $jour <= 1)
            ) {
                return 5;
            }
        }

        foreach ($nuits as $nuit) {
            if (self::coefficientSaison($nuit) === 150) {
                return 3;
            }
        }

        return 1;
    }

}
