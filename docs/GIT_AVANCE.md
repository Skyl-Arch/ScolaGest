# Aide-mémoire Git avancé

Fiche du groupe 4. Le déroulé des manipulations faites sur ScolaGest est dans [`THEME4_EXERCICE_PRATIQUE.md`](THEME4_EXERCICE_PRATIQUE.md).

## 1. Résoudre un conflit

Un conflit arrive quand deux branches modifient les mêmes lignes. Git s'arrête et demande de choisir.

1. `git status` : voir les fichiers en conflit.
2. Ouvrir le fichier, garder le bon contenu et effacer les marqueurs (`<<<<<<<`, `=======`, `>>>>>>>`).
3. `git add <fichier>`, puis `git commit`.
4. Vérifier : `git diff HEAD~1`, `git log --oneline --graph` et `php artisan test`.

Pour tout annuler avant le commit : `git merge --abort`.

## 2. Merge ou rebase

| | Merge | Rebase |
|---|---|---|
| Historique | Conservé, avec un commit de fusion si les branches ont divergé | Réécrit en ligne droite |
| Identifiants des commits | Inchangés | Nouveaux pour les commits rejoués |
| Sur une branche partagée | Oui | Non |
| Usage | Intégrer une fonctionnalité dans `develop` | Nettoyer sa branche locale avant de l'envoyer |

**Le risque :** si on réécrit une branche que d'autres ont déjà récupérée, leur historique ne correspond plus à celui de GitHub. Un `git push --force` peut alors effacer leurs commits.

## 3. Rebase interactif

`git rebase -i HEAD~3` ouvre la liste des 3 derniers commits, le plus ancien en haut. On change le mot devant chaque commit :

| Mot | Effet |
|---|---|
| `pick` | Garde le commit |
| `reword` | Garde le commit et change son message |
| `squash` | Réunit avec le commit du dessus, en combinant les messages |
| `fixup` | Réunit avec le commit du dessus, sans garder son message |
| `drop` | Supprime le commit |

En cas de conflit : corriger, `git add`, puis `git rebase --continue`. Pour annuler : `git rebase --abort`.

## 4. Stash

Le stash met de côté un travail non terminé, par exemple pour changer de branche en urgence.

| Commande | Effet |
|---|---|
| `git stash push -m "message"` | Met de côté les fichiers suivis modifiés |
| `git stash push -u` | Ajoute aussi les nouveaux fichiers |
| `git stash list` | Affiche les stashs |
| `git stash pop` | Restaure le dernier stash et le retire de la liste |
| `git stash apply` | Restaure le dernier stash et le garde dans la liste |

Un stash reste sur le poste : il n'est pas envoyé par `git push`.

## 5. Cherry-pick

`git cherry-pick <commit>` copie un seul commit sur la branche courante. La copie reçoit un nouvel identifiant.

Cas d'usage : reprendre une correction sans fusionner toute la branche où elle se trouve. Pour annuler en cas de conflit : `git cherry-pick --abort`.

## 6. Tags et SemVer

| Type | Commande | Contenu |
|---|---|---|
| Tag léger | `git tag essai` | Un simple nom posé sur un commit |
| Tag annoté | `git tag -a v0.1.0 -m "Première version"` | Un nom, un auteur, une date et un message |

Pour une version, on utilise un tag annoté. `git push` seul n'envoie pas les tags : il faut `git push origin v0.1.0`.

Versionnement sémantique, `MAJOR.MINOR.PATCH` :

| Partie | On l'augmente quand | Exemple |
|---|---|---|
| MAJOR | on casse la compatibilité | 1.4.2 → 2.0.0 |
| MINOR | on ajoute une fonction compatible | 1.4.2 → 1.5.0 |
| PATCH | on corrige un bug | 1.4.2 → 1.4.3 |

Dans `v0.1.0-demo`, le suffixe `-demo` indique une préversion, qui passe avant `v0.1.0`.

## 7. Hooks

Un hook est un script que Git lance tout seul. S'il échoue, Git arrête l'opération.

| Hook | Moment | Exemple d'usage |
|---|---|---|
| `pre-commit` | Avant la création du commit | Refuser un `.env`, vérifier le style |
| `pre-push` | Avant l'envoi | Lancer les tests |

Le dépôt contient un exemple, `.githooks/pre-commit`. Il refuse un fichier `.env` et les marqueurs de conflit oubliés. Chaque personne l'active une fois dans son clone :

```bash
git config core.hooksPath .githooks
```

Un hook local se contourne avec `git commit --no-verify`. Il ne remplace donc pas la CI du groupe 5.

## 8. `.gitattributes`

Ce fichier donne des règles à Git selon le type de fichier. Dans ScolaGest :

- `* text=auto eol=lf` : mêmes fins de ligne pour tous, sous Windows comme sous Linux ;
- `*.php diff=php` : différences plus lisibles pour le PHP ;
- `/.github export-ignore` : dossier exclu des archives créées avec `git archive`.
