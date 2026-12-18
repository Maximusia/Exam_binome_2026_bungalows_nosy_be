# Journal d'usage de l'IA individuel

**Nom et prénom :** D'ARVISENET Anjara Yrielle
**Numéro étudiant :** ETU4164
**Binôme avec :** TSARANDRO Hasinandrasana Nelly Mariano Maximusia (ETU4052)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | 14h20 | Assistant IA (DeepSeek) | Calcul des remises sans cumul (R8–R10) | Gardée | Ajout du test d'égalité → longue durée retenue ; `LOWER(TRIM(email))` pour R9 | Exemples C, D, D2, E ; Faly=5, Rakoto=2, inconnu=0, Faly MAJ/espaces=5 | `3b4e808` |
| 2 | 16h50 | Assistant IA (DeepSeek) | Résolution du conflit de cherry-pick sur `public/index.php` | Modifiée | Conservation de la version (toutes les routes) et suppression des marqueurs | `php -l public/index.php` OK ; test formulaire OK | `7a2e272` |


## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : L'IA avait proposé `<=` pour le chevauchement ; je l'ai repéré avec le tableau fait à la main avant de coder (le cas 10→14 et 14→16 devait donner « pas de chevauchement »).
2. Une chose comprise grâce à elle : Pourquoi `LOWER(TRIM(email))` est nécessaire pour identifier un client malgré les majuscules et espaces, et pourquoi `depart <= jour` compte les séjours terminés.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R10 — les remises ne se cumulent pas, on applique la plus forte ; en cas d'égalité, la longue durée est retenue. Et R15 — `BEGIN IMMEDIATE` empêche deux clients simultanés d'obtenir le même bungalow.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
