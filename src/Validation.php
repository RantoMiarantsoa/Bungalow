<?php
declare(strict_types=1);

namespace Bungalows;

use DateTimeImmutable;

final class Validation
{
public static function verifierDate(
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

    if ($dateDepart > $dateArrive) {
        $nombreNuits = Dates::ecartJours($arrive, $depart);

        if ($nombreNuits > 30) {
            $erreurs[] = "Le séjour ne doit pas dépasser les 30 nuits.";
        }

        
        $nuits = Dates::nuits($arrive, $depart);

        $minimum = 1;

        foreach ($nuits as $nuit) {
            $moisJour = substr($nuit, 5, 5);

          
            if ($moisJour >= '12-24' || $moisJour <= '01-01') {
                $minimum = 5;
                break;
            }

            if (Saison::coefficient($nuit) === 150) {
                $minimum = 3;
            }
        }

        if ($nombreNuits < $minimum) {
            $erreurs[] = "Votre séjour doit comporter au minimum $minimum nuits.";
        }
    }

    if ($adulte < 1) {
        $erreurs[] = "Il faut au moins 1 adulte pour faire une réservation.";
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
