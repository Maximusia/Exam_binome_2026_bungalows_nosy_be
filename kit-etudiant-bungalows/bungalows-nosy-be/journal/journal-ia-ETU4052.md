# Journal d'usage de l'IA individuel

**Nom et prénom :** TSARANDRO Hasinandrasana Nelly Mariano Maximusia  
**Numéro étudiant :** ETU4052  
**Binôme avec :** D'arvisenet Anjara Yrielle (ETU4164)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 11h20 | ChatGPT – GPT-6 | Comprendre la validation des dates et les conditions d'un séjour | Modifiée | Adaptation des validations aux règles de l'énoncé et à la structure du projet | Tests des dates, du départ égal à l'arrivée et des conditions du séjour | `cf5b33f`, `6cdeb11` |
| 2 | 12h25 | ChatGPT – GPT-6 | Vérifier la capacité d'un bungalow selon le nombre d'adultes et d'enfants | Gardée et adaptée | Intégration de la vérification dans la classe prévue | Tests avec différents nombres d'occupants et comparaison à la capacité | `bd4d1fb` |
| 3 | 13h05 | ChatGPT – GPT-6 | Comprendre le calcul des tarifs selon les saisons | Modifiée | Implémentation de `coefficientSaison()` avec les périodes exactes de l'énoncé | 13 tests couvrant les périodes de haute, moyenne et basse saison | `17ddd3c` |
| 4 | 14h22 | ChatGPT – GPT-6 | Calculer le prix d'une nuit en tenant compte des saisons et des week-ends | Gardée et adaptée | Ajout de `prixNuit()` et combinaison des coefficients saisonnier et week-end | 9 tests R6 et vérification de l'arrondi | `b1ca0d3` |
| 5 | 14h36 | ChatGPT – GPT-6 | Déterminer la durée minimale d'un séjour selon les nuits concernées | Modifiée | Ajout de `nuitsMinimales()` en respectant les nuits incluses et exclues du séjour | 7 tests R7 et tests de régression R5/R6 | `67d4fd9` |
| 6 | 14h46 | ChatGPT – GPT-6 | Effectuer la relecture croisée des méthodes de disponibilité, de remise et de paiement | Modifiée | Comparaison du code de Yrielle avec l'énoncé ; signalement des éléments non intégrés dans le parcours de réservation | Lecture de `Disponibilite.php`, `Remise.php`, `Paiement.php` et tests personnels des calculs | `3f66221` |
| 7 | 15h00 | ChatGPT – GPT-6 | Calculer la pénalité d'annulation en fonction du nombre de jours avant l'arrivée | Modifiée | Implémentation de `pourcentagePenalite()`, `calculerPenalite()` et `calculerSoldes()` | 10 tests de pourcentage, tests financiers et vérifications dans le navigateur | `a4ee13e` |
| 8 | 15h30 | ChatGPT – GPT-6 | Adapter les seuils de pénalité lorsque la date d'arrivée est en haute saison | Modifiée | Doublement des seuils en haute saison en utilisant uniquement la date d'arrivée | 5 tests R14 et vérification d'une arrivée hors haute saison avec un séjour traversant une période de haute saison | `a4ee13e` |


## Bilan personnel

1. J'ai appris à décomposer les exigences de l'énoncé en règles précises avant de les coder. Les propositions de l'IA m'ont aidé à comprendre les conditions, mais j'ai dû les adapter à la structure réelle du projet.
2. Pour la tarification, j'ai compris comment combiner le coefficient saisonnier et le coefficient du week-end, puis comment vérifier les résultats avec des jeux d'essai.
3. Pour R7, j'ai compris l'importance de distinguer les nuits du séjour de la date de départ, qui n'est pas une nuit facturée.
4. Pour R13, j'ai appris à calculer une pénalité, un remboursement et un reste dû sans perdre les montants déjà versés.
5. Pour R14, j'ai compris que seule la date d'arrivée détermine si les seuils de pénalité doivent être doublés. La suite du séjour ne change pas cette décision.
6. J'ai également appris à vérifier les modifications avec des tests, à examiner les différences Git et à ne pas intégrer une modification avant d'avoir vérifié son état.

## Déclaration

- [x] Ce journal récapitule les principaux usages de l'IA ayant influencé mon travail.
- [ ] J'ai vérifié que tous les usages de l'IA ayant influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.

