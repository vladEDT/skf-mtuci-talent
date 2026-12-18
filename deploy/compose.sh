#!/usr/bin/env bash
# Keep the release and the server's credentials separate.
set -euo pipefail
umask 077
release=$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd -P)
root=$(cd "$release/../.." && pwd -P)
read_domain() {
    local domain
    domain=$(sed -n 's/^DOMAIN=//p' "$root/.env")
    [[ $domain =~ ^[a-z0-9][a-z0-9.-]+$ ]] || { echo "Invalid DOMAIN" >&2; return 1; }
    printf '%s' "$domain"
}
compose() {
    local service=$1
    shift
    docker compose --env-file "$root/.env" --env-file "$release/images.env" \
        -f "$release/$service/compose.prod.yaml" "$@"
}
backend() { compose backend "$@"; }
frontend() { compose frontend "$@"; }

if [[ ${BASH_SOURCE[0]} == "$0" ]]; then
    case "${1:-}" in
        backend|frontend) compose "$@" ;;
        *) echo "Use backend or frontend followed by compose arguments" >&2; exit 2 ;;
    esac
fi
