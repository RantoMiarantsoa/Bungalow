<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Disponibilite
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function verifierReservations(
        int $idBungalow,
        string $arrivee,
        string $depart
    ): bool {

        $sql = "
            SELECT COUNT(*) FROM reservation WHERE id_bungalow = :id_bungalow
              AND statut = 'CONFIRMEE'
              AND arrivee < :depart
              AND depart > :arrivee
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id_bungalow' => $idBungalow,
            'depart' => $depart,
            'arrivee' => $arrivee
        ]);

        return (int) $stmt->fetchColumn() === 0;
    }

    public function verifierFermetures(
        int $idBungalow,
        string $arrivee,
        string $depart
    ): bool {

        $sql = "
            SELECT COUNT(*) FROM fermeture WHERE id_bungalow = :id_bungalow
              AND debut < :depart
              AND fin > :arrivee
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id_bungalow' => $idBungalow,
            'depart' => $depart,
            'arrivee' => $arrivee
        ]);

        return (int) $stmt->fetchColumn() === 0;
    }

    public function verifier(
        int $idBungalow,
        string $arrivee,
        string $depart
    ): array {
        $erreurs =[];
        if (!$this->verifierReservations($idBungalow,$arrivee,$depart)){
            $erreurs[] = "bugalows non disponible";
        }
        if(!$this->verifierFermetures($idBungalow,$arrivee,$depart)){
            $erreurs[] = "bugalows fermer";
        }
        return $erreurs;
       
}
}