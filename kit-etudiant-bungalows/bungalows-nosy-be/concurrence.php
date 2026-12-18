<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Disponibilite;
use Bungalows\ReservationSecurisee;

$fichier = tempnam(sys_get_temp_dir(), 'bungalows-concurrence-');
if ($fichier === false) {
    throw new RuntimeException('Impossible de créer la base temporaire.');
}

$ouvrir = static function () use ($fichier): PDO {
    $db = new PDO('sqlite:' . $fichier);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA foreign_keys = ON');
    $db->exec('PRAGMA busy_timeout = 0');
    return $db;
};

$demande = [
    'id_bungalow' => 1,
    'nom_client' => 'Client de démonstration',
    'email' => 'demo@example.mg',
    'arrivee' => '2027-02-01',
    'depart' => '2027-02-04',
    'adultes' => 2,
    'enfants' => 0,
];
$devis = ['net' => 300000, 'taxe' => 12000, 'acompte' => 90000];

$insererSansVerrou = static function (PDO $db, string $nom) use ($demande, $devis): void {
    $stmt = $db->prepare(
        "INSERT INTO reservation (
            id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
            statut, net, taxe, verse, cree_le
        ) VALUES (1, :nom, :email, :arrivee, :depart, 2, 0, 'CONFIRMEE', :net, :taxe, :verse, '2026-12-18')"
    );
    $stmt->execute([
        ':nom' => $nom,
        ':email' => $demande['email'],
        ':arrivee' => $demande['arrivee'],
        ':depart' => $demande['depart'],
        ':net' => $devis['net'],
        ':taxe' => $devis['taxe'],
        ':verse' => $devis['acompte'],
    ]);
};

try {
    $initial = $ouvrir();
    $initial->exec(file_get_contents(__DIR__ . '/schema.sql'));
    $initial->exec("INSERT INTO bungalow (id, nom, capacite, prix_base) VALUES (1, 'Test', 2, 100000)");
    unset($initial);

    $a = $ouvrir();
    $b = $ouvrir();

    echo "Sans verrou :\n";
    echo '  Vérification A : ' . (Disponibilite::estIndisponible(1, $demande['arrivee'], $demande['depart'], null, $a) ?? 'libre') . "\n";
    echo '  Vérification B : ' . (Disponibilite::estIndisponible(1, $demande['arrivee'], $demande['depart'], null, $b) ?? 'libre') . "\n";
    $insererSansVerrou($a, 'Client A');
    $insererSansVerrou($b, 'Client B');
    echo '  Chevauchements enregistrés : ' . $a->query("SELECT COUNT(*) FROM reservation WHERE statut = 'CONFIRMEE'")->fetchColumn() . "\n\n";

    $a->exec('DELETE FROM reservation');
    echo "Avec BEGIN IMMEDIATE :\n";
    $a->exec('BEGIN IMMEDIATE');
    Disponibilite::estIndisponible(1, $demande['arrivee'], $demande['depart'], null, $a);
    $insererSansVerrou($a, 'Client A');

    try {
        $b->exec('BEGIN IMMEDIATE');
        echo "  ERREUR : B a obtenu le verrou pendant que A le détenait.\n";
        $b->exec('ROLLBACK');
    } catch (\PDOException) {
        echo "  B ne peut pas obtenir le verrou pendant la transaction de A.\n";
    }

    $a->exec('COMMIT');
    try {
        ReservationSecurisee::enregistrer($b, $demande, $devis, '2026-12-18');
        echo "  ERREUR : la réservation B aurait dû être refusée.\n";
    } catch (RuntimeException $e) {
        echo '  Après le commit de A, la méthode refuse B : ' . $e->getMessage() . "\n";
    }
} finally {
    @unlink($fichier);
}
