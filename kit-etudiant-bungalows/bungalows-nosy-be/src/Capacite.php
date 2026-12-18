<?php
declare(strict_types=1);

namespace Bungalows;

final class Capacite
{
    /**
     * Vérifie si le nombre de voyageurs respecte
     * la capacité du bungalow.
     */
    public static function valider(
        int $adultes,
        int $enfants,
        int $capacite
    ): array {
        $placesNecessaires = $adultes + (int) ceil($enfants / 2);

        if ($placesNecessaires > $capacite) {
            return [
                "Le nombres de personnes entrée dépasse la capacité du Bungalow choisi."
            ];
        }

        return [];
    }
}