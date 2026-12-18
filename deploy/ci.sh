#!/usr/bin/env bash
set -euo pipefail
export APP_KEY
APP_KEY="base64:$(openssl rand -base64 32)"
docker build --target test -t talent-api-test backend
docker build --target test -t talent-web-test frontend
make test BACKEND_EXEC='docker run --rm -e APP_KEY talent-api-test' \
          FRONTEND_EXEC='docker run --rm talent-web-test'
docker build --target production -t "$BACKEND_IMAGE" backend
docker build --target production -t "$FRONTEND_IMAGE" frontend
bash deploy/smoke.sh "$BACKEND_IMAGE" "$FRONTEND_IMAGE"
