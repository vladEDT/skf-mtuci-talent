#!/usr/bin/env bash
set -euo pipefail
# shellcheck source=deploy/compose.sh
source "$(dirname "$0")/compose.sh"
domain=$(read_domain)
backend config --quiet
frontend config --quiet
backend up -d --wait --wait-timeout 120 --no-deps --force-recreate app reverb
frontend up -d --wait --wait-timeout 60 --force-recreate frontend
bash "$release/deploy/check.sh" "$domain"
echo "HTTPS OK"
