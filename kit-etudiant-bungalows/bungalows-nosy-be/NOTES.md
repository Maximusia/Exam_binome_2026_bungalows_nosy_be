# Notes du binôme

**Binôme :** TSARANDRO Hasinandrasana Nelly Mariano Maximusia (A) et D'ARVISENET Anjara Yrielle (B)
**Groupe / classe :** A

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) | Disponibilité (R2) |
| 2 | Saisons, week-end, séjour minimal (R5 à R7) | Remises, taxe, acompte (R8 à R12) |
| 3 | Annulation (R13, R14) | Réservation sûre (R15) |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune :

| Classe | Rôle |
|---|---|
| `Base` | Ouvre la base SQLite et initialise le schéma et les données de démonstration. |
| `Dates` | Valide et manipule les dates ainsi que les nuits d'un séjour. |
| `Capacite` | Vérifie la capacité d'accueil (R3). |
| `Sejour` | Vérifie la durée maximale et la présence d'au moins un adulte (R4). |
| `Disponibilite` | Repère les chevauchements de réservations et les fermetures (R2). |
| `Remise` | Calcule les remises de durée et de fidélité et choisit la plus forte (R8-R10). |
| `Paiement` | Calcule la taxe de séjour et l'acompte (R11-R12). |
| `CalculDevis` | Calcule le tarif nuit par nuit, le devis et applique R9 au client. |
| `ReservationSecurisee` | Vérifie la disponibilité puis insère dans une transaction `BEGIN IMMEDIATE` (R15). |
| `Annulation` | Calcule la pénalité d'annulation et met à jour la réservation (R13-R14). |
| 3 | Annulation (R13, R14) | Réservétion sure (R15) |

### Règles de calcul

- La haute saison est déterminée uniquement à partir de la date d'arrivée.
- En haute saison, les seuils de jours avant l'arrivée sont doublés.
- La pénalité est calculée sur le montant net du séjour.
- L'arrondi est effectué à l'ariary le plus proche (arrondi supérieur en cas de moitié).
- Le remboursement est égal à `max(0, montant versé - pénalité)`.
- Le reste dû est égal à `max(0, pénalité - montant versé)`.

## Architecture choisie

- `Dates` : validation et manipulation des dates, calcul du nombre de jours entre deux dates.
- `Tarification` : détermination du coefficient saisonnier de la nuit d'arrivée.
- `Annulation` : calcul du pourcentage de pénalité, du montant de la pénalité, du remboursement et du reste dû.
- `Base` : ouverture de la connexion SQLite et initialisation de la base de données.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R2 | Départ le jour J et arrivée le jour J | Pas de chevauchement (bornes strictes `<` et `>`) | Ylang 14→16 janvier (refus) et 16→18 janvier (accepté) |
| 2 | R2 | Fermeture : départ le jour du début de fermeture | Accepté (fermeture incluse au début, exclue à la fin) | Vanille 27 fév→1 mars 2027 : accepté |
| 3 | R2 | Fermeture : arrivée le jour de la réouverture | Accepté | Vanille 8→10 mars 2027 : accepté |
| 4 | R9 | Email en majuscules avec espaces autour | Client identifié quand même | `FALY@exemple.mg` → 5 séjours terminés |
| 5 | R10 | Égalité de pourcentage entre remises | Longue durée retenue | `choisir(10, 8)` → longue durée ; égalité testée |
| 6 | R11 | Taxe sur 14 nuits | Seules les 7 premières nuits sont taxées | Exemple F : 28 000 Ar |
| 7 | R12 | Arrivée dans moins de 7 jours | Net entier exigé en acompte | Exemple G : 2 340 000 Ar |
| 8 | R15 | Deux réservations simultanées | La seconde est refusée | `concurrence.php` |

| 1 | R13 | Annulation 14 jours avant, hors haute saison | Pénalité de 0 % | 0 % obtenu pour 14 jours avant |
| 2 | R13 | Annulation le jour de l'arrivée | Pénalité de 100 % | 100 % obtenu le jour de l'arrivée |
| 3 | R13 | Montant de pénalité avec décimale de 0,5 ariary | Arrondi à l'ariary supérieur | 101 × 50 % donne 51 Ar |
| 4 | R14 | Arrivée en haute saison, annulation 14 jours avant | Pénalité de 30 % | 30 % obtenu à 14 jours en haute saison |
| 5 | R14 | Séjour traversant le début de la haute saison, mais arrivée hors haute saison | Seuls les jours de l'arrivée déterminent les seuils | 0 % obtenu pour une arrivée le 14 juillet |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 ou plus (28 ou plus en HS) | 0 % | 0 % |
| 7 à 13 (14 à 27 en HS) | 30 % | 30 % |
| 2 à 6 (4 à 13 en HS) | 70 % | 70 % |
| 0 ou 1 (0 à 3 en HS), ou arrivée dépassée | 100 % | 100 % |


## Réponses aux questions

1. La condition unique est: arrivee_existante < depart_demandé AND depart_existant > arrivee_demandée

2. accepter une arrivée le jour d'un départ est indispensable en hôtellerie : le client précédent libère le bungalow le matin, le suivant arrive l'après-midi

3. Dans l'exemple C, la remise de fidélité (8 %) est **écartée** car elle est **non cumulable** avec la remise de longue durée (10 %) : on applique la plus forte (R10). Dans l'exemple E, elle est **non applicable** car au moins une nuit est de haute saison (R9) : le pourcentage de fidélité est 0 avant même de comparer.

4. La taxe de séjour est de 2 000 Ar par adulte et par nuit, mais **seulement sur les 7 premières nuits** (R11). Pour 14 nuits et 2 adultes : 2 000 × 2 × 7 = 28 000 Ar (et non 2 000 × 2 × 14 = 56 000).

5. Une arrivée le 14 juillet 2027 est en saison moyenne (coefficient 120) : les seuils normaux s'appliquent, 13 jours avant → 30 %. Une arrivée le 15 juillet 2027 est en haute saison (coefficient 150) : les seuils sont doublés, 13 jours avant tombe dans la tranche 4–13 → 70 %. Seule la nuit d'arrivée compte (R14).

6. Supprimer la ligne ferait perdre l'historique des séjours (nécessaire pour R9, remise de fidélité) et les informations financières (pénalité, remboursement, acompte versé). La suppression logique (`statut = ANNULEE`) conserve ces données.

7. Sans verrou : A vérifie (libre), B vérifie (libre), A insère, B insère → deux réservations. Avec `BEGIN IMMEDIATE` : A prend le verrou d'écriture dès le début ; B attend (ou reçoit `SQLITE_BUSY`) jusqu'au `COMMIT` de A ; quand B obtient le verrou, il relit la base et voit la réservation de A → refus.


## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.

Symptôme : Ylang 10→14 janvier et 14→16 janvier étaient considérés comme chevauchants.
Cause : condition SQL écrite avec `<=` au lieu de `<`.
Correction : bornes strictes `arrivee < depart AND depart > arrivee`.
Vérification : tableau des 4 cas + jeux d'essai Ylang 14→16 (refus) et 16→18 (accepté).
Leçon : toujours tester les bornes avec un départ le jour d'une arrivée.
Lors du test d'annulation, la date choisie dans le formulaire n'était pas prise en compte.
La cause était un champ date caché qui envoyait toujours la date du jour.
J'ai remplacé ce champ par un champ date modifiable pour chaque réservation.
La route récupère maintenant la date envoyée par le formulaire.
Les tests dans le navigateur ont confirmé que les pénalités étaient calculées avec la bonne date.
