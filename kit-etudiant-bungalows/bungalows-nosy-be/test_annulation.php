<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Annulation;

$tests = [
    // Hors haute saison
    ['2027-01-10', '2026-12-27', 0],
    ['2027-01-10', '2027-01-03', 30],
    ['2027-01-10', '2027-01-05', 70],
    ['2027-01-10', '2027-01-09', 100],
    ['2027-01-10', '2027-01-11', 100],

    // Haute saison : seule la nuit d'arrivée compte
    ['2027-08-10', '2027-07-13', 0],
    ['2027-08-10', '2027-07-27', 30],
    ['2027-08-10', '2027-07-28', 70],
    ['2027-08-10', '2027-08-06', 70],
    ['2027-08-10', '2027-08-07', 100],
];

$reussis = 0;

foreach ($tests as [$arrivee, $annulation, $attendu]) {
    $obtenu = Annulation::pourcentagePenalite($arrivee, $annulation);

    if ($obtenu === $attendu) {
        echo "OK : arrivée $arrivee, annulation $annulation → $obtenu %\n";
        $reussis++;
    } else {
        echo "ERREUR : arrivée $arrivee, annulation $annulation"
            . " → attendu $attendu %, obtenu $obtenu %\n";
    }
}

echo "\nRésultat : $reussis / " . count($tests) . " tests réussis.\n";

// Vérification des montants
echo "\nCalculs financiers :\n";

$penalite = Annulation::calculerPenalite(456000, 30);
$soldes = Annulation::calculerSoldes(137000, $penalite);

echo "Pénalité attendue : 136800 Ar — obtenue : $penalite Ar\n";
echo "Remboursement attendu : 200 Ar — obtenu : {$soldes['remboursement']} Ar\n";
echo "Reste dû attendu : 0 Ar — obtenu : {$soldes['reste_du']} Ar\n";