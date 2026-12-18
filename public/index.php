<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';
use Bungalows\Base;
use Bungalows\Disponibilite;
use Bungalows\Devis;
use Bungalows\Reservation;

use Bungalows\Validation;
use Bungalows\Tarif;
use Bungalows\Saison;
use Bungalows\Annulation;
use RuntimeException;
use Throwable;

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
function capacite(int $id): int
{
    $db = Base::ouvrir();

    $stmt = $db->prepare(
        'SELECT capacite FROM bungalow WHERE id = :id'
    );

    $stmt->execute(['id' => $id]);

    $capacite = $stmt->fetchColumn();

    if ($capacite === false) {
        throw new RuntimeException("Bungalow introuvable.");
    }

    return (int) $capacite;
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
//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation

Flight::route('POST /devis', function () {

    $data = demande();
    $db = Base::ouvrir();


    try {
        $capacite = capacite($data['id_bungalow']);
    } catch (\RuntimeException $e) {
        page([
            'saisie' => $data,
            'resultat' => [
                'erreurs' => ['Bungalow inexistant.'],
                'lignes' => [],
                'detail' => [],
                'reservable' => false
            ]
        ]);
        return;
    }


    $erreurs = Validation::verifierDate(
        $data['depart'],
        $data['arrivee'],
        $data['adultes']
    );

  
    $erreurs = array_merge(
        $erreurs,
        Validation::verifierCapacite(
            $data['adultes'],
            $data['enfants'],
            $capacite
        )
    );

  
    $disponibilite = new Disponibilite($db);

    $erreurs = array_merge(
        $erreurs,
        $disponibilite->verifier(
            $data['id_bungalow'],
            $data['arrivee'],
            $data['depart']
        )
    );

  
    if (!empty($erreurs)) {
        page([
            'saisie' => $data,
            'resultat' => [
                'erreurs' => $erreurs,
                'lignes' => [],
                'detail' => [],
                'reservable' => false
            ]
        ]);
        return;
    }

  
    $devis = new Devis($db);

    $remiseFidelite = $devis->remiseFidelite(
        $data['email'],
        $data['arrivee'],
        $data['depart']
    );

   
    $total = Tarif::tarif(
        $data['arrivee'],
        $data['depart'],
        $data['id_bungalow']
    );

 
    $details = Saison::detailNuits(
        $data['arrivee'],
        $data['depart'],
        $data['id_bungalow']
    );

  
    page([
        'saisie' => $data,
        'resultat' => [
            'erreurs' => [],
            'lignes' => [
                ['Tarif total du séjour', $total],
                ['Client', $data['nom_client']],
                ['Email', $data['email']],
                ['Date d’arrivée', $data['arrivee']],
                ['Date de départ', $data['depart']],
                ['Remise fidélité', $remiseFidelite . ' %']
            ],
            'detail' => $details,
            'reservable' => true
        ]
    ]);

});

Flight::route('POST /reserver', function () {
    
    $data = demande();
    $db = Base::ouvrir();
    
    try {
        $reservation = new Reservation($db);
        
        $reservation->enregistrer($data);
        
        page([
            'saisie' => [],
            'message' => [
                'type' => 'ok',
                'texte' => 'Réservation enregistrée avec succès !'
            ],
            'resultat' => null
        ]);

    } catch (\Throwable $e) {

        page([
            'saisie' => $data,
            'message' => [
                'type' => 'erreur',
                'texte' => $e->getMessage()
                ],
                'resultat' => null
                ]);
                }
});
            
                Flight::route('POST /annuler/@id', function ($id) {
    $db = Base::ouvrir();

    $dateAnnulation = (string) Flight::request()->data->jour;

    try {
        $ok = Annulation::annuler(
            $db,
            (int) $id,
            $dateAnnulation
        );

        if (!$ok) {
            throw new RuntimeException(
                "Réservation introuvable ou déjà annulée."
            );
        }

        $message = [
            'type' => 'ok',
            'texte' => 'Réservation annulée avec succès.'
        ];

    } catch (Throwable $e) {

        $message = [
            'type' => 'erreur',
            'texte' => $e->getMessage()
        ];
    }

    page(['message' => $message]);
});
Flight::start();
