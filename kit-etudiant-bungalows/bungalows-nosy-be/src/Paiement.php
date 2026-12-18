<?php
declare(strict_types=1);

namespace Bungalows;

/**
 * R11, R12 : taxe de séjour et acompte.
 */
final class Paiement
{
    /**
     * R11 : taxe de séjour = 2 000 Ar par adulte et par nuit,
     * sur les 7 premières nuits seulement. Enfants exonérés. Jamais remisée.
     */
    public static function taxe(int $adultes, int $nuits): int
    {
        $nuitsTaxees = min($nuits, 7);
        return 2000 * $adultes * $nuitsTaxees;
    }

    /**
     * R12 : acompte = 30 % du net, arrondi au millier supérieur, sans dépasser le net.
     * Si l'arrivée est dans moins de 7 jours (à la date du jour), le net entier est exigé.
     */
    public static function acompte(int $net, string $arrivee, string $dateDuJour): int
    {
        $joursAvant = Dates::ecartJours($dateDuJour, $arrivee);
        if ($joursAvant < 7) {
            return $net; // net entier exigé
        }
        // 30 % arrondi au millier supérieur
        $brut = intdiv($net * 30 + 99, 100);       // arrondi supérieur à l'ariary
        $milliers = intdiv($brut + 999, 1000);     // arrondi supérieur au millier
        $acompte = $milliers * 1000;
        return min($acompte, $net);                // ne dépasse jamais le net
    }
}