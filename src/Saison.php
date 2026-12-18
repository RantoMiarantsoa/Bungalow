<?php
declare(strict_types=1);

namespace Bungalows;

use DateTimeImmutable;
use RuntimeException;
final class Saison{

    public static function coefficient(string $date): int
    {
        $db = Base::ouvrir();

        // Extraire le mois et le jour : MM-JJ
        $moisJour = substr($date, 5, 5);

        $sql = '
            SELECT coefficient
            FROM saison
            WHERE
                (
                    date_debut <= date_fin
                    AND :date1 BETWEEN date_debut AND date_fin
                )
                OR
                (
                    date_debut > date_fin
                    AND (
                        :date2 >= date_debut
                        OR :date3 <= date_fin
                    )
                )
            LIMIT 1
        ';

        $stmt = $db->prepare($sql);

        $stmt->execute([
            'date1' => $moisJour,
            'date2' => $moisJour,
            'date3' => $moisJour
        ]);

        $coefficient = $stmt->fetchColumn();

        if ($coefficient === false) {
            throw new RuntimeException(
                "Aucune saison trouvée pour la date $date."
            );
        }

        return (int) $coefficient;
    }
public static function coefficientWeekend(string $date): int
{
    $jour = (int) (new DateTimeImmutable($date))->format('N');

    if ($jour === 5 || $jour === 6) {
        return 120;
    }

    return 100;
}
    public static function saison($date,$tarif):int{
          $coefficient = self::coefficient($date);
        $weekend  = self::coefficientWeekend($date);
          $tarifFinal = (int) round($tarif * $coefficient * $weekend / 10000);

          return $tarifFinal;
    }

   public static function detailNuits(
    string $arrivee,
    string $depart,
    int $idBungalow
): array {
    $details = [];
    $tarifBase = Tarif::prixBase($idBungalow);
    $nuits = Dates::nuits($arrivee, $depart);

    foreach ($nuits as $nuit) {
        $prix = self::saison($nuit, $tarifBase);

        // Format attendu par accueil.php :
        // [date de la nuit, prix de la nuit]
        $details[] = [
            $nuit,
            $prix
        ];
    }

    return $details;
}
}

