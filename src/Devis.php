<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use DateTimeImmutable;

final class Devis
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    
    public function remiseDuree(int $nombreNuits): int
    {
        if ($nombreNuits >= 14) {
            return 15;
        }

        if ($nombreNuits >= 7) {
            return 10;
        }

        return 0;
    }

    
    public function HauteSaison(
        string $arrivee,
        string $depart
    ): bool {

        $date = new DateTimeImmutable($arrivee);
        $fin = new DateTimeImmutable($depart);

        while ($date < $fin) {

            $jour = $date->format('m-d');

            if (
                ($jour >= '07-15' && $jour <= '09-15') ||
                ($jour >= '12-15' && $jour <= '12-31') ||
                ($jour >= '01-01' && $jour <= '01-05')
            ) {
                return true;
            }

            $date = $date->modify('+1 day');
        }

        return false;
    }

    
    public function remiseFidelite(
        string $email,
        string $arrivee,
        string $depart
    ): int {

        if ($this->HauteSaison($arrivee, $depart)) {
            return 0;
        }

        $sql = "
            SELECT COUNT(*)
            FROM reservation
            WHERE LOWER(TRIM(email)) = LOWER(TRIM(:email))
              AND statut = 'CONFIRMEE'
              AND depart <= :aujourd_hui
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'email' => $email,
            'aujourd_hui' => date('Y-m-d')
        ]);

        $nombreSejours = (int) $stmt->fetchColumn();

        if ($nombreSejours >= 5) {
            return 8;
        }

        if ($nombreSejours >= 2) {
            return 5;
        }

        return 0;
    }


    public function choisirRemise(
        int $remiseDuree,
        int $remiseFidelite
    ): array {

        if ($remiseDuree === 0 && $remiseFidelite === 0) {
            return [
                'type' => 'aucune',
                'pourcentage' => 0
            ];
        }

        if ($remiseDuree >= $remiseFidelite) {
            return [
                'type' => 'longue durée',
                'pourcentage' => $remiseDuree
            ];
        }

        return [
            'type' => 'fidélité',
            'pourcentage' => $remiseFidelite
        ];
    }

    
    public function calculerMontantRemise(
        int $sousTotal,
        int $pourcentage
    ): int {

        return (int) round($sousTotal * $pourcentage / 100);
    }


    public function calculerTaxe(
        int $adultes,
        int $nombreNuits
    ): int {

        $nuitsTaxees = min($nombreNuits, 7);

        return $adultes * $nuitsTaxees * 2000;
    }


    public function calculerAcompte(
        int $net,
        string $arrivee
    ): int {

        $aujourdHui = new DateTimeImmutable('today');
        $dateArrivee = new DateTimeImmutable($arrivee);

        if ($dateArrivee < $aujourdHui->modify('+7 days')) {
            return $net;
        }

        $acompte = (int) (
            ceil(($net * 30) / 100000) * 1000
        );

        return min($acompte, $net);
    }
}