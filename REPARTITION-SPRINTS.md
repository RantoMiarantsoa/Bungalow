# Répartition du travail en binôme : méthode Sprint

**Projet :** TP Flight PHP, Bungalows de Nosy Be

La base (`schema.sql`, `seed.sql`) et la connexion (`src/Base.php`) sont déjà faites. Le travail se découpe en **5 sprints** qui suivent les niveaux du TP. Chaque sprint a un objectif, un backlog réparti entre A et B, une relecture croisée et une étiquette Git.

---

## Rituels à chaque sprint

| Rituel | Durée | Contenu |
|---|---|---|
| **Planning** | 10 min | Choisir les tâches, convenir des noms de méthodes (interfaces), répartir A/B |
| **Mêlée quotidienne** | 5 min | Qu'ai-je fait ? Que vais-je faire ? Qu'est-ce qui me bloque ? |
| **Revue de sprint** | 10 min | Relecture croisée du code de l'autre, puis exécution des jeux d'essai |
| **Rétrospective** | 5 min | Ce qui a marché, ce qui a bloqué, ce qu'on change. À noter dans `NOTES.md` |

## Règles communes

- Un commit par tâche, avec un message court en français.
- Un `git push` après chaque commit.
- Chacun note le hash du commit (7 caractères) dans **son** journal : `journal/journal-ETU<numéro>.md`.
- Chacun déclare son usage de l'IA dans **son** journal IA : `journal/journal-ia-ETU<numéro>.md`.
- En fin de sprint : `git tag niveau-N`, puis `git push --tags`.
- La **date du jour** est toujours un paramètre : jamais de `date()` dans une règle.

---

## Planning global

| Sprint | Contenu | Tag Git |
|---|---|---|
| 0 | Dépôt, journaux, interfaces | n/a |
| 1 | Niveau 1 : disponibilité et validation | `niveau-1` |
| 2 | Niveau 2 : tarification | `niveau-2` |
| 3 | Niveau 3 : annulation et réservation sûre | `niveau-3` |
| 4 | Bonus, `NOTES.md`, captures, livraison | n/a |

---

## Sprint 0 : mise en place

**Objectif :** dépôt public prêt, conventions fixées.

| ✔ | Tâche | Qui | Hash |
|---|---|---|---|
| ☐ | Créer le dépôt public vide, ajouter l'autre personne avec droit d'écriture | A | |
| ☐ | `git init`, premier commit `Projet de départ`, `git push -u origin main` | A | |
| ☐ | `git clone`, vérifier l'accès en navigation privée | B | |
| ☐ | Copier les modèles vers `journal/journal-ETU…md` et `journal/journal-ia-ETU…md` | A et B | |
| ☐ | `composer install` et `php -S localhost:8000 -t public`, vérifier que la page s'affiche | A et B | |
| ☐ | Convenir des interfaces (voir section dédiée plus bas) | A et B | |

---

## Sprint 1 : disponibilité et validation (niveau 1)

**Objectif :** `POST /devis` refuse les demandes impossibles ou absurdes. **Tag :** `niveau-1`.

### Personne A : validation (R1, R3, R4)

| ✔ | Tâche | Hash |
|---|---|---|
| ☐ | Classe `Validation` : dates réelles `AAAA-MM-JJ`, arrivée non passée, départ strictement après l'arrivée | |
| ☐ | Capacité : `adultes + ceil(enfants/2)` ne dépasse pas la capacité du bungalow | |
| ☐ | Durée maximale de 30 nuits, au moins 1 adulte | |
| ☐ | Date invalide : **seul** ce refus s'affiche | |
| ☐ | Refus d'un bungalow inexistant | |

### Personne B : disponibilité (R2)

| ✔ | Tâche | Hash |
|---|---|---|
| ☐ | Remplir à la main le tableau des chevauchements, répondre à la **question 1** | |
| ☐ | Classe `Disponibilite` : **une requête SQL** qui compte les conflits, paramètres liés | |
| ☐ | Prise en compte des fermetures (mêmes bornes que les réservations) | |
| ☐ | Paramètre optionnel « réservation à ignorer » | |
| ☐ | Seules les réservations `CONFIRMEE` comptent | |

### Ensemble

| ✔ | Tâche |
|---|---|
| ☐ | Écrire la route `POST /devis` (courte) |
| ☐ | Dérouler les 15 jeux d'essai avec la date simulée `2026-12-18` |
| ☐ | Répondre à la **question 2** dans `NOTES.md` |

**Relecture croisée :** A relit `Disponibilite`, B relit `Validation`.

---

## Sprint 2 : tarification (niveau 2)

**Objectif :** `POST /devis` calcule le devis complet. **Tag :** `niveau-2`.

> **Point d'attention :** B dépend du prix des nuits écrit par A. Au planning, fixer les signatures. A livre un premier `Tarif` **minimal** en début de sprint pour ne pas bloquer B.

### Personne A : prix des nuits (R5 à R7)

| ✔ | Tâche | Hash |
|---|---|---|
| ☐ | `Saison` : coefficient 100, 120 ou 150 pour une nuit (R5) | |
| ☐ | `Tarif::prixNuit(base, date)` : saison × week-end, arrondi entier (R6) | |
| ☐ | Week-end : vendredi et samedi à +20 % | |
| ☐ | `Tarif::detailNuits(arrivee, depart)` : détail nuit par nuit | |
| ☐ | Séjour minimal (R7) : 5 nuits, 3 nuits ou 1 nuit | |

### Personne B : devis (R8 à R12)

| ✔ | Tâche | Hash |
|---|---|---|
| ☐ | Remise de durée (R8) | |
| ☐ | Remise de fidélité (R9) : requête SQL sur le courriel nettoyé, sauf haute saison | |
| ☐ | Choix de la plus forte remise ; égalité : remise de durée (R10) | |
| ☐ | Taxe de séjour : adultes, 7 premières nuits (R11) | |
| ☐ | Acompte : 30 % arrondi au millier supérieur, plafonné au net ; net entier si arrivée dans moins de 7 jours (R12) | |
| ☐ | Assemblage du résultat (`lignes`, `detail`, `reservable`) | |

### Ensemble

| ✔ | Tâche |
|---|---|
| ☐ | Dérouler les cas A à H et les cas de séjour minimal |
| ☐ | Répondre aux **questions 3 et 4** dans `NOTES.md` |

**Relecture croisée :** échange des rôles (A relit le devis de B, B relit le tarif de A).

---

## Sprint 3 : annulation et réservation sûre (niveau 3)

**Objectif :** enregistrer, annuler, empêcher les doubles réservations. **Tag :** `niveau-3`.

### Personne A : annulation (R13, R14)

| ✔ | Tâche | Hash |
|---|---|---|
| ☐ | **Table de décision** dans `NOTES.md` (paliers × 2 saisons) | |
| ☐ | Classe `Annulation` : jours avant l'arrivée, seuils doublés si la **nuit d'arrivée** est de haute saison | |
| ☐ | Pénalité, remboursement et reste dû (`max(0, …)`) | |
| ☐ | Suppression **logique** : statut `ANNULEE`, pénalité, remboursement, date | |
| ☐ | Refus : réservation inconnue, déjà annulée, date d'annulation ≥ départ | |
| ☐ | Route `POST /annuler/@id` | |

### Personne B : réservation sûre (R9, R15)

| ✔ | Tâche | Hash |
|---|---|---|
| ☐ | Route `POST /reserver` : refait les contrôles et le devis | |
| ☐ | Transaction `BEGIN IMMEDIATE` + `COMMIT` ou `ROLLBACK` dans **tous** les cas (`try/finally`) | |
| ☐ | Enregistrement du net, de la taxe et de l'acompte (versé) | |
| ☐ | Script `concurrence.php` : deux connexions, (a) sans verrou : double réservation, (b) avec verrou : refus | |
| ☐ | Vérifier que les séjours terminés (R9) ignorent les réservations annulées et futures | |

### Ensemble

| ✔ | Tâche |
|---|---|
| ☐ | Tester les jeux d'annulation (base neuve à chaque essai) |
| ☐ | Tester : réservation annulée puis recréée, double réservation refusée |
| ☐ | Répondre aux **questions 5, 6 et 7** dans `NOTES.md` |

**Relecture croisée :** A relit la transaction de B, B relit `Annulation`.

---

## Sprint 4 : bonus, finitions et livraison

| ✔ | Tâche | Qui | Hash |
|---|---|---|---|
| ☐ | Bonus A : prochaine arrivée libre, affichée sur la page | A | |
| ☐ | Bonus B : `bonus-declencheur.sql` avec `TRIGGER` (message `CHEVAUCHEMENT`), preuve par deux `INSERT`, réponse à la question bonus | B | |
| ☐ | Compléter `NOTES.md` : répartition, architecture, **5 cas limites au moins**, un bogue instructif | A et B | |
| ☐ | Captures d'écran : un devis, un refus, une réservation, une annulation | A et B | |
| ☐ | Vérifier les journaux : hash valides, relectures croisées, étiquettes, bilan IA | chacun | |
| ☐ | Vérifier le dépôt en navigation privée, tout **poussé** avant la clôture | A et B | |

---

## Interfaces à convenir au planning (exemple)

```php
Validation::verifier(arrivee, depart, adultes, enfants, capacite, aujourdhui): array   // liste d'erreurs
Disponibilite::estLibre(bungalowId, arrivee, depart, ?ignorerId): bool
Saison::coefficient(date): int                         // 100 / 120 / 150
Tarif::prixNuit(base, date): int
Tarif::detailNuits(base, arrivee, depart): array       // nuit => prix
Tarif::sejourMinimal(arrivee, depart): int
Devis::calculer(...): array                            // sous-total, remise, net, taxe, total, acompte
Annulation::calculer(reservation, dateAnnulation): array
Reservation::creer(...): array                         // transaction BEGIN IMMEDIATE
```

---

## Rétrospectives (à compléter)

| Sprint | Ce qui a marché | Ce qui a bloqué | Ce qu'on change |
|---|---|---|---|
| 1 | | | |
| 2 | | | |
| 3 | | | |
| 4 | | | |
