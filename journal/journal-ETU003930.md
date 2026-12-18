# Journal de bord individuel

**Nom et prénom :** ARINAIVO ANDRIATSIHAFA Ranto Miarantsoa
**Numéro étudiant :**ETU003930
**Binôme avec :**Andriampanana Mamihaja Giovan(ETU004083)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | *(exemple)* 18/12 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé | 
| 1 | 18/12 11h14| 1 |Validation des dates (R1)|`5b49372`  |arrive:16/12/2026, depart:25/12/2026:refus  | Inversement du date depart et arrive, corrigé|
| 2 |18/12 12:16 |1 |Validatio capacite R2 |`a4dcbab`|adulte:15,enfant 6 |Oubli du [] dans l'erreurs |
| 3 | 18/12 12:33|1 |Sejour nuit |`687b6c4`  | arrive:19/12/2026,depart:20/01/2026, adulte:0 enfant:2| |
| 4| 18/12 13:58|2 |Saison|`9c36df5`  | arrive:18/12/2026,depart:24/12/2026, tarif: 1 080 000 Ar| |
| 5| 18/12 14:18|2 |TarifWeekend|`64db969`  | arrive:18/12/2026,depart:24/12/2026, tarif: 1 152 000 Ar| |
| 6| 18/12 14:43|2 |Sejour Min|`6dae4a9`  | Jour spécial:24/12/2026	28/12/2026,Haute saison:18/12/2026	20/12/2026,Autre saison:10/03/2027 10/03/2027| |
| 7| 18/12 15:20|2 |Detail Nuit|`1cddfdc `  | 24/12/2026,31/12/2026| |
| 8| 18/12 16:21|3 |Annulation|`45fc592  `  || |
| 9| 18/12 16:34|3 |Route Annulation|`7b6192c  `  |Annulation du reservation de Rasoa 2027-01-14 → 2027-01-16 | |




## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 |0806292 |Ne pas creer de nouvel route | |
| 2 | cc7dd6a|Ne pas toucher au fonction page | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` |niveau-1 | 92c3a04f556921fba4e815c26f6cf49b0f440ed1 
| 2 | `niveau-2` |niveau-2 |53bafc8dbb6e8a2c6cc8faadb6b08b9ddcce5f5f
| 3 | `niveau-3` |niveau-3 |0806292abc8084b94e8b5cab1cad19fb39fa04a4
