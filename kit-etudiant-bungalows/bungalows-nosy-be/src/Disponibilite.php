<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/**
 * R2 : disponibilité d'un bungalow sur une période.
 * Deux séjours se chevauchent s'ils ont au moins une nuit en commun.
 * Un départ le jour J et une arrivée le jour J ne se chevauchent pas.
 * Seules les réservations CONFIRMEE comptent ; les fermetures bloquent aussi.
 */
final class Disponibilite
{
    /**
     * Retourne un message d'erreur si le bungalow est indisponible, null sinon.
     * $ignorerId permet d'ignorer une réservation précise (utile pour une modification future).
     */
    public static function estIndisponible(
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $ignorerId = null,
        ?PDO $connexion = null
    ): ?string {
        $db = $connexion ?? Base::ouvrir();

        // 1) Réservations CONFIRMEE en conflit
        $sql = "SELECT COUNT(*) FROM reservation
                WHERE id_bungalow = :id
                  AND statut = 'CONFIRMEE'
                  AND arrivee < :depart
                  AND depart > :arrivee";
        $params = [
            ':id' => $idBungalow,
            ':arrivee' => $arrivee,
            ':depart' => $depart,
        ];
        if ($ignorerId !== null) {
            $sql .= " AND id != :ignorer";
            $params[':ignorer'] = $ignorerId;
        }
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        if ((int) $stmt->fetchColumn() > 0) {
            return "Bungalow indisponible : une réservation occupe déjà cette période.";
        }

        // 2) Fermetures (debut inclus, fin exclu)
        $sqlF = "SELECT COUNT(*) FROM fermeture
                 WHERE id_bungalow = :id
                   AND debut < :depart
                   AND fin > :arrivee";
        $stmtF = $db->prepare($sqlF);
        $stmtF->execute([
            ':id' => $idBungalow,
            ':arrivee' => $arrivee,
            ':depart' => $depart,
        ]);
        if ((int) $stmtF->fetchColumn() > 0) {
            return "Bungalow fermé sur cette période (travaux).";
        }

        return null;
    }
}