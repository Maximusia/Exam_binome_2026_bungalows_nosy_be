# Journal de bord individuel (exemple rempli)

**Nom et prénom :** TSARANDRO Hasinandrasana Nelly Mariano Maximusia
**Numéro étudiant :** ETU4052
**Binôme avec :** D'arvisenet Anjara Yrielle (ETU4164)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 12h25 | 1 | Validation des dates (R1) | `cf5b33f` | Départ = arrivée : refus | `2027-2-5` acceptée à tort, lecture stricte du format |
| 2 | 18/12 13h05 | 1 | Contrôle de capacité et d'adulte (R3) | `bd4d1fb` | Ylang 2 / 2 enfants : refus | J'ai ajouté try catch pour éviter le problème du serveur |
| 3 | 18/12 13h27 | 1 | Contrôle de capacité et d'adulte (R4) | `6cdeb11` | Ylang 2 / 2 enfants : refus | Aucune |
| 4 | 18/12 14h22 | 2 | Saison de chaque nuit (R5) | `17ddd3c` | 1er mai, 14 juillet, 15 décembre | Haute saison de fin d'année : `ou`, pas `et` |
| 5 | 18/12 14h36 | 2 | Prix d'une nuit, week-end, arrondi entier (R6) | `b1ca0d3` | Vanille vendredi 5 février : 216 000 | Calcul en entiers, plus de `float` |
| 6 | 18/12 14h46 | 2 | Durée minimal d'une séjour selon la saison (R7) | `67d4fd9` | Vanille vendredi 5 février : 216 000 | Si le séjour de la personne inclu le 2 janvier, il est refus s'il ne respect pas la durée minimal de séjour demandé |
| 7 | 18/12 15h55 | 3 | Pénalité d'annulation (R13) | `a4ee13e` |  | Réservation n°3, 4, 5, 6 |

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `5fc0187` | LA méthode Disponibilite::estIndisponible() est correctement écrite, mais elle n'est pas intégrée dans la route /devis. | En attente |
| 2 | `3b4e808` | Les calculs R8 à R10 passent les tests réalisés. Toutefois, l'intégration dans la route POST /devis n'a pas été trouvée. | En attente |
| 2 | `d9c8c94` | Les calculs R11 et R12 passent les 7 tests réalisés. Quelques validations des valeurs et des dates pourraient être renforcées. | En attente |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `261825a` |
| 2 | `niveau-2` | `41432b8` |
| 3 | | |
