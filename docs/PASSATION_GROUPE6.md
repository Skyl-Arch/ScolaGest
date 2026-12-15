# Fiche de passation — Groupe 6

**Thème du groupe 6 :** DevSecOps, contrôles de sécurité et déploiement sur staging.

## 1. Ce que l'on a reçu du groupe 5

- Le workflow `.github/workflows/ci.yml` avec deux jobs : `Tests PHPUnit` et `Code style (Pint)`.
- Des déclencheurs sur `push`, `pull_request` et `workflow_dispatch`, avec des droits limités à la lecture (`contents: read`).
- Les branches `main` et `develop` protégées (Pull Request obligatoire, force push et suppression interdits).
- Un point ouvert : les vérifications de la CI ne sont pas encore obligatoires avant une fusion.

## 2. Ce que l'on a ajouté

| Élément | Détail |
|---|---|
| Job `Analyse statique (PHPStan)` | Larastan (PHPStan adapté à Laravel), niveau 5, sur `app`, `routes` et `database`. Configuration dans `phpstan.neon`. |
| Job `Audit des dépendances` | `composer audit --locked` lit `composer.lock` et échoue dès qu'une faille connue touche une version verrouillée. `npm audit --audit-level=high` lit `package-lock.json`. |
| `package-lock.json` | Ajouté pour que `npm audit` sache quelles versions exactes sont utilisées. |
| Job `Scan Trivy (failles et secrets)` | Trivy analyse le dépôt (`scan-type: fs`) : failles des dépendances et secrets oubliés dans le code. Bloquant pour les gravités `HIGH` et `CRITICAL`. |
| Intégrité des actions | L'action Trivy est épinglée par SHA de commit, pas par tag : un tag peut être déplacé vers du code malveillant, un SHA ne peut pas changer. |
| Job `Déploiement staging` | Ne tourne qu'après un `push` sur `main`, et seulement si tous les contrôles sont verts (`needs`). Il lit le secret `STAGING_DEPLOY_HOOK` ; si le secret n'existe pas, il affiche une note et ne déploie rien. |

### Le contrôle bloquant

Au premier passage, `composer audit --locked` a trouvé 7 failles publiées début décembre 2026 dans les versions verrouillées de `laravel/framework` et `guzzlehttp/guzzle`. Le job a échoué ([exécution du 15 décembre](https://github.com/Skyl-Arch/ScolaGest/actions/runs/49619791482)), les autres contrôles sont restés verts et le déploiement a été ignoré. Tant que ces vérifications ne sont pas obligatoires (voir partie 7), GitHub signale l'échec mais n'interdit pas la fusion.

Correction :

```bash
composer update laravel/framework guzzlehttp/guzzle --with-dependencies
composer audit --locked   # plus aucune faille
composer test             # les tests passent toujours
```

## 3. Gestion des secrets

- Aucun secret n'est écrit dans le dépôt ni dans le YAML.
- Un secret se crée dans **Settings → Secrets and variables → Actions → New repository secret**, ou en ligne de commande : `gh secret set STAGING_DEPLOY_HOOK`. La valeur est demandée de façon masquée.
- Dans le workflow, il est lu avec `${{ secrets.NOM }}` et passé par une variable d'environnement. GitHub remplace sa valeur par `***` dans les logs.
- Seul le propriétaire du dépôt (ou un administrateur) peut créer des secrets.
- Si un secret est commité par erreur : le considérer comme compromis, le révoquer, en créer un nouveau. Supprimer le fichier ne suffit pas, il reste dans l'historique.

## 4. Déploiement staging

Le job est prêt mais **aucun environnement de staging réel n'est branché** pour l'instant. Pour l'activer :

1. Créer un service sur une plateforme qui fournit un *deploy hook* (Render, Railway, Coolify…).
2. Copier l'URL du hook dans le secret `STAGING_DEPLOY_HOOK`.
3. Fusionner `develop` dans `main` : la CI tourne, puis le déploiement part si tout est vert.

Vérifications à faire après un déploiement :

- la page d'accueil et `/etudiants` répondent (code 200) ;
- les migrations sont passées (`php artisan migrate --force` sur le serveur) ;
- `APP_ENV=staging` et `APP_DEBUG=false` sur le serveur ;
- les logs de l'application ne montrent pas d'erreur.

Environnements : **dev** (poste du développeur), **staging** (copie de la production pour valider), **production** (utilisateurs réels). Une notification Slack ou e-mail peut être ajoutée en fin de job avec un secret de webhook, sur le même principe.

## 5. Comparaison avec GitLab CI/CD

Le même pipeline sous GitLab s'écrit dans un fichier `.gitlab-ci.yml` à la racine du dépôt :

```yaml
stages: [test, securite, deploiement]

tests:
  stage: test
  image: php:8.3
  script:
    - composer install
    - php artisan test

audit:
  stage: securite
  image: composer:2
  script:
    - composer audit --locked

deploy_staging:
  stage: deploiement
  script:
    - curl -fsS -X POST "$STAGING_DEPLOY_HOOK"
  environment: staging
  only: [main]
```

| GitHub Actions | GitLab CI/CD |
|---|---|
| `.github/workflows/*.yml` | `.gitlab-ci.yml` |
| job + `needs` | `stages` + jobs |
| `runs-on` | `image` (Docker) |
| Secrets du dépôt | Variables CI/CD masquées |

## 6. Commandes utiles

| But | Commande |
|---|---|
| Analyse statique | `vendor/bin/phpstan analyse` |
| Audit Composer | `composer audit --locked` |
| Audit npm | `npm audit --audit-level=high` |
| Scan Trivy en local | `trivy fs --scanners vuln,secret .` |
| Créer un secret | `gh secret set STAGING_DEPLOY_HOOK` |

## 7. Ce qui reste à faire

- Rendre obligatoires toutes les vérifications de la CI sur `main` et `develop` (Settings → Rules → Rulesets → *Require status checks to pass*). Seul le propriétaire du dépôt peut le faire.
- Brancher un vrai environnement de staging et créer le secret `STAGING_DEPLOY_HOOK`.
- Monter progressivement le niveau de PHPStan (6, puis 8).
