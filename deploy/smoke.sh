#!/usr/bin/env bash
# Run only disposable projects, even if a local development stack is running.
set -euo pipefail
umask 077
dir=$(mktemp -d)
id="talent-test-$$"
export DOMAIN=localhost APP_KEY DB_PASSWORD
APP_KEY="base64:$(openssl rand -base64 32)"
DB_PASSWORD=$(openssl rand -hex 18)
export MAIL_USERNAME=smoke@example.test MAIL_PASSWORD=unused
export BACKEND_IMAGE="${1:?backend image}" FRONTEND_IMAGE="${2:?frontend image}"
cat > "$dir/front.yaml" <<YAML
networks:
  edge:
    name: $id
services:
  frontend:
    ports: !override
      - "127.0.0.1::443"
YAML
printf 'networks:\n  edge:\n    name: %s\n' "$id" > "$dir/back.yaml"
backend() { docker compose -p "$id-back" -f backend/compose.prod.yaml -f "$dir/back.yaml" "$@"; }
frontend() { docker compose -p "$id-front" -f frontend/compose.prod.yaml -f "$dir/front.yaml" "$@"; }
cleanup() {
    if [[ $? != 0 ]]; then
        backend logs --tail 12 app
        frontend logs --tail 12
    fi
    frontend down -v
    backend down -v
    docker network rm "$id"
    rm -f "$dir/front.yaml" "$dir/back.yaml" "$dir/ca.crt"
    rmdir "$dir"
}
docker network create "$id"
trap cleanup EXIT
backend up -d --wait db redis
backend run --rm --no-deps app php artisan migrate --force
backend up -d --wait --wait-timeout 65
backend exec -T app test -w storage/app/private
frontend up -d
port=$(frontend port frontend 443)
for _ in {1..15}; do
    if frontend exec -T frontend test -f /data/caddy/pki/authorities/local/root.crt; then break; fi
    sleep 1
done
frontend exec -T frontend cat /data/caddy/pki/authorities/local/root.crt > "$dir/ca.crt"
export CURL_CA_BUNDLE="$dir/ca.crt"
CHECK_PORT=${port##*:} bash deploy/check.sh localhost
# Verify that the edge forwards the WebSocket upgrade to Reverb.
# curl times out once the upgraded connection stays open.
upgrade=$(curl -s --http1.1 --max-time 2 --connect-to "localhost:443:127.0.0.1:${port##*:}" \
    -H 'Connection: Upgrade' -H 'Upgrade: websocket' -H 'Origin: https://localhost' \
    -H 'Sec-WebSocket-Version: 13' -H "Sec-WebSocket-Key: $(openssl rand -base64 16)" \
    -o /dev/null -w '%{http_code}' 'https://localhost/app/talent?protocol=7&client=js&version=8.6.0' || true)
[[ $upgrade == 101 ]] || { echo "Reverb upgrade failed ($upgrade)" >&2; exit 1; }
backend exec -T db pg_dump -U postgres -d talent -Fc | backend exec -T db pg_restore --list > /dev/null
backend exec -T app tar -czf - -C storage/app . | tar -tzf - > /dev/null
backend exec -T app php artisan db:seed --class=DirectorySeeder --force
redirect=$(curl -fsS --connect-to "www.localhost:443:127.0.0.1:${port##*:}" \
    -o /dev/null -w '%{redirect_url}' 'https://www.localhost/login?test=1')
[[ $redirect == 'https://localhost/login?test=1' ]]
