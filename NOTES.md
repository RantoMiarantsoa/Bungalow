# Notes du binôme

**Binôme :**ARINAIVO ANDRIATSIHAFA Ranto Miarantsoa et Prénom NOM (B)
**Groupe / classe :** P18 B

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 |Miarantsoa | |
| 2 | Miarantsoa| |
| 3 | Miarantsoa| |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).
 - Validation:Validation des Dates et Reservation
## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | Date d'arrivée valide | Date d'arrivée dans le passé | Refuser la réservation avec un message d'erreur. | Tester une date antérieure à aujourd'hui. |
| 2 | Date de départ après l'arrivée | Date de départ égale à la date d'arrivée | Refuser la réservation. | Tester une arrivée et un départ le même jour. |
| 3 | Durée maximale de 30 nuits | Séjour de 31 nuits | Refuser le séjour. | arrive:19/12/2026,depart:20/01/2026 |
| 4 | Au moins un adulte obligatoire | Aucun adulte (0 adulte) | Refuser la réservation. | Envoyer `adultes = 0`. |
| 5 | Respect de la capacité du bungalow | Nombre de personnes supérieur à la capacité | Refuser la réservation. | Tester un bungalow de capacité 2 avec 5 adultes. |
| 6 | Bungalow existant | Identifiant d'un bungalow inexistant | Afficher un message d'erreur sans provoquer une erreur 500. | Envoyer un `id_bungalow` inexistant. |
| 7 | Format des dates | Date invalide ou mal formatée | Refuser la réservation avec un message d'erreur. | Tester `2027-02-30` ou `20/12/2026`. |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---:|---:|
| 14 jours ou plus | 0 % | 28 jours ou plus : 0 % |
| 7 à 13 jours | 30 % | 14 à 27 jours : 30 % |
| 2 à 6 jours | 70 % | 4 à 13 jours : 70 % |
| 0 à 1 jour | 100 % | 0 à 3 jours : 100 % |
| Arrivée dépassée | 100 % | 100 % |

## Réponses aux questions

1. - Le début de la période 1 est avant la fin de la période 2.
    -La fin de la période 1 est après le début de la période 2.
2. La disponibilité doit accepter une arrivée le jour d'un départ parce que la date de départ n'est pas une nuit occupée.
    Un client réserve le bungalow du 10 au 14 janvier 2027.
- Il arrive le 10 janvier.
- Il passe les nuits du 10, 11, 12 et 13 janvier.
- Il quitte le bungalow le 14 janvier au matin.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
