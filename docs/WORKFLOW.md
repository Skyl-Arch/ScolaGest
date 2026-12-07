# Workflow de branches de ScolaGest

> Mis en place par le **groupe 2** (Partie III LIG524 : gestion des branches et workflows de développement).
> Ce document est la règle commune. Tous les groupes suivants travaillent avec.

## 1. Le workflow retenu : Git Flow simplifié

On a comparé trois workflows connus avant de choisir.

| Critère | Git Flow | GitHub Flow | GitLab Flow |
|---|---|---|---|
| Branches longues | `main` + `develop` | `main` seule | `main` + branches d'environnement (`staging`, `production`) |
| Branches courtes | `feature/*`, `release/*`, `hotfix/*` | une branche par changement | `feature/*` |
| Mise en production | par version (release) | à chaque fusion dans `main` | quand on fusionne vers la branche d'environnement |
| Point fort | versions stables bien séparées du travail en cours | très simple, rapide | colle aux environnements de déploiement |
| Point faible | plus de branches à gérer | `main` doit être déployable en permanence | demande une vraie infrastructure |
| Adapté à… | projet livré par versions, plusieurs équipes | petite équipe, déploiement continu | équipe qui gère dev / staging / prod |

**Notre choix : Git Flow simplifié.** Pourquoi :

1. Six groupes se passent le même dépôt. `develop` reçoit le travail en cours, et `main` reste stable pour le groupe suivant.
2. Le groupe 4 crée des **tags de version** (SemVer). Git Flow est pensé pour livrer par versions.
3. Les groupes 5 et 6 brancheront la CI sur `develop` et `main`, puis le déploiement staging sur `main`. Les deux niveaux sont déjà en place.

On n'utilise pas `hotfix/*` en continu. Une correction urgente sur `main` passe par une branche `fix/*` créée à partir de `main`, puis fusionnée dans `main` **et** dans `develop`.

## 2. Les branches

```
main      ●───────────────────────────●──────────────►   version stable (protégée)
           \                         /
develop     ●──────●────────────────●──────────────►     intégration (protégée)
                    \              /
feature/xxx          ●────●────●──●                       une fonctionnalité
```

| Branche | Rôle | Créée depuis | Fusionnée dans | Durée de vie |
|---|---|---|---|---|
| `main` | Version stable, ce que l'on montre ou déploie | — | — | permanente |
| `develop` | Intégration des fonctionnalités terminées | `main` | `main` (via `release/*`) | permanente |
| `feature/<nom>` | Une nouvelle fonctionnalité | `develop` | `develop` | supprimée après fusion |
| `fix/<description>` | Correction d'un bug | `develop` (ou `main` si urgent) | `develop` (et `main` si urgent) | supprimée après fusion |
| `release/<x.y.z>` | Stabilisation d'une version avant `main` | `develop` | `main` + `develop` | supprimée après fusion |

## 3. Convention de nommage

- Tout en **minuscules**, mots séparés par des **tirets**, sans accents ni espaces.
- Un préfixe obligatoire : `feature/`, `fix/`, `release/`.
- Le nom dit **ce que fait** la branche, en peu de mots.

| ✅ Correct | ❌ À éviter |
|---|---|
| `feature/gestion-etudiants` | `Feature/GestionEtudiants` |
| `feature/saisie-notes` | `notes` |
| `fix/affichage-matricule` | `fix/correction` |
| `release/0.2.0` | `version2` |

**Messages de commit :** un verbe d'action au présent et un objet clair.
Exemples : `Ajoute le modèle Student`, `Corrige l'affichage du matricule`.

## 4. Les trois types de fusion

| Type | Commande | Ce que ça donne | Quand on l'utilise ici |
|---|---|---|---|
| **Fast-forward** | `git merge --ff-only <branche>` | Le pointeur avance, pas de commit de fusion. Historique linéaire. | Petite branche de documentation, quand la cible n'a pas bougé |
| **Merge commit** | `git merge --no-ff <branche>` | Un commit de fusion à deux parents. On voit où la branche commence et où elle finit. | **Règle par défaut** : `feature/*` → `develop`, `release/*` → `main` |
| **Squash** | `git merge --squash <branche>` puis `git commit` | Tous les commits de la branche deviennent **un seul** commit. Les commits intermédiaires disparaissent de la cible. | `fix/*` avec beaucoup de petits commits brouillons |

Pourquoi `--no-ff` par défaut : on garde la trace de chaque fonctionnalité dans l'historique. Si une fonctionnalité pose problème, on peut l'annuler d'un coup avec `git revert -m 1 <commit-de-fusion>`.

## 5. Protection des branches

Sur GitHub : **Settings → Branches → Add branch ruleset** (ou *Add rule*), pour `main` et `develop` :

- ☑ **Require a pull request before merging**, avec 1 approbation pour `main`.
- ☑ **Require status checks to pass**. On l'active quand le groupe 5 aura posé la CI.
- ☑ **Block force pushes**, pour que personne ne réécrive l'historique partagé.
- ☑ **Restrict deletions**, pour que personne ne supprime `main` ou `develop`.

Seul le propriétaire du dépôt (ou un administrateur) peut poser ces règles. La commande équivalente est dans [`docs/protection-branches.sh`](protection-branches.sh).

## 6. Cycle de travail d'un membre

```bash
git switch develop
git pull origin develop                      # partir d'un develop à jour
git switch -c feature/ma-fonctionnalite      # créer sa branche
# ... modifier, puis :
git add .
git commit -m "Ajoute ..."
git push -u origin feature/ma-fonctionnalite # publier la branche
# ouvrir une Pull Request vers develop (groupe 3)
# après fusion :
git switch develop
git pull
git branch -d feature/ma-fonctionnalite          # supprimer en local
git push origin --delete feature/ma-fonctionnalite   # supprimer sur GitHub
```

## 7. Commandes de gestion des branches

| But | Commande |
|---|---|
| Lister les branches locales / toutes | `git branch` / `git branch -a` |
| Créer une branche sans y aller | `git branch feature/x` |
| Créer et basculer | `git switch -c feature/x` |
| Basculer | `git switch develop` |
| Renommer une branche locale | `git branch -m ancien-nom nouveau-nom` |
| Renommer sur GitHub | `git push origin -u nouveau-nom` puis `git push origin --delete ancien-nom` |
| Supprimer (fusionnée) / forcer | `git branch -d x` / `git branch -D x` |
| Récupérer les branches distantes | `git fetch --prune` |
| Publier une branche | `git push -u origin feature/x` |
| Voir le graphe | `git log --oneline --graph --all` |
