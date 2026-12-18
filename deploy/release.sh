#!/usr/bin/env bash
set -euo pipefail
# shellcheck source=deploy/compose.sh
source "$(dirname "$0")/compose.sh"
exec 9>"$root/deploy.lock"
flock -w 120 9
docker network inspect talent-edge >/dev/null 2>&1 || docker network create talent-edge
domain=$(read_domain)
previous=
if [[ -L $root/current ]]; then
    previous=$(readlink -f "$root/current")
fi

if [[ ${1:-} == rollback ]]; then
    [[ -L $root/previous ]]
    target=$(readlink -f "$root/previous")
    release=$target
else
    # Short-lived, read-only GitHub token arrives on stdin, never in the release.
    export DOCKER_CONFIG
    DOCKER_CONFIG=$(mktemp -d)
    trap 'rm -f "$DOCKER_CONFIG/config.json"; rmdir "$DOCKER_CONFIG"' EXIT
    docker login ghcr.io -u "${1:?GitHub actor}" --password-stdin
    backend pull
    frontend pull
    if [[ -n $previous ]]; then
        bash "$previous/deploy/backup.sh"
    fi
    backend up -d --wait --wait-timeout 120 db redis
    backend run --rm --no-deps app php artisan migrate --force
fi

activate() {
    backend up -d --wait --wait-timeout 120 || return 1
    frontend up -d --wait --wait-timeout 60 || return 1
    bash "$release/deploy/check.sh" "$domain"
}
if ! activate; then
    if [[ -n $previous && $release != "$previous" ]]; then
        echo "Restoring previous application images" >&2
        release=$previous
        activate
    fi
    exit 1
fi
if [[ -n $previous && $previous != "$release" ]]; then
    ln -sfn "$previous" "$root/previous"
fi
install -m 600 "$release/deploy/Makefile" "$root/Makefile.next"
mv -f "$root/Makefile.next" "$root/Makefile"
ln -sfn "$release" "$root/current.next"
mv -Tf "$root/current.next" "$root/current"

# Remove only this application's old tags. Keep both rollback targets locally.
for manifest in "$root"/releases/*/images.env; do
    [[ $manifest != "$release/images.env" && $manifest != "$previous/images.env" ]] || continue
    while IFS='=' read -r name image; do
        [[ $name == BACKEND_IMAGE || $name == FRONTEND_IMAGE ]] || continue
        [[ $image =~ ^ghcr.io/[a-z0-9_.-]+/[a-z0-9_.-]+/(backend|frontend):[a-f0-9]{40}-[0-9]+-[0-9]+$ ]] || continue
        if docker image inspect "$image" >/dev/null 2>&1; then
            docker image rm "$image" || echo "Image still in use: $image" >&2
        fi
    done < "$manifest"
done
