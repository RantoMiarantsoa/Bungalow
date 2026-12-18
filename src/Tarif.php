<?php
declare(strict_types=1);

namespace Bungalows;

use DateTimeImmutable;
use RuntimeException;
final class Tarif{
    public static function prixBase(int $idBungalow): int
{
    $db = Base::ouvrir();

    $sql = '
        SELECT prix_base
        FROM bungalow
        WHERE id = :id
    ';

    $stmt = $db->prepare($sql);
    $stmt->execute([
        'id' => $idBungalow
    ]);

    $prix = $stmt->fetchColumn();

    if ($prix === false) {
        throw new RuntimeException("Bungalow introuvable.");
    }

    return (int) $prix;
}


    public static function tarif(string $arrive,string $depart,int $idBungalow){
        $prixBase = self::prixBase($idBungalow);

        $total = 0;
        $nuits = Dates::nuits($arrive,$depart);

        foreach($nuits as $nuit){
        $prix = Saison::saison($nuit,$prixBase);
        $total+=$prix;
        }

        return $total;
    }

}