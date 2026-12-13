# Fiche de passation — Groupe 5 → Groupe 6

**Thème du groupe 5 :** intégration continue avec GitHub Actions.

## 1. Ce que l'on a reçu du groupe 4

- La branche `feature/theme4-git-avance`, avec la page `/etudiants`, sa migration `date_naissance` et ses tests (`StudentListTest`).
- Le workflow de branches du groupe 2, décrit dans `docs/WORKFLOW.md`.
- Le tag de démonstration `v0.1.0-demo`.
- Un projet Laravel (PHP ^8.3, PHPUnit ^12.5) dont les tests utilisent SQLite en mémoire.

## 2. Ce que l'on a fait

| Élément | Détail |
|---|---|
| Workflow CI | `.github/workflows/ci.yml`, déclenché sur `push`, `pull_request` et `workflow_dispatch`. Droits limités à la lecture du dépôt (`contents: read`). |
| Job `Tests PHPUnit` | PHP 8.3, `composer install`, copie de `.env.example` en `.env`, `php artisan key:generate`, puis `composer test`. Pas de service de base de données : les tests utilisent SQLite en mémoire. |
| Job `Code style (Pint)` | PHP 8.3, `composer install`, puis `vendor/bin/pint --test`. Les deux jobs tournent en parallèle. |
| Choix de l'outil de style | Laravel Pint, déjà présent dans `composer.json`. PHP_CodeSniffer n'est pas installé dans le projet. |
| Pas de Node.js | Aucun build front n'est nécessaire : la vue d'accueil n'appelle `@vite` que si `public/build/manifest.json` existe. |
| Correction du style | Pint a signalé la migration `2026_12_09_000000_add_date_naissance_to_students_table.php`. Seul le formatage a été corrigé (accolade, fin de fichier), la logique n'a pas changé. |
| Échec volontaire | Sur la branche `feature/groupe5-echec-volontaire`, `assertTrue(true)` est devenu `assertTrue(false)` dans `tests/Unit/ExampleTest.php`. |
| Blocage de fusion | Règle de protection sur `feature/groupe5-ci-github-actions` (fork), avec les vérifications `Tests PHPUnit` et `Code style (Pint)` obligatoires. Le bouton de fusion de la Pull Request n° 1 du fork est resté grisé tant que les tests échouaient. |
| Retour au vert | `git revert` du commit cassé, puis toutes les vérifications sont passées. La Pull Request a été fermée sans fusion. |

### Historique des exécutions

| Exécution | Commit | Résultat |
|---|---|---|
| CI n° 1 | `87e5d96` | `Tests PHPUnit` réussi, `Code style (Pint)` en échec (migration `date_naissance`) |
| CI n° 2 | `8996edd` | Pint en échec : il ne restait que la règle `braces_position` |
| CI n° 3 | `7cc5d60` | Les deux jobs réussis |
| CI n° 4 | `20f5bc0` | `Tests PHPUnit` en échec volontaire, Pint réussi |
| Après `git revert` | `ed67ae3` | Les deux jobs réussis |

## 3. Fichiers ajoutés ou modifiés

```
.github/workflows/ci.yml
database/migrations/2026_12_09_000000_add_date_naissance_to_students_table.php   (formatage seulement)
docs/PASSATION_GROUPE5.md
```

## 4. Comment récupérer le travail

Le travail est dans le dépôt central, sur `develop`.

```bash
git clone https://github.com/Skyl-Arch/ScolaGest.git
cd ScolaGest
git switch develop
git log --oneline -6
```

- `.github/workflows/ci.yml` : le workflow à reprendre.
- `feature/groupe5-echec-volontaire` : branche de démonstration de l'échec, présente uniquement sur le fork `BrillantLaning/ScolaGest`. Elle sert de preuve et ne doit pas être fusionnée.

Commandes utiles :

| But | Commande |
|---|---|
| Lancer les tests | `composer test` |
| Vérifier le style sans rien modifier | `vendor/bin/pint --test` |
| Corriger le style automatiquement | `vendor/bin/pint` |
| Lancer le workflow à la main | onglet Actions → CI → Run workflow |

PHP 8.3 est nécessaire pour exécuter le projet en local.

## 5. Ce qui reste à faire pour le groupe 6

- Demander au propriétaire du dépôt (groupe 1) d'activer les vérifications obligatoires `Tests PHPUnit` et `Code style (Pint)` sur `main` et `develop`, comme prévu dans `docs/WORKFLOW.md`.
- Ajouter une étape de sécurité au workflow, par exemple `composer audit --locked`, et montrer qu'un contrôle bloquant arrête le pipeline.
- Ajouter si besoin PHPStan ou PHP_CodeSniffer.
- Gérer les secrets avec GitHub Secrets, sans rien écrire dans le YAML.
- Déploiement vers un environnement de staging si une infrastructure est disponible.

## 6. Problèmes connus

- Les vérifications s'exécutent sur le dépôt central, mais elles ne sont pas encore obligatoires : rien n'empêche pour l'instant une fusion malgré un échec.
- Le workflow se lance deux fois sur une Pull Request (un `push` et un `pull_request`). Cela n'a pas de conséquence, mais on peut limiter les déclencheurs.
- GitHub affiche un avertissement sur Node.js 20 pour l'action `actions/checkout@v4`. Il ne bloque rien.
- L'échec volontaire est conservé dans l'historique de la branche `feature/groupe5-echec-volontaire` du fork, avec son `git revert`.