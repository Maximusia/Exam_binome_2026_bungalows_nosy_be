
<?php

declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public
// Depuis le dossier du projet.
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Capacite;
use Bungalows\Sejour;
use Bungalows\Disponibilite;
use Bungalows\CalculDevis;
use Bungalows\ReservationSecurisee;
use Bungalows\Annulation;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page.
 *
 * Variables transmises à la vue :
 * - saisie : champs du formulaire
 * - resultat : erreurs, lignes, détail et disponibilité
 * - message : message de succès ou d'erreur
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();

    Flight::render('accueil', $extra + [
        'bungalows' => $db->query(
            'SELECT * FROM bungalow ORDER BY id'
        )->fetchAll(),

        'reservations' => $db->query(
            'SELECT r.*, b.nom AS bungalow
             FROM reservation r
             JOIN bungalow b ON b.id = r.id_bungalow
             ORDER BY r.arrivee, r.id'
        )->fetchAll(),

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

/** Date du jour du formulaire (simulation). */
function jourDuFormulaire(): string
{
    $jour = (string) (
        Flight::request()->data->jour
        ?: Flight::request()->query->jour
    );

    return $jour !== '' ? $jour : date('Y-m-d');
}

/** Page d'accueil. */
Flight::route('GET /', fn() => page());

/**
 * Validation commune :
 * R1, R3, R4, R7 à R12.
 * La disponibilité est facultative selon le contexte.
 */
function evaluerDemande(
    array $s,
    string $jour,
    PDO $db,
    bool $verifierDisponibilite
): array {
    // Vérification des dates du séjour (R1).
    $erreurs = Dates::validerSejour(
        $s['arrivee'],
        $s['depart'],
        $jour
    );

    if ($erreurs !== []) {
        return [
            'erreurs' => $erreurs,
            'lignes' => [],
            'detail' => [],
            'reservable' => false,
        ];
    }

    // Récupération de la capacité du bungalow.
    $stmt = $db->prepare(
        'SELECT capacite FROM bungalow WHERE id = :id'
    );

    $stmt->execute([
        ':id' => $s['id_bungalow'],
    ]);

    $capacite = $stmt->fetchColumn();

    if ($capacite === false) {
        return [
            'erreurs' => ['Le bungalow sélectionné n\'existe pas.'],
            'lignes' => [],
            'detail' => [],
            'reservable' => false,
        ];
    }

    // Vérification de la capacité (R3)
    // et des conditions du séjour (R4).
    $erreurs = array_merge(
        Capacite::valider(
            $s['adultes'],
            $s['enfants'],
            (int) $capacite
        ),
        Sejour::valider(
            $s['arrivee'],
            $s['depart'],
            $s['adultes']
        )
    );

    if ($erreurs !== []) {
        return [
            'erreurs' => $erreurs,
            'lignes' => [],
            'detail' => [],
            'reservable' => false,
        ];
    }

    // Calcul du devis (R5 à R12).
    $resultat = CalculDevis::calculer($db, $s, $jour);

    if (!$verifierDisponibilite) {
        return $resultat;
    }

    // Vérification de la disponibilité (R2).
    $indisponibilite = Disponibilite::estIndisponible(
        $s['id_bungalow'],
        $s['arrivee'],
        $s['depart'],
        null,
        $db
    );

    if ($indisponibilite !== null) {
        $resultat['erreurs'][] = $indisponibilite;
        $resultat['reservable'] = false;
    }

    return $resultat;
}

/** Calcul et affichage du devis. */
Flight::route('POST /devis', function () {
    $s = demande();
    $jour = jourDuFormulaire();

    $resultat = evaluerDemande(
        $s,
        $jour,
        Base::ouvrir(),
        true
    );

    page([
        'saisie' => $s,
        'jour' => $jour,
        'resultat' => $resultat,
    ]);
});

/** Annulation d'une réservation (R13 et R14). */
Flight::route('POST /annuler/@id', function ($id) {
    $jour = jourDuFormulaire();

    // Vérification de la date d'annulation.
    if (Dates::lire($jour) === null) {
        page([
            'jour' => $jour,
            'message' => [
                'type' => 'erreur',
                'texte' => 'La date d’annulation est invalide.',
            ],
        ]);

        return;
    }

    $db = Base::ouvrir();

    // Recherche de la réservation.
    $requete = $db->prepare(
        'SELECT * FROM reservation WHERE id = :id'
    );

    $requete->execute([
        'id' => (int) $id,
    ]);

    $reservation = $requete->fetch();

    if (!$reservation) {
        page([
            'jour' => $jour,
            'message' => [
                'type' => 'erreur',
                'texte' => 'Réservation introuvable.',
            ],
        ]);

        return;
    }

    // Vérification du statut.
    if ($reservation['statut'] !== 'CONFIRMEE') {
        page([
            'jour' => $jour,
            'message' => [
                'type' => 'erreur',
                'texte' => 'Cette réservation est déjà annulée.',
            ],
        ]);

        return;
    }

    // Refuser si le séjour est déjà terminé ou en cours.
    if (
        Dates::ecartJours(
            $jour,
            $reservation['depart']
        ) <= 0
    ) {
        page([
            'jour' => $jour,
            'message' => [
                'type' => 'erreur',
                'texte' => 'Impossible d’annuler après le début du départ.',
            ],
        ]);

        return;
    }

    // Calcul de la pénalité (R13 et R14).
    $pourcentage = Annulation::pourcentagePenalite(
        $reservation['arrivee'],
        $jour
    );

    $penalite = Annulation::calculerPenalite(
        (int) $reservation['net'],
        $pourcentage
    );

    $soldes = Annulation::calculerSoldes(
        (int) $reservation['verse'],
        $penalite
    );

    // Enregistrement de l'annulation.
    $miseAJour = $db->prepare(
        "UPDATE reservation
         SET statut = 'ANNULEE',
             penalite = :penalite,
             remboursement = :remboursement,
             annulee_le = :jour
         WHERE id = :id
           AND statut = 'CONFIRMEE'"
    );

    $miseAJour->execute([
        'penalite' => $penalite,
        'remboursement' => $soldes['remboursement'],
        'jour' => $jour,
        'id' => (int) $id,
    ]);

    if ($miseAJour->rowCount() !== 1) {
        page([
            'jour' => $jour,
            'message' => [
                'type' => 'erreur',
                'texte' => 'La réservation a déjà été modifiée.',
            ],
        ]);

        return;
    }

    $formatAr = fn($montant) =>
        number_format((int) $montant, 0, ',', ' ') . ' Ar';

    page([
        'jour' => $jour,
        'message' => [
            'type' => 'ok',
            'texte' => 'Réservation annulée. Pénalité : '
                . $formatAr($penalite)
                . ' — Remboursement : '
                . $formatAr($soldes['remboursement'])
                . ' — Reste dû : '
                . $formatAr($soldes['reste_du']),
        ],
    ]);
});

/** Enregistrement sécurisé d'une réservation (R15). */
Flight::route('POST /reserver', function () {
    $s = demande();
    $jour = jourDuFormulaire();
    $db = Base::ouvrir();

    // Refaire la validation et le calcul côté serveur.
    // La disponibilité sera vérifiée après BEGIN IMMEDIATE
    // dans ReservationSecurisee.
    $resultat = evaluerDemande(
        $s,
        $jour,
        $db,
        false
    );

    if (
        $resultat['erreurs'] !== []
        || empty($resultat['reservable'])
    ) {
        page([
            'saisie' => $s,
            'jour' => $jour,
            'resultat' => $resultat,
        ]);

        return;
    }

    try {
        $id = ReservationSecurisee::enregistrer(
            $db,
            $s,
            $resultat['montants'],
            $jour
        );

        page([
            'jour' => $jour,
            'message' => [
                'type' => 'ok',
                'texte' => "Réservation n°{$id} confirmée. L'acompte a été enregistré comme versé.",
            ],
        ]);
    } catch (Throwable $e) {
        $resultat['erreurs'][] = $e->getMessage();
        $resultat['reservable'] = false;

        page([
            'saisie' => $s,
            'jour' => $jour,
            'resultat' => $resultat,
        ]);
    }
});

Flight::start();
