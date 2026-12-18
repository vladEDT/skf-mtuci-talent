#!/usr/bin/env bash
# Run once as root on a fresh Ubuntu 24.04 VPS, from the extracted deploy directory.
set -euo pipefail
cd "$(dirname "$0")"
# shellcheck disable=SC1091
source /etc/os-release
[[ $EUID = 0 && $ID = ubuntu && $VERSION_ID = 24.04 ]]
ssh-keygen -lf deploy.pub >/dev/null
apt-get update
apt-get install -y ca-certificates curl openssl cron make nano
if ! docker compose version >/dev/null 2>&1; then
    install -m 0755 -d /etc/apt/keyrings
    curl -fsSL https://download.docker.com/linux/ubuntu/gpg -o /etc/apt/keyrings/docker.asc
    chmod a+r /etc/apt/keyrings/docker.asc
    cat > /etc/apt/sources.list.d/docker.sources <<REPO
Types: deb
URIs: https://download.docker.com/linux/ubuntu
Suites: noble
Components: stable
Architectures: $(dpkg --print-architecture)
Signed-By: /etc/apt/keyrings/docker.asc
REPO
    apt-get update
    apt-get install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
fi
systemctl enable --now docker cron
id deploy >/dev/null 2>&1 || useradd -m -s /bin/bash deploy
usermod -aG docker deploy
home=$(getent passwd deploy | cut -d: -f6)
install -d -m 700 -o deploy -g deploy "$home/.ssh" "$home/talent"
install -o deploy -g deploy -m 600 Makefile "$home/talent/Makefile"
umask 077
key="restrict $(cat deploy.pub)"
grep -Fqx "$key" "$home/.ssh/authorized_keys" 2>/dev/null || echo "$key" >> "$home/.ssh/authorized_keys"
chown deploy:deploy "$home/.ssh/authorized_keys"
if [[ ! -e $home/talent/.env ]]; then
    sed -e "s|^APP_KEY=$|APP_KEY=base64:$(openssl rand -base64 32)|" \
        -e "s/^DB_PASSWORD=$/DB_PASSWORD=$(openssl rand -hex 24)/" .env.example > "$home/talent/.env"
    chown deploy:deploy "$home/talent/.env"
fi
printf '17 3 * * * deploy test ! -L %s/talent/current || make -C %s/talent backup\n' "$home" "$home" > /etc/cron.d/talent-backup
chmod 644 /etc/cron.d/talent-backup
echo "Set MAIL_PASSWORD and confirm DOMAIN and MAIL_USERNAME in $home/talent/.env"
