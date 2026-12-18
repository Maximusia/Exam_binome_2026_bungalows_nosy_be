<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Tarification;

$prixBase = 100000;

$tests = [
    '2027-01-04' => 150000,
    '2027-01-08' => 120000,
    '2027-01-09' => 120000,
    '2027-07-15' => 150000,
    '2027-07-16' => 180000,
    '2027-04-26' => 100000, // Lundi, basse saison
    '2027-04-30' => 120000, // Vendredi, basse saison
    '2027-05-03' => 120000, // Lundi, moyenne saison
    '2027-05-07' => 144000, // Vendredi, moyenne saison
];

$reussis = 0;

foreach ($tests as $nuit => $attendu) {
    $obtenu = Tarification::prixNuit($prixBase, $nuit);

    if ($obtenu === $attendu) {
        echo "OK : $nuit => $obtenu Ar\n";
        $reussis++;
    } else {
        echo "ERREUR : $nuit => attendu $attendu Ar, obtenu $obtenu Ar\n";
    }
}

echo "\n=== TESTS D'ARRONDI ===\n";

$casArrondi = [
    [100001, '2027-07-15', 150002],
];

foreach ($casArrondi as [$base, $nuit, $attendu]) {
    $obtenu = Tarification::prixNuit($base, $nuit);

    echo ($obtenu === $attendu ? 'OK' : 'ERREUR')
        . " : $nuit => $obtenu Ar (attendu $attendu Ar)\n";
}

echo "\nRésultat : $reussis/" . count($tests) . " tests réussis.\n";
