# Thème 4 — Git avancé : exercice pratique

**Réalisé par :** MIKE KILLIAN BELINGA (groupe 4). Exercice pratique personnel.
**Branche :** `feature/theme4-git-avance`, créée depuis `develop` après le travail du groupe 3.

## 1. Le conflit

Deux branches changent la même ligne de `resources/views/students/index.blade.php`.

| Branche | Titre de la page |
|---|---|
| `develop` (départ) | Liste des étudiants |
| `feature/titre-a` | Étudiants inscrits |
| `feature/git-avance` | Étudiants de ScolaGest |

`git merge feature/titre-a` s'arrête avec `CONFLICT`. Git ne peut pas choisir à notre place.
On garde une phrase qui réunit les deux : **Étudiants inscrits à ScolaGest**.
Puis on efface les marqueurs `<<<<<<<`, `=======`, `>>>>>>>`, et on fait `git add` et `git commit`.

## 2. Les autres manipulations

| Commande | Ce qu'on a fait |
|---|---|
| `git stash` / `git stash pop` | Le titre de l'onglet a été mis de côté, puis repris |
| `git cherry-pick` | Un seul commit de `feature/essais` a été copié (la légende du tableau). Le commit « Essai à ne pas garder » est resté dehors |
| `git rebase -i HEAD~3` | 3 commits locaux, dont 2 « wip », sont devenus un seul |
| `git tag -a` | Tag annoté `v0.1.0-demo`, poussé sur le dépôt |

## 3. À retenir

- **Merge ou rebase :** merge garde l'historique tel quel. Rebase le réécrit, donc jamais sur une branche partagée.
- **SemVer :** MAJOR (casse l'existant), MINOR (nouvelle fonction), PATCH (correction).
- **Hooks :** scripts lancés par Git. `pre-commit` avant un commit, `pre-push` avant un envoi.
- **`.gitattributes` :** règles par type de fichier. Ici, `eol=lf` donne les mêmes fins de ligne à tout le monde.

## 4. Limites

- Les tests PHP n'ont pas été lancés : PHP n'est pas installé sur ce poste.
- La version officielle `v0.1.0` se pose sur `main`, quand `develop` y sera fusionnée.
