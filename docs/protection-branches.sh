#!/usr/bin/env bash
# Protection des branches main et develop de ScolaGest (groupe 2).
# A lancer par le PROPRIETAIRE du depot (droits admin requis), avec GitHub CLI connecte :
#   bash docs/protection-branches.sh
# Les "status checks" obligatoires seront ajoutes par le groupe 5 quand la CI existera.
set -euo pipefail

REPO="Skyl-Arch/ScolaGest"

proteger() {
  local branche="$1" approbations="$2"
  gh api -X PUT "repos/${REPO}/branches/${branche}/protection" \
    -H "Accept: application/vnd.github+json" \
    --input - <<EOF
{
  "required_status_checks": null,
  "enforce_admins": false,
  "required_pull_request_reviews": {
    "required_approving_review_count": ${approbations},
    "dismiss_stale_reviews": true
  },
  "restrictions": null,
  "allow_force_pushes": false,
  "allow_deletions": false
}
EOF
  echo "Branche ${branche} protegee (${approbations} approbation(s) requise(s))."
}

proteger main 1
proteger develop 0

# develop devient la branche par defaut : les Pull Requests la visent automatiquement.
gh api -X PATCH "repos/${REPO}" -f default_branch=develop >/dev/null
echo "Branche par defaut : develop."
