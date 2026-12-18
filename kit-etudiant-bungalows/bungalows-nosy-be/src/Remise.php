<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/**
 * R8 à R10 : calcul des remises (longue durée, fidélité) sans cumul.
 */
final class Remise
{
    /**
     * R8 : remise de longue durée selon le nombre de nuits.
     * 10 % à partir de 7 nuits, 15 % à partir de 14 nuits.
     */
    public static function longueDuree(int $nuits): int
    {
        if ($nuits >= 14) return 15;
        if ($nuits >= 7)  return 10;
        return 0;
    }

    /**
     * R9 : remise de fidélité.
     * 5 % si >= 2 séjours terminés, 8 % si >= 5.
     * Ne s'applique pas si au moins une nuit est de haute saison (coefficient 150).
     */
    public static function fidelite(int $sejoursTermines, bool $auMoinsUneNuitHauteSaison): int
    {
        if ($auMoinsUneNuitHauteSaison) return 0;
        if ($sejoursTermines >= 5) return 8;
        if ($sejoursTermines >= 2) return 5;
        return 0;
    }

    /**
     * R10 : les remises ne se cumulent pas, on applique la plus forte.
     * En cas d'égalité, la remise de longue durée est retenue.
     * Retourne ['type' => 'longue duree'|'fidelite'|'aucune', 'pourcentage' => int].
     */
    public static function choisir(int $pctLongueDuree, int $pctFidelite): array
    {
        if ($pctLongueDuree >= $pctFidelite && $pctLongueDuree > 0) {
            return ['type' => 'longue duree', 'pourcentage' => $pctLongueDuree];
        }
        if ($pctFidelite > $pctLongueDuree) {
            return ['type' => 'fidelite', 'pourcentage' => $pctFidelite];
        }
        return ['type' => 'aucune', 'pourcentage' => 0];
    }

    /**
     * Montant de la remise en ariary : sous_total × pct / 100, arrondi 0,5 vers le haut.
     */
    public static function montant(int $sousTotal, int $pourcentage): int
    {
        if ($pourcentage <= 0) return 0;
        return intdiv($sousTotal * $pourcentage + 50, 100);
    }

        /**
     * R9 : nombre de séjours terminés du client.
     * Le courriel identifie le client (majuscules et espaces autour ignorés).
     * Un séjour terminé est une réservation CONFIRMEE dont le départ est <= date du jour.
     */
    public static function sejoursTermines(string $email, string $dateDuJour, ?PDO $connexion = null): int
    {
        $db = $connexion ?? Base::ouvrir();
        $stmt = $db->prepare(
            "SELECT COUNT(*) FROM reservation
             WHERE LOWER(TRIM(email)) = LOWER(TRIM(:email))
               AND statut = 'CONFIRMEE'
               AND depart <= :jour"
        );
        $stmt->execute([':email' => $email, ':jour' => $dateDuJour]);
        return (int) $stmt->fetchColumn();
    }
}