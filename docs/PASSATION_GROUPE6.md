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
| Job `Image Docker de staging` | Construit l'image (`Dockerfile`), la démarre et vérifie que `/up`, `/` et `/etudiants` répondent. Un échec bloque le déploiement. |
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
- Un collaborateur du dépôt peut créer un secret. Les règles de protection des branches, elles, restent réservées au propriétaire.
- Si un secret est commité par erreur : le considérer comme compromis, le révoquer, en créer un nouveau. Supprimer le fichier ne suffit pas, il reste dans l'historique.

## 4. Déploiement staging

L'application est livrée dans une image Docker (`Dockerfile`, PHP 8.3 et Apache). Le fichier `render.yaml` décrit le service pour la plateforme Render.

**Aucun serveur réel n'est branché pour l'instant.** Pour l'activer :

1. Sur Render, créer un *Blueprint* (ou un *Web Service* Docker) à partir du dépôt, branche `main`.
2. Dans les réglages du service, copier l'URL du *Deploy Hook*.
3. La coller dans le secret GitHub `STAGING_DEPLOY_HOOK`. Cette URL suffit pour déployer : elle ne doit jamais être commitée.
4. Relancer le job `Déploiement staging` de la dernière exécution sur `main`, ou attendre la prochaine fusion dans `main`.

La base du staging est une base SQLite recréée à chaque déploiement : elle ne contient aucune donnée réelle.

Vérifications à faire après un déploiement :

- la page d'accueil et `/etudiants` répondent (code 200) ;
- les migrations sont passées (elles sont lancées au démarrage du conteneur) ;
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
- Créer le service sur la plateforme et le secret `STAGING_DEPLOY_HOOK` (voir partie 4).
- Monter progressivement le niveau de PHPStan (6, puis 8).
