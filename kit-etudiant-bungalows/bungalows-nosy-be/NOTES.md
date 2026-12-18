# Notes du binôme

**Binôme :** TSARANDRO Hasinandrasana Nelly Mariano Maximusia (A) et D'ARVISENET Anjara Yrielle (B)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) | Disponibilté (R2) |
| 2 | Saisons, week-end, séjour minimal (R5 à R7) | Remises, taxe, acompte (R8 à R12) |
| 3 | Annulation (R13, R14) | Réservétion sure (R9, R15) |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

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
