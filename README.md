# ScolaGest

ScolaGest est une application de gestion scolaire écrite avec Laravel. Pour le moment, elle affiche la liste des étudiants enregistrés en base avec leur date de naissance. Les notes, les bulletins et la gestion des comptes viendront plus tard.

Le dépôt sert de support à la partie III du cours LIG524 (Git avancé, collaboration et CI/CD).

## Historique des groupes

| Groupe | Thème | Statut |
|---|---|---|
| 1 | Dépôt et fondamentaux Git/GitHub | Fait |
| 2 | Branches et workflows de développement | Fait |
| 3 | Collaboration GitHub : Issues, PR et revue de code | Fait |
| 4 | Git avancé : conflits, rebase, stash, cherry-pick et tags | Fait |
| 5 | Pipeline CI/CD avec GitHub Actions | Fait |
| 6 | DevSecOps : contrôles de sécurité et staging | Fait |

## Prérequis

- PHP 8.3 ou supérieur
- Composer
- Node.js et npm

## Installation

```bash
git clone https://github.com/Skyl-Arch/ScolaGest.git
cd ScolaGest
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
```

Pour lancer le projet en local :

```bash
php artisan serve
npm run dev
```

L'application est disponible sur http://localhost:8000. La liste des étudiants se trouve sur `/etudiants`.

## Tests

Les tests utilisent PHPUnit :

```bash
php artisan test
```

La page des étudiants est couverte par `tests/Feature/StudentListTest.php`.

## Intégration continue et sécurité

Le workflow `.github/workflows/ci.yml` tourne à chaque `push` et à chaque Pull Request :

| Job | Rôle | Groupe |
|---|---|---|
| Tests PHPUnit | Lance les tests | 5 |
| Code style (Pint) | Vérifie le style du code | 5 |
| Analyse statique (PHPStan) | Cherche les erreurs sans exécuter le code | 6 |
| Audit des dépendances | `composer audit --locked` et `npm audit` | 6 |
| Scan Trivy (failles et secrets) | Failles des dépendances et secrets oubliés | 6 |
| Image Docker de staging | Construit l'image et vérifie que l'application répond | 6 |
| Déploiement staging | Après un push sur `main`, si tout est vert | 6 |

Détails et passation : [`docs/PASSATION_GROUPE5.md`](docs/PASSATION_GROUPE5.md), [`docs/PASSATION_GROUPE6.md`](docs/PASSATION_GROUPE6.md).

## Organisation du code

- `app/Models/Student.php` : le modèle des étudiants
- `app/Http/Controllers/StudentController.php` : le contrôleur de la page `/etudiants`
- `database/migrations` : les tables `students`, `users`, `cache` et `jobs`
- `resources/views/students/index.blade.php` : l'affichage de la liste
- `routes/web.php` : les routes de l'application

## Organisation des branches (groupe 2)

Le dépôt suit un **Git Flow simplifié**. Détails, comparaison des workflows et commandes : [`docs/WORKFLOW.md`](docs/WORKFLOW.md).

| Branche | Rôle |
|---|---|
| `main` | Version stable |
| `develop` | Intégration des fonctionnalités |
| `feature/<nom>` | Une fonctionnalité, créée depuis `develop` |
| `fix/<description>` | Une correction |
| `release/<x.y.z>` | Préparation d'une version avant `main` |

Pour contribuer : partir de `develop`, créer `feature/...`, puis ouvrir une Pull Request vers `develop`.

`main` et `develop` sont protégées : suppression et force push interdits, Pull Request obligatoire. Seul le propriétaire du dépôt peut modifier ces règles (Settings → Rules → Rulesets).

## Règles du dépôt

- Ne jamais committer de secret (mot de passe, clé API, `.env`).
- Ne pas réécrire l'historique d'une branche partagée.
- Passer par des Pull Requests pour la branche principale lorsque c'est possible.
