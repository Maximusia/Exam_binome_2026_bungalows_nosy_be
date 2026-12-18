<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Capacite;
use Bungalows\Sejour;
use Bungalows\Disponibilite;
use Bungalows\CalculDevis;
use Bungalows\ReservationSecurisee;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

/** Validation commune : R1, R3, R4, puis R7-R12 et éventuellement R2. */
function evaluerDemande(array $s, string $jour, PDO $db, bool $verifierDisponibilite): array
{
    $erreurs = Dates::validerSejour($s['arrivee'], $s['depart'], $jour);
    if ($erreurs !== []) {
        return ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false];
    }

    $stmt = $db->prepare('SELECT capacite FROM bungalow WHERE id = :id');
    $stmt->execute([':id' => $s['id_bungalow']]);
    $capacite = $stmt->fetchColumn();
    if ($capacite === false) {
        return ['erreurs' => ["Le bungalow sélectionné n'existe pas."], 'lignes' => [], 'detail' => [], 'reservable' => false];
    }

    $erreurs = array_merge(
        Capacite::valider($s['adultes'], $s['enfants'], (int) $capacite),
        Sejour::valider($s['arrivee'], $s['depart'], $s['adultes'])
    );
    if ($erreurs !== []) {
        return ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false];
    }

    $resultat = CalculDevis::calculer($db, $s, $jour);
    if (!$verifierDisponibilite) {
        return $resultat;
    }

    $indisponibilite = Disponibilite::estIndisponible(
        $s['id_bungalow'], $s['arrivee'], $s['depart'], null, $db
    );
    if ($indisponibilite !== null) {
        $resultat['erreurs'][] = $indisponibilite;
        $resultat['reservable'] = false;
    }
    return $resultat;
}

Flight::route('POST /devis', function () {
    $s = demande();
    $jour = jourDuFormulaire();
    $resultat = evaluerDemande($s, $jour, Base::ouvrir(), true);
    page(['saisie' => $s, 'jour' => $jour, 'resultat' => $resultat]);
});

Flight::route('POST /reserver', function () {
    $s = demande();
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();

    // On refait validation et calcul côté serveur. La disponibilité est
    // vérifiée seulement après BEGIN IMMEDIATE dans ReservationSecurisee.
    $resultat = evaluerDemande($s, $jour, $db, false);
    if ($resultat['erreurs'] !== [] || empty($resultat['reservable'])) {
        page(['saisie' => $s, 'jour' => $jour, 'resultat' => $resultat]);
        return;
    }

    try {
        $id = ReservationSecurisee::enregistrer($db, $s, $resultat['montants'], $jour);
        page(['jour' => $jour, 'message' => ['type' => 'ok', 'texte' => "Réservation n°{$id} confirmée. L'acompte a été enregistré comme versé."]]);
    } catch (Throwable $e) {
        $resultat['erreurs'][] = $e->getMessage();
        $resultat['reservable'] = false;
        page(['saisie' => $s, 'jour' => $jour, 'resultat' => $resultat]);
    }
});

//   POST /annuler/@id    annule une réservation (R13-R14)

Flight::start();