# Journal de bord individuel

**Nom et prénom :**  D'ARVISENET Anjara Yrielle
**Numéro étudiant :** ETU4164
**Binôme avec :** TSARANDRO Hasinandrasana Nelly Mariano Maximusia (ETU4052)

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
| 1 | 18/12 13h06 | 1 | Disponibilite(R2) | 05ba395 |Ylang 14 → 16 janvier : occupé par Rasoa (14 → 16) → refus | aucune |
| 2 | 18/12 13h06, 14h40 | 2 | Remises, taxe, acompte (R8 à R12) | 3b4e808,d9c8c94 |Pour R8–R10 : Exemples C (10 % LD), E (aucune), D (8 % fid.), D2 (5 % fid.),Pour R9 (comptage) : Faly=5, Rakoto=2, inconnu=0, Faly MAJ/espaces=5,Pour R11–R12 : Taxe F=28000, D=30000, H=24000 ; acomptes A=184000, B=360000, D=259000, D2=267000, F=944000, G=2340000, H=519000 | aucune |
| 3 | 18/12 16h30 | 3 | Réservation sûre avec BEGIN IMMEDIATE (R15) + route `/reserver` + `concurrence.php` | `7a2e272` | Double réservation refusée ; `concurrence.php` : sans verrou 2 insertions, avec verrou refus ; 2e `/reserver` → « Bungalow indisponible » | ROLLBACK garanti via `$transactionOuverte` ; recalcul complet côté serveur ; `Disponibilite::estIndisponible(..., $db)` dans la même transaction |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | cf5b33f | Relecture du code de validation (R1, R3, R4) : RAS, tests des 15 essais du niveau 1 OK |  |
| 2 | bd4d1fb | Relecture de `CalculDevis` : la saison et le week-end sont corrects (bornes incluses) ; vérifié avec les exemples A à H |  |
| 3 | | Relecture de l'annulation (R13/R14) à faire quand Maximusia aura poussé `Annulation.php` et la route `/annuler/@id` |  |


## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | cf5b33f (posée par Maximusia) |
| 2 | `niveau-2` | bd4d1fb (posée par Maximusia) |
| 3 | `niveau-3` | pas encore fini |