<?php
declare(strict_types=1);

namespace Bungalows;

use DateTimeImmutable;
use PDO;
final class Annulation
{
    public static function pourcentage(
        string $dateAnnulation,
        string $dateArrivee
    ): int {
        $annulation = Dates::lire($dateAnnulation);
        $arrivee = Dates::lire($dateArrivee);

        if ($annulation === null || $arrivee === null) {
            throw new \InvalidArgumentException("Date invalide.");
        }
        $jours = Dates::ecartJours($dateAnnulation,$dateArrivee);
        if ($jours < 0) {
            return 100;
        }

        $hauteSaison = Saison::coefficient($dateArrivee) === 150;

        if ($hauteSaison) {
            if ($jours >= 28) {
                return 0;
            } elseif ($jours >= 14) {
                return 30;
            } elseif ($jours >= 4) {
                return 70;
            }

            return 100;
        }

        if ($jours >= 14) {
            return 0;
        } elseif ($jours >= 7) {
            return 30;
        } elseif ($jours >= 2) {
            return 70;
        }

        return 100;
    }

    public static function remboursement(
           int $net,
    int $verse,
    int $pourcentage
    ): array{
      $penalite = (int) round(
    $net * $pourcentage / 100,
    0,
    PHP_ROUND_HALF_UP
);

        $remboursement = max(0,$verse- $penalite);

    
            return [
        'penalite' => $penalite,
        'remboursement' => $remboursement
    ];
    }
public static function recupererReservation(PDO $db, int $id): array|false
{
    $stmt = $db->prepare(
        "SELECT arrivee, depart, net, verse, statut
         FROM reservation
         WHERE id = :id"
    );

    $stmt->execute(['id' => $id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
public static function verifierAnnulation(
    string $dateAnnulation,
    string $dateDepart
): void {
    if (
        Dates::lire($dateAnnulation) === null ||
        Dates::lire($dateDepart) === null
    ) {
        throw new \InvalidArgumentException("Date invalide.");
    }

    if ($dateAnnulation >= $dateDepart) {
        throw new \RuntimeException("Séjour déjà terminé.");
    }
}
public static function annuler(
    PDO $db,
    int $id,
    string $dateAnnulation
): bool {
    $reservation = self::recupererReservation($db, $id);

    if (!$reservation) {
        throw new \RuntimeException("Réservation inconnue.");
    }

    if ($reservation['statut'] === 'ANNULEE') {
        throw new \RuntimeException("Réservation déjà annulée.");
    }

    self::verifierAnnulation(
        $dateAnnulation,
        $reservation['depart']
    );

    $pourcentage = self::pourcentage(
        $dateAnnulation,
        $reservation['arrivee']
    );

    $montants = self::remboursement(
        (int) $reservation['net'],
        (int) $reservation['verse'],
        $pourcentage
    );

    $stmt = $db->prepare(
        "UPDATE reservation
         SET statut = 'ANNULEE',
             penalite = :penalite,
             remboursement = :remboursement,
             annulee_le = :date
         WHERE id = :id AND statut = 'CONFIRMEE'"
    );

    $stmt->execute([
        'penalite' => $montants['penalite'],
        'remboursement' => $montants['remboursement'],
        'date' => $dateAnnulation,
        'id' => $id
    ]);

    return $stmt->rowCount() === 1;
}
}
