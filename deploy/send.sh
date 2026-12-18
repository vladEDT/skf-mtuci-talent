#!/usr/bin/env bash
set -euo pipefail
umask 077
tmp=$(mktemp -d)
trap 'rm -f "$tmp/key" "$tmp/hosts"; rmdir "$tmp"' EXIT
printf '%s\n' "$DEPLOY_KEY" > "$tmp/key"
printf '%s\n' "$DEPLOY_KNOWN_HOSTS" > "$tmp/hosts"
unset DEPLOY_KEY DEPLOY_KNOWN_HOSTS
remote() {
    ssh -o BatchMode=yes -o StrictHostKeyChecking=yes -o UserKnownHostsFile="$tmp/hosts" \
        -o IdentitiesOnly=yes -i "$tmp/key" -p "${DEPLOY_PORT:-22}" "$DEPLOY_USER@$DEPLOY_HOST" "$@"
}
path="talent/releases/$GITHUB_SHA-$GITHUB_RUN_ID-$GITHUB_RUN_ATTEMPT"
tar czf - deploy/Makefile deploy/*.sh frontend/compose.prod.yaml backend/compose.prod.yaml images.env |
    remote "umask 077 && test -s talent/.env && mkdir -p $path && tar -xzf - -C $path"
printf '%s' "$GH_TOKEN" | remote "bash $path/deploy/release.sh '$GITHUB_ACTOR'"
