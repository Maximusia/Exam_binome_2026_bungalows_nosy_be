# Notes du binôme

**Binôme :** TSARANDRO Hasinandrasana Nelly Mariano Maximusia (A) et D'ARVISENET Anjara Yrielle (B)
**Groupe / classe :** A

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) | Disponibilté (R2) |
| 2 | Saisons, week-end, séjour minimal (R5 à R7) | Remises, taxe, acompte (R8 à R12) |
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
| 1 | R13 | Annulation 14 jours avant, hors haute saison | Pénalité de 0 % | 0 % obtenu pour 14 jours avant |
| 2 | R13 | Annulation le jour de l'arrivée | Pénalité de 100 % | 100 % obtenu le jour de l'arrivée |
| 3 | R13 | Montant de pénalité avec décimale de 0,5 ariary | Arrondi à l'ariary supérieur | 101 × 50 % donne 51 Ar |
| 4 | R14 | Arrivée en haute saison, annulation 14 jours avant | Pénalité de 30 % | 30 % obtenu à 14 jours en haute saison |
| 5 | R14 | Séjour traversant le début de la haute saison, mais arrivée hors haute saison | Seuls les jours de l'arrivée déterminent les seuils | 0 % obtenu pour une arrivée le 14 juillet |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 ou plus / 28 ou plus | 0 % | 0 % |
| 7 à 13 / 14 à 27 | 30 % | 30 % |
| 2 à 6 / 4 à 13 | 70 % | 70 % |
| 0 à 1 / 0 à 3, ou arrivée dépassée | 100 % | 100 % |

## Réponses aux questions

1. La condition unique est: arrivee_existante < depart_demandé AND depart_existant > arrivee_demandée

2. accepter une arrivée le jour d'un départ est indispensable en hôtellerie : le client précédent libère le bungalow le matin, le suivant arrive l'après-midi

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.

Lors du test d'annulation, la date choisie dans le formulaire n'était pas prise en compte.
La cause était un champ date caché qui envoyait toujours la date du jour.
J'ai remplacé ce champ par un champ date modifiable pour chaque réservation.
La route récupère maintenant la date envoyée par le formulaire.
Les tests dans le navigateur ont confirmé que les pénalités étaient calculées avec la bonne date.
