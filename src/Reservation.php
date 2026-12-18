<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use DateTimeImmutable;
use RuntimeException;
use DomainException;
use Throwable;

final class Reservation
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    
    public function enregistrer(array $data): array
    {
        $transactionOuverte = false;

        try {
            
            $this->db->exec('BEGIN IMMEDIATE');
            $transactionOuverte = true;

            
            $stmt = $this->db->prepare(
                'SELECT capacite FROM bungalow WHERE id = :id'
            );

            $stmt->execute([
                'id' => $data['id_bungalow']
            ]);

            $capacite = $stmt->fetchColumn();

            if ($capacite === false) {
                throw new RuntimeException('Bungalow introuvable.');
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
                    (int) $capacite
                )
            );

            
            $disponibilite = new Disponibilite($this->db);

            $erreurs = array_merge(
                $erreurs,
                $disponibilite->verifier(
                    $data['id_bungalow'],
                    $data['arrivee'],
                    $data['depart']
                )
            );

            if (!empty($erreurs)) {
                throw new DomainException(
                    implode(' ', $erreurs)
                );
            }

           
            $arrivee = new DateTimeImmutable($data['arrivee']);
            $depart = new DateTimeImmutable($data['depart']);

            $nombreNuits = (int) $arrivee->diff($depart)->days;

          
            $total = Tarif::tarif(
                $data['arrivee'],
                $data['depart'],
                $data['id_bungalow']
            );

            
            $devis = new Devis($this->db);

            $remiseDuree = $devis->remiseDuree($nombreNuits);

            $remiseFidelite = $devis->remiseFidelite(
                $data['email'],
                $data['arrivee'],
                $data['depart']
            );

        
            $choixRemise = $devis->choisirRemise(
                $remiseDuree,
                $remiseFidelite
            );

            $pourcentageRemise = $choixRemise['pourcentage'];

            
            $montantRemise = $devis->calculerMontantRemise(
                $total,
                $pourcentageRemise
            );

            
            $net = $total - $montantRemise;

            
            $taxe = $devis->calculerTaxe(
                $data['adultes'],
                $nombreNuits
            );

            
            $verse = $devis->calculerAcompte(
                $net,
                $data['arrivee']
            );

            
            $sql = "
                INSERT INTO reservation (
                    id_bungalow,
                    nom_client,
                    email,
                    arrivee,
                    depart,
                    adultes,
                    enfants,
                    statut,
                    net,
                    taxe,
                    verse,
                    cree_le
                ) VALUES (
                    :id_bungalow,
                    :nom_client,
                    :email,
                    :arrivee,
                    :depart,
                    :adultes,
                    :enfants,
                    'CONFIRMEE',
                    :net,
                    :taxe,
                    :verse,
                    :cree_le
                )
            ";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                'id_bungalow' => $data['id_bungalow'],
                'nom_client' => $data['nom_client'],
                'email' => $data['email'],
                'arrivee' => $data['arrivee'],
                'depart' => $data['depart'],
                'adultes' => $data['adultes'],
                'enfants' => $data['enfants'],
                'net' => $net,
                'taxe' => $taxe,
                'verse' => $verse,
                'cree_le' => date('Y-m-d H:i:s')
            ]);

            
            $idReservation = (int) $this->db->lastInsertId();

            
            $this->db->exec('COMMIT');
            $transactionOuverte = false;

            
            return [
                'id' => $idReservation,
                'total' => $total,
                'nombre_nuits' => $nombreNuits,
                'remise_duree' => $remiseDuree,
                'remise_fidelite' => $remiseFidelite,
                'remise_appliquee' => $pourcentageRemise,
                'montant_remise' => $montantRemise,
                'net' => $net,
                'taxe' => $taxe,
                'verse' => $verse
            ];

        } catch (Throwable $e) {

            
            if ($transactionOuverte) {
                try {
                    $this->db->exec('ROLLBACK');
                } catch (Throwable $rollbackErreur) {
                    // Ne pas masquer l'erreur initiale
                }
            }

            throw $e;
        }
    }
}
