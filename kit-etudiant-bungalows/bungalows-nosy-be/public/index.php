<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Capacite;
use Bungalows\Sejour;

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

Flight::start();
