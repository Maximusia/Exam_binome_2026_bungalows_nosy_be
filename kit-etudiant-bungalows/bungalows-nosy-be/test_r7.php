<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Tarification;

$tests = [
    ['2027-04-10', '2027-04-11', 1],
    ['2027-07-15', '2027-07-16', 3],
    ['2027-12-23', '2027-12-24', 3],
    ['2027-12-24', '2027-12-25', 5],
    ['2027-12-31', '2028-01-01', 5],
    ['2028-01-01', '2028-01-02', 5],
    ['2028-01-06', '2028-01-07', 1],
];

$reussis = 0;

foreach ($tests as [$arrivee, $depart, $attendu]) {
    $obtenu = Tarification::nuitsMinimales($arrivee, $depart);

    if ($obtenu === $attendu) {
        echo "OK : $arrivee → $depart => $obtenu nuit(s)\n";
        $reussis++;
    } else {
        echo "ERREUR : $arrivee → $depart => attendu $attendu, obtenu $obtenu\n";
    }
}

echo "\nRésultat : $reussis/" . count($tests) . " tests réussis.\n";
