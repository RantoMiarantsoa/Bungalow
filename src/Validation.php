<?php
declare(strict_types=1);

namespace Bungalows;

use DateTimeImmutable;

final class Validation
{
    public static function verifierReservation(
        string $depart,
        string $arrive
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

        return $erreurs;
    }
}
