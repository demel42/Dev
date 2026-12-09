#!/bin/bash
# Spiegelt die Symcon-Scripts (*.ips.php und Ablaufpläne *.ips.json direkt im Scripts-Ordner, dazu __autoload.php) nach
# ~/Dev/symcon-scripts/<hostname>/ und committet Änderungen.
#
#   symcon-scripts-sync.sh [Commit-Message]
#
# Ohne Änderungen wird nichts committet. Gelöschte Scripts verschwinden
# auch im Spiegel (bleiben in der Git-Historie). Kein Push.

set -euo pipefail

SRC=/var/lib/symcon/scripts
REPO=/home/claude/Dev
DST="$REPO/symcon-scripts/$(hostname)"
MSG="${1:-Scripts $(hostname): Stand $(date '+%d.%m.%Y %H:%M')}"

mkdir -p "$DST"

# nur *.ips.php und *.ips.json der obersten Ebene (+ __autoload.php als Einstieg), Rechte/Besitzer nicht übernehmen
rsync -rt --delete --no-perms --no-owner --no-group --chmod=F644 \
    --include='*.ips.php' --include='*.ips.json' --include='__autoload.php' --exclude='*' \
    "$SRC/" "$DST/"

cd "$REPO"
git add -A -- "symcon-scripts/$(hostname)"
if git diff --cached --quiet -- "symcon-scripts/$(hostname)"; then
    echo "keine Änderungen"
    exit 0
fi
git diff --cached --stat -- "symcon-scripts/$(hostname)" | tail -1
git -c user.name='Ch. Damsky' -c user.email='demel42@web.de' \
    commit -q -m "$MSG" -- "symcon-scripts/$(hostname)"
git log --oneline -1
