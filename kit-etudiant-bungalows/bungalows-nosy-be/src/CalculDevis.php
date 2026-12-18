<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Calcule le devis tarifaire, y compris les remises de fidélité R9. */
final class CalculDevis
{
    /**
     * @return array{erreurs: string[], lignes: array, detail: array, reservable: bool, montants?: array}
     */
    public static function calculer(PDO $db, array $demande, string $jour): array
    {
        $stmt = $db->prepare('SELECT prix_base FROM bungalow WHERE id = :id');
        $stmt->execute([':id' => (int) $demande['id_bungalow']]);
        $prixBase = $stmt->fetchColumn();
        if ($prixBase === false) {
            return self::refus('Le bungalow sélectionné n\'existe pas.');
        }

        $nuits = Dates::nuits($demande['arrivee'], $demande['depart']);
        $auMoinsUneNuitHauteSaison = false;
        $noelNouvelAn = false;
        $detail = [];
        $sousTotal = 0;

        foreach ($nuits as $nuit) {
            $moisJour = substr($nuit, 5);
            $saison = self::coefficientSaison($moisJour);
            $weekend = (int) (new \DateTimeImmutable($nuit))->format('N') >= 5 ? 120 : 100;
            $prix = intdiv((int) $prixBase * $saison * $weekend + 5000, 10000);
            $detail[] = [$nuit, $prix];
            $sousTotal += $prix;
            $auMoinsUneNuitHauteSaison = $auMoinsUneNuitHauteSaison || $saison === 150;
            $noelNouvelAn = $noelNouvelAn || $moisJour >= '12-24' || $moisJour <= '01-01';
        }

        $nuitsMinimum = $noelNouvelAn ? 5 : ($auMoinsUneNuitHauteSaison ? 3 : 1);
        if (count($nuits) < $nuitsMinimum) {
            return self::refus("Le séjour doit durer au moins {$nuitsMinimum} nuits.");
        }

        $pctLongueDuree = Remise::longueDuree(count($nuits));
        $sejoursTermines = Remise::sejoursTermines($demande['email'], $jour, $db);
        $pctFidelite = Remise::fidelite($sejoursTermines, $auMoinsUneNuitHauteSaison);
        $remiseChoisie = Remise::choisir($pctLongueDuree, $pctFidelite);
        $montantRemise = Remise::montant($sousTotal, $remiseChoisie['pourcentage']);
        $net = $sousTotal - $montantRemise;
        $taxe = Paiement::taxe((int) $demande['adultes'], count($nuits));
        $acompte = Paiement::acompte($net, $demande['arrivee'], $jour);
        $nomRemise = match ($remiseChoisie['type']) {
            'longue duree' => 'longue durée',
            'fidelite' => 'fidélité',
            default => 'aucune',
        };

        return [
            'erreurs' => [],
            'lignes' => [
                ['Nombre de nuits', count($nuits)],
                ['Sous-total', $sousTotal],
                ['Remise ' . $nomRemise . ' (' . $remiseChoisie['pourcentage'] . ' %)', -$montantRemise],
                ['Net', $net],
                ['Taxe de séjour (sur place)', $taxe],
                ['Total', $net + $taxe],
                ['Acompte à verser', $acompte],
            ],
            'detail' => $detail,
            'reservable' => true,
            'montants' => ['net' => $net, 'taxe' => $taxe, 'acompte' => $acompte],
        ];
    }

    private static function coefficientSaison(string $moisJour): int
    {
        if ($moisJour >= '07-15' && $moisJour <= '09-15') {
            return 150;
        }
        if ($moisJour >= '12-15' || $moisJour <= '01-05') {
            return 150;
        }
        if (($moisJour >= '05-01' && $moisJour <= '07-14') || ($moisJour >= '09-16' && $moisJour <= '11-30')) {
            return 120;
        }
        return 100;
    }

    private static function refus(string $message): array
    {
        return ['erreurs' => [$message], 'lignes' => [], 'detail' => [], 'reservable' => false];
    }
}
