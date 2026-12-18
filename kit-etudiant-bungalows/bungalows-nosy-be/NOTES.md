# Notes du binôme

**Binôme :** TSARANDRO Hasinandrasana Nelly Mariano Maximusia (A) et D'ARVISENET Anjara Yrielle (B)
**Groupe / classe :**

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

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. La condition unique est: arrivee_existante < depart_demandé AND depart_existant > arrivee_demandée

2. accepter une arrivée le jour d'un départ est indispensable en hôtellerie : le client précédent libère le bungalow le matin, le suivant arrive l'après-midi

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
