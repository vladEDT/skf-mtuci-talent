#!/usr/bin/env bash
set -euo pipefail
# shellcheck source=deploy/compose.sh
source "$(dirname "$0")/compose.sh"
keep=$(sed -n 's/^BACKUP_KEEP=//p' "$root/.env")
keep=${keep:-7}
[[ $keep =~ ^[1-9][0-9]{0,3}$ ]] || { echo "Invalid BACKUP_KEEP" >&2; exit 1; }
mkdir -p "$root/backups"
exec 8>"$root/backup.lock"
flock -w 120 8
dest="$root/backups/$(date -u +%Y%m%dT%H%M%S%N)"
mkdir "$dest.partial"
backend exec -T db sh -c 'pg_dump -U "$POSTGRES_USER" -d "$POSTGRES_DB" -Fc' > "$dest.partial/db.dump"
backend exec -T db pg_restore --list < "$dest.partial/db.dump" > /dev/null
backend exec -T app tar -czf - -C storage/app . > "$dest.partial/files.tar.gz"
tar -tzf "$dest.partial/files.tar.gz" > /dev/null
mv "$dest.partial" "$dest"
echo "Backup: $dest"
# Keep the latest verified pairs. Never remove unrelated directories.
copies=("$root"/backups/[0-9]*T[0-9]*)
count=0
for ((i=${#copies[@]}-1; i>=0; i--)); do
    copy=${copies[i]}
    [[ ${copy##*/} =~ ^[0-9]{8}T[0-9]{15}$ && -f $copy/db.dump && -f $copy/files.tar.gz ]] || continue
    ((++count <= keep)) && continue
    rm -- "$copy/db.dump" "$copy/files.tar.gz"
    rmdir "$copy"
done
