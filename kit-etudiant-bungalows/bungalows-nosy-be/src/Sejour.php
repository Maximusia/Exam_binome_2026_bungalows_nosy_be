<?php
declare(strict_types=1);

namespace Bungalows;

final class Sejour
{
    /**
     * Vérifie les règles R4 du séjour.
     *
     * @return string[] Liste des erreurs détectées.
     */
    public static function valider(
        string $arrivee,
        string $depart,
        int $adultes
    ): array {
        $erreurs = [];

        // Vérifier qu'il y a au moins un adulte
        if ($adultes < 1) {
            $erreurs[] = "Il faut un adulte pour pouvoir faire la réservation.";
        }

        // Vérifier les dates avant de calculer la durée
        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);

        if ($dateArrivee !== null && $dateDepart !== null) {
            $nuits = (int) $dateArrivee->diff($dateDepart)->format('%r%a');

            if ($nuits > 30) {
                $erreurs[] = "La durée du séjour ne peut pas dépasser 30 nuits.";
            }
        }

        return $erreurs;
    }
}