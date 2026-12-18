<?php
declare(strict_types=1);

namespace Bungalows;

use DateTimeImmutable;

final class Validation
{
    public static function verifierReservation(
        string $depart,
        string $arrive,
        int $adulte
    ): array {
        $erreurs = [];

        $dateDepart = Dates::lire($depart);
        $dateArrive = Dates::lire($arrive);


        if ($dateDepart === null || $dateArrive === null) {
            $erreurs[] = "Format de date invalide.";
            return $erreurs;
        }

        if ($dateArrive < new DateTimeImmutable('today')) {
            $erreurs[] = "La date d'arrivée est dépassée.";
        }


        if ($dateDepart <= $dateArrive) {
            $erreurs[] = "Le départ doit être après l'arrivée.";
        }

     $nuit = Dates::ecartJours($arrive, $depart);

if ($nuit > 30) {
    $erreurs[] = "Le séjour ne doit pas dépasser les 30 nuits.";
}

        if($adulte <1){
            $erreurs[] = "Il faut au moin 1 adulte pour faire une réservation";
        }
        return $erreurs;
    }

public static function verifierCapacite(
        int $adulte,
        int $enfant,
        int $capacite
    ): array {
        $erreurs = [];

        $personne = $adulte + (int) ceil($enfant / 2);

        if ($capacite < $personne) {
            $erreurs[] = "Le nombre de personnes dépasse la capacité du bungalow. "
                . "Capacité maximale : $capacite personnes.";
        }

        return $erreurs;
    }

    
}
