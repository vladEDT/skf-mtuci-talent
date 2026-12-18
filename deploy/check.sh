#!/usr/bin/env bash
set -euo pipefail
# Check the actual certificate, hostname, virtual host and routing on this VPS.
domain=$1
get() {
    curl -fsS --max-time 8 --connect-to "$domain:443:127.0.0.1:${CHECK_PORT:-443}" "https://$domain$1"
}
for _ in {1..20}; do
    if get /up > /dev/null && get /login | grep '__nuxt' > /dev/null &&
        get /admin/login | grep -i '<form' > /dev/null &&
        [[ $(curl -sS --max-time 8 --connect-to "$domain:443:127.0.0.1:${CHECK_PORT:-443}" -o /dev/null -w '%{http_code}' \
            -H 'Accept: application/json' "https://$domain/api/v1/auth/me") == 401 ]]; then
        exit 0
    fi
    sleep 4
done
echo "HTTPS checks failed" >&2
exit 1
