#!/bin/bash
#
# PHPStan für ein Symcon-Modul (Verzeichnis mit library.json), z. B. eine Kopie im Scratchpad.
#   phpstan-module.sh <modulverzeichnis> [level]
#
# - Symcon-Stubs (IPSModule, IPSModuleStrict, IPS_*, Konstanten): ~/.local/share/phpstan/SymconStubs
# - CommonStubs wird wie in libs/common.php per Namespace eingebettet: hier als echte Datei nachgebildet,
#   damit PHPStan den Trait <Namespace>\StubsCommonLib findet
# - analysiert werden */module.php und libs/*.php (ohne libs/common.php und libs/CommonStubs)

set -euo pipefail

dir=$(cd "${1:?Modulverzeichnis fehlt}" && pwd)
level=${2:-3}
base=~/.local/share/phpstan
tmp=$(mktemp -d)
trap 'rm -rf "$tmp"' EXIT

ns=$(grep -o -E 'namespace [A-Za-z0-9_]+' "$dir/libs/common.php" | head -1 | cut -d' ' -f2)
{
	echo '<?php'
	echo 'declare(strict_types=1);'
	echo "namespace $ns {"
	echo '?>'
	sed -e 's/declare(strict_types=1);//' "$dir/libs/CommonStubs/common.php"
	echo ''
	echo '}'
} >"$tmp/commonstubs-ns.php"

files=$(ls "$dir"/*/module.php; ls "$dir"/libs/*.php 2>/dev/null | grep -v '/libs/common.php$' || true)

cat >"$tmp/phpstan.neon" <<EOF
parameters:
	level: $level
	bootstrapFiles:
		- $base/SymconStubs/autoload.php
	scanFiles:
		- $tmp/commonstubs-ns.php
	reportUnmatchedIgnoredErrors: false
	ignoreErrors:
		# Module binden libs/common.php per require_once ein (eval) – Pfad ist zur Laufzeit gültig
		- '#Path in require_once\(\) .* is not a file or it does not exist#'
		# Formular-/Prüffunktionen werden über den CommonStubs-Trait aufgerufen, den PHPStan dafür nicht auswertet
		- identifier: method.unused
EOF

php=$(command -v php8.5 || command -v php)
"$php" -d memory_limit=1G "$base/phpstan.phar" analyse --no-progress --error-format=raw -c "$tmp/phpstan.neon" $files
