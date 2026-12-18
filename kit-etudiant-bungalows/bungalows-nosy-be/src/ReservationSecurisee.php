<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use RuntimeException;
use Throwable;

/** Enregistre une réservation sans risque de double attribution (R15). */
final class ReservationSecurisee
{
    /**
     * Vérifie la disponibilité puis insère la réservation dans une transaction
     * SQLite verrouillée dès le début. Les montants doivent provenir du devis
     * recalculé côté serveur immédiatement avant cet appel.
     *
     * @param array<string, int|string> $demande
     * @param array{net: int, taxe: int, acompte: int} $devis
     * @throws RuntimeException si la période n'est plus disponible
     * @throws Throwable si la transaction ou l'insertion échoue
     */
    public static function enregistrer(PDO $db, array $demande, array $devis, string $jour): int
    {
        foreach (['id_bungalow', 'nom_client', 'email', 'arrivee', 'depart', 'adultes', 'enfants'] as $champ) {
            if (!array_key_exists($champ, $demande)) {
                throw new \InvalidArgumentException("Champ manquant : {$champ}.");
            }
        }
        foreach (['net', 'taxe', 'acompte'] as $champ) {
            if (!isset($devis[$champ]) || !is_int($devis[$champ]) || $devis[$champ] < 0) {
                throw new \InvalidArgumentException("Montant de devis invalide : {$champ}.");
            }
        }

        $transactionOuverte = false;

        try {
            // SQLite réserve le droit d'écriture dès le début : un second
            // client attendra, puis verra la réservation du premier.
            $db->exec('BEGIN IMMEDIATE');
            $transactionOuverte = true;

            $idBungalow = (int) $demande['id_bungalow'];
            $arrivee = (string) $demande['arrivee'];
            $depart = (string) $demande['depart'];
            $indisponibilite = Disponibilite::estIndisponible(
                $idBungalow,
                $arrivee,
                $depart,
                null,
                $db
            );

            if ($indisponibilite !== null) {
                throw new RuntimeException($indisponibilite);
            }

            $stmt = $db->prepare(
                "INSERT INTO reservation (
                    id_bungalow, nom_client, email, arrivee, depart,
                    adultes, enfants, statut, net, taxe, verse, cree_le
                ) VALUES (
                    :id_bungalow, :nom_client, :email, :arrivee, :depart,
                    :adultes, :enfants, 'CONFIRMEE', :net, :taxe, :verse, :cree_le
                )"
            );
            $stmt->execute([
                ':id_bungalow' => $idBungalow,
                ':nom_client' => trim((string) $demande['nom_client']),
                ':email' => trim((string) $demande['email']),
                ':arrivee' => $arrivee,
                ':depart' => $depart,
                ':adultes' => (int) $demande['adultes'],
                ':enfants' => (int) $demande['enfants'],
                ':net' => $devis['net'],
                ':taxe' => $devis['taxe'],
                ':verse' => $devis['acompte'],
                ':cree_le' => $jour,
            ]);

            $id = (int) $db->lastInsertId();
            $db->exec('COMMIT');
            $transactionOuverte = false;
            return $id;
        } catch (Throwable $e) {
            if ($transactionOuverte) {
                try {
                    $db->exec('ROLLBACK');
                } catch (Throwable) {
                    // Préserve l'exception d'origine même si le rollback échoue.
                }
            }
            throw $e;
        }
    }
}