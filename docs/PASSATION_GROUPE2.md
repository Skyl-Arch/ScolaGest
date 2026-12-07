# Fiche de passation — Groupe 2 → Groupe 3

**Thème du groupe 2 :** gestion des branches et workflows de développement.

## 1. Ce que l'on a reçu du groupe 1
- Le dépôt `Skyl-Arch/ScolaGest` avec un squelette Laravel 13 (PHP 8.3).
- Un `README.md`, un `.gitignore` et un `.gitattributes`.
- Une seule branche, `main`, avec 2 commits.

## 2. Ce que l'on a fait
| Élément | Détail |
|---|---|
| Workflow choisi | **Git Flow simplifié**. On le justifie et on le compare à GitHub Flow et GitLab Flow dans `docs/WORKFLOW.md` |
| Branches permanentes | `main` (stable) et `develop` (intégration) |
| Convention de nommage | `feature/<nom>`, `fix/<description>`, `release/<x.y.z>`, en minuscules avec des tirets |
| Fonctionnalité démontrée | `feature/gestion-etudiants` : modèle `Student`, migration, factory, page `/etudiants` et 2 tests |
| Fusions démontrées | **fast-forward** (`feature/convention-branches` → `develop`), **merge commit** `--no-ff` (`feature/gestion-etudiants` → `develop`). Le **squash** est montré en direct pendant la séance |
| `main` | **Non modifiée.** Elle reste exactement comme le groupe 1 l'a laissée. Tout le travail du groupe 2 est sur `develop`. Il passera dans `main` par une Pull Request (groupe 3) puis une version taguée (groupe 4) |
| Protection des branches | Les règles sont décrites dans `docs/WORKFLOW.md` §5 et le script est `docs/protection-branches.sh`. Le propriétaire du dépôt doit le lancer, car il faut les droits admin |
| README | Section « Organisation des branches » ajoutée, groupe 2 marqué « Fait » |

## 3. Fichiers ajoutés ou modifiés
```
README.md
docs/WORKFLOW.md
docs/protection-branches.sh
docs/PASSATION_GROUPE2.md
app/Models/Student.php
app/Http/Controllers/StudentController.php
database/migrations/2026_12_07_000000_create_students_table.php
database/factories/StudentFactory.php
resources/views/students/index.blade.php
routes/web.php
tests/Feature/StudentListTest.php
```

## 4. Comment récupérer le travail
```bash
git clone https://github.com/Skyl-Arch/ScolaGest.git
cd ScolaGest
git fetch --all
git switch develop
git log --oneline --graph --all
```

## 5. Ce qui reste à faire pour le groupe 3
- Travailler **depuis `develop`** : une branche `feature/*` ou `fix/*` par Issue.
- Ouvrir les Pull Requests **vers `develop`**, pas vers `main`.
- Idées d'Issues réalistes :
  - ajouter la date de naissance d'un étudiant ;
  - ajouter un formulaire pour créer un étudiant ;
  - afficher le nombre d'étudiants sur la page `/etudiants`.
- Si la protection n'est pas encore active, demander au propriétaire de lancer `docs/protection-branches.sh`.

## 6. Problèmes connus
- Les tests n'ont pas été lancés sur la machine qui a préparé les commits, car PHP n'y était pas installé. Il faut lancer `composer install` puis `php artisan test` une fois avant la démonstration. Le groupe 5 automatisera ces tests avec la CI.
- Les « status checks » obligatoires ne sont pas encore exigés. Le groupe 5 les ajoutera quand le workflow GitHub Actions existera.
