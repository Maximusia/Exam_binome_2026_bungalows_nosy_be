<?php
require __DIR__ . '/vendor/autoload.php';

use Bungalows\Tarification;

$tests = [
    '2027-01-05' => 150,
    '2027-01-06' => 100,
    '2027-04-30' => 100,
    '2027-05-01' => 120,
    '2027-07-14' => 120,
    '2027-07-15' => 150,
    '2027-09-15' => 150,
    '2027-09-16' => 120,
    '2027-11-30' => 120,
    '2027-12-01' => 100,
    '2027-12-14' => 100,
    '2027-12-15' => 150,
    '2027-12-31' => 150,
];

$echecs = 0;

foreach ($tests as $date => $attendu) {
    $obtenu = Tarification::coefficientSaison($date);

    if ($obtenu === $attendu) {
        echo "OK : $date => $obtenu %\n";
    } else {
        echo "ERREUR : $date => attendu $attendu %, obtenu $obtenu %\n";
        $echecs++;
    }
}

echo "\nRésultat : " . (count($tests) - $echecs)
    . "/" . count($tests) . " tests réussis.\n";

exit($echecs > 0 ? 1 : 0);
