# ScolaGest

Application de gestion scolaire ou universitaire (étudiants, notes, bulletins, utilisateurs).
Projet support de la Partie III du cours LIG524 : Git avancé, collaboration et CI/CD.

## Technologies
- Laravel / PHP
- Composer, PHPUnit
- GitHub Actions (pipeline CI/CD)

## Installation
```bash
git clone https://github.com/Skyl-Arch/ScolaGest.git
cd ScolaGest
composer install
cp .env.example .env
php artisan key:generate
```

## Historique des groupes
| Groupe | Thème | Statut |
|---|---|---|
| 1 | Dépôt et fondamentaux Git/GitHub | Fait |
| 2 | Branches et Pull Requests | À faire |
| 3 | Gestion des conflits et historique | À faire |
| 4 | Revues de code et suivi | À faire |
| 5 | Pipeline CI/CD avec GitHub Actions | À faire |
| 6 | Contrôles qualité et sécurité | À faire |

## Règles du dépôt
- Ne jamais committer de secret (mot de passe, clé API, `.env`).
- Ne pas réécrire l'historique d'une branche partagée.
- Passer par des Pull Requests pour la branche principale lorsque c'est possible.