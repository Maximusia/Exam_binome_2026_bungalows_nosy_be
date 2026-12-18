<?php

declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Capacite;
use Bungalows\Sejour;
use Bungalows\Annulation;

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

Flight::route('GET /', fn() => page());

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /devis          calcule et affiche le devis, ou les refus
Flight::route('POST /devis', function () {
    $s = demande();
    $jour = jourDuFormulaire();

    // Vérification des règles R1
    $erreurs = Dates::validerSejour(
        $s['arrivee'],
        $s['depart'],
        $jour
    );

    // Récupérer la capacité du bungalow sélectionné
    $db = Base::ouvrir();

    $requete = $db->prepare(
        'SELECT capacite FROM bungalow WHERE id = :id'
    );

    $requete->execute(['id' => $s['id_bungalow']]);

    $capacite = $requete->fetchColumn();

    // Vérification de l'éxistance du bungalow
    if ($capacite === false) {
        $erreurs[] = "Le bungalow sélectionné n'existe pas.";
    } else {
        // Vérification de la règle R3
        $erreurs = array_merge(
            $erreurs,
            Capacite::valider(
                $s['adultes'],
                $s['enfants'],
                (int) $capacite
            )
        );
    }

    // vérification de la règle R4
    $erreurs = array_merge(
        $erreurs,
        Sejour::valider(
            $s['arrivee'],
            $s['depart'],
            $s['adultes']
        )
    );

    // Affichage du résultat de validation
    page([
        'saisie' => $s,
        'jour' => $jour,
        'resultat' => [
            'erreurs' => $erreurs,
            'lignes' => [],
            'detail' => [],
            'reservable' => false,
        ],
    ]);
});
//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation
Flight::route('POST /annuler/@id', function ($id) {
    $jour = jourDuFormulaire();

    // Vérifier la date d'annulation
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

    // Rechercher la réservation
    $requete = $db->prepare(
        'SELECT * FROM reservation WHERE id = :id'
    );
    $requete->execute(['id' => (int) $id]);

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

    // Vérifier le statut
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

    // Refuser si le séjour est déjà terminé ou en cours
    if (Dates::ecartJours($jour, $reservation['depart']) <= 0) {
        page([
            'jour' => $jour,
            'message' => [
                'type' => 'erreur',
                'texte' => 'Impossible d’annuler après le début du départ.',
            ],
        ]);
        return;
    }

    // Calculer la pénalité R13 et R14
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

    // Enregistrer l'annulation
    $miseAJour = $db->prepare(
        "UPDATE reservation
         SET statut = 'ANNULEE',
             penalite = :penalite,
             remboursement = :remboursement,
             annulee_le = :jour
         WHERE id = :id AND statut = 'CONFIRMEE'"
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

Flight::start();
