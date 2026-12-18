<?php
declare(strict_types=1);

namespace Bungalows;

final class Annulation
{
    /**
     * Détermine le pourcentage de pénalité selon le délai
     * et la saison de la nuit d'arrivée.
     */
    public static function pourcentagePenalite(
        string $arrivee,
        string $dateAnnulation
    ): int {
        $dateArrivee = Dates::lire($arrivee);
        $dateAnnulationValide = Dates::lire($dateAnnulation);

        if ($dateArrivee === null || $dateAnnulationValide === null) {
            throw new \InvalidArgumentException('Date invalide.');
        }

        $joursAvant = Dates::ecartJours($dateAnnulation, $arrivee);

        $hauteSaison = Tarification::coefficientSaison($arrivee) === 150;

        $seuil14 = $hauteSaison ? 28 : 14;
        $seuil7 = $hauteSaison ? 14 : 7;
        $seuil2 = $hauteSaison ? 4 : 2;

        if ($joursAvant >= $seuil14) {
            return 0;
        }

        if ($joursAvant >= $seuil7) {
            return 30;
        }

        if ($joursAvant >= $seuil2) {
            return 70;
        }

        return 100;
    }

    /**
     * Calcule la pénalité arrondie à l'ariary le plus proche.
     */
    public static function calculerPenalite(int $net, int $pourcentage): int
    {
        if ($net < 0 || $pourcentage < 0 || $pourcentage > 100) {
            throw new \InvalidArgumentException('Montant ou pourcentage invalide.');
        }

        return intdiv($net * $pourcentage + 50, 100);
    }

    /**
     * Calcule le remboursement et le reste dû.
     *
     * @return array{remboursement: int, reste_du: int}
     */
    public static function calculerSoldes(int $verse, int $penalite): array
    {
        if ($verse < 0 || $penalite < 0) {
            throw new \InvalidArgumentException('Montant invalide.');
        }

        return [
            'remboursement' => max(0, $verse - $penalite),
            'reste_du' => max(0, $penalite - $verse),
        ];
    }
}