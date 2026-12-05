#!/bin/bash
#
# Pflege von Version, Build und Datum eines IP-Symcon-Moduls
# (CHANGELOG.md und library.json im Modul-Root)
#
# Aufruf im Modulverzeichnis (oder einem Unterverzeichnis davon):
#   module-version.sh <kommando> [argument]
#

set -euo pipefail

PROG=$(basename "$0")

PH_VERSION='x.y'
PH_DATE='TT.MM.JJJJ hh:mm'

LIB=library.json
CHG=CHANGELOG.md

RE_VERSION='[0-9]+\.[0-9]+(\.[0-9]+)?'
RE_DATE='[0-9]{2}\.[0-9]{2}\.[0-9]{4} [0-9]{2}:[0-9]{2}'

usage() {
	cat <<EOF
Aufruf: $PROG <kommando> [argument]

Kommandos:
  show                     aktuellen Stand anzeigen (library.json, oberster CHANGELOG-Eintrag)
  new                      neuen Eintrag "- $PH_VERSION @ $PH_DATE" oben im CHANGELOG.md anlegen
  major                    Major erhöhen (1.2.3 -> 2.0)
  minor                    Minor erhöhen (1.2.3 -> 1.3)
  patch                    Patchlevel erhöhen (1.2 -> 1.2.1, 1.2.1 -> 1.2.2)
  version <x.y[.z]>        Version explizit setzen (z. B. zur Korrektur)
  build                    Build-Nummer in library.json um 1 erhöhen
  build-init               Build-Nummer einmalig auf Anzahl der Commits + 1 setzen
                           (Umstellung auf fortlaufende Build-Nummern)
  date                     Datum in library.json und im obersten CHANGELOG-Eintrag auf jetzt setzen

major/minor/patch gehen von der Version in library.json aus und setzen die neue
Version in library.json und im obersten CHANGELOG-Eintrag. Dieser Eintrag muss noch
den Platzhalter "$PH_VERSION" enthalten (vorher "$PROG new").
EOF
}

die() {
	echo "$PROG: $*" >&2
	exit 1
}

# --- library.json ------------------------------------------------------------
#
# library.json wird zeilenweise bearbeitet, damit Formatierung (Tabs/Spaces) und
# Reihenfolge erhalten bleiben. Berücksichtigt werden nur Schlüssel der obersten
# Ebene (also nicht "version" innerhalb von "compatibility").

AWK_JSON='
function scan(line,    i, c, n) {
	n = length(line)
	for (i = 1; i <= n; i++) {
		c = substr(line, i, 1)
		if (instr) {
			if (esc) esc = 0
			else if (c == "\\") esc = 1
			else if (c == "\"") instr = 0
		} else if (c == "\"") instr = 1
		else if (c == "{" || c == "[") depth++
		else if (c == "}" || c == "]") depth--
	}
}
{
	if (depth == 1 && match($0, "^[ \t]*\"" key "\"[ \t]*:[ \t]*")) {
		found++
		prefix = substr($0, 1, RLENGTH)
		rest = substr($0, RLENGTH + 1)
		comma = (rest ~ /,[ \t]*$/) ? "," : ""
		if (mode == "get") {
			sub(/,?[ \t]*$/, "", rest)
			gsub(/^"|"$/, "", rest)
			print rest
		} else {
			$0 = prefix value comma
		}
	}
	if (mode == "set") print
	scan($0)
}
END {
	if (found != 1) exit 2
}
'

json_get() {
	awk -v mode=get -v key="$1" "$AWK_JSON" "$LIB" ||
		die "Schlüssel \"$1\" in $LIB nicht (eindeutig) gefunden"
}

json_valid() {
	if command -v jq >/dev/null 2>&1; then
		jq empty "$1" >/dev/null 2>&1
	elif command -v php >/dev/null 2>&1; then
		php -r 'exit(json_decode(file_get_contents($argv[1])) === null ? 1 : 0);' "$1"
	elif command -v python3 >/dev/null 2>&1; then
		python3 -I -m json.tool "$1" >/dev/null 2>&1
	else
		return 0
	fi
}

# json_set <key> <json-wert> (Strings inkl. Anführungszeichen übergeben)
json_set() {
	local tmp
	tmp=$(mktemp)
	if awk -v mode=set -v key="$1" -v value="$2" "$AWK_JSON" "$LIB" >"$tmp"; then
		:
	else
		rm -f "$tmp"
		die "Schlüssel \"$1\" in $LIB nicht (eindeutig) gefunden"
	fi
	if json_valid "$tmp"; then
		:
	else
		rm -f "$tmp"
		die "$LIB wäre nach der Änderung kein gültiges JSON, abgebrochen"
	fi
	# per cat statt mv, damit Eigentümer und Rechte der Datei erhalten bleiben
	cat "$tmp" >"$LIB"
	rm -f "$tmp"
}

# --- CHANGELOG.md ------------------------------------------------------------

# Zeilennummer des obersten Versions-Eintrags ("- <version> @ <datum>")
chg_top_line() {
	grep -n -m1 -E '^- [^ ]+ @ ' "$CHG" | cut -d: -f1 || true
}

chg_top_header() {
	local n
	n=$(chg_top_line)
	[ -n "$n" ] || return 0
	sed -n "${n}p" "$CHG"
}

chg_top_version() {
	chg_top_header | sed -E 's/^- ([^ ]+) @ .*/\1/'
}

# chg_set_top <version|""> <datum|"">  (leer = unverändert lassen)
chg_set_top() {
	local n header version date tmp
	n=$(chg_top_line)
	[ -n "$n" ] || die "kein Versions-Eintrag in $CHG gefunden (vorher \"$PROG new\")"
	header=$(sed -n "${n}p" "$CHG")
	version=$(sed -E 's/^- ([^ ]+) @ .*/\1/' <<<"$header")
	date=$(sed -E 's/^- [^ ]+ @ (.*[^ ])[ ]*$/\1/' <<<"$header")
	[ -n "$1" ] && version=$1
	[ -n "$2" ] && date=$2
	tmp=$(mktemp)
	awk -v n="$n" -v line="- $version @ $date" 'NR == n { print line; next } { print }' "$CHG" >"$tmp"
	cat "$tmp" >"$CHG"
	rm -f "$tmp"
}

# --- Hilfsfunktionen ---------------------------------------------------------

check_version() {
	[[ $1 =~ ^${RE_VERSION}$ ]] || die "ungültige Versionsnummer \"$1\" (erwartet x.y oder x.y.z)"
}

bump_version() {
	local major minor patch
	IFS=. read -r major minor patch <<<"$1"
	patch=${patch:-0}
	case $2 in
		major) echo "$((major + 1)).0" ;;
		minor) echo "$major.$((minor + 1))" ;;
		patch) echo "$major.$minor.$((patch + 1))" ;;
	esac
}

set_version() {
	json_set version "\"$1\""
	chg_set_top "$1" ""
}

# --- Kommandos ---------------------------------------------------------------

cmd_show() {
	local date
	date=$(json_get date)
	echo "library.json: version=$(json_get version) build=$(json_get build) date=$date ($(date -d "@$date" '+%d.%m.%Y %H:%M'))"
	echo "CHANGELOG.md: $(chg_top_header)"
}

cmd_new() {
	local tmp
	if [ "$(chg_top_version)" == "$PH_VERSION" ]; then
		die "oberster Eintrag in $CHG ist bereits ein neuer Eintrag ($PH_VERSION)"
	fi
	tmp=$(mktemp)
	if grep -q -m1 -E '^- [^ ]+ @ ' "$CHG"; then
		# vor dem ersten bestehenden Eintrag einfügen
		awk -v line="- $PH_VERSION @ $PH_DATE" '
			done == 0 && /^- [^ ]+ @ / { print line; print ""; done = 1 }
			{ print }
		' "$CHG" >"$tmp"
	else
		# noch keine Einträge: hinter der Überschrift anhängen
		{
			cat "$CHG"
			echo ""
			echo "- $PH_VERSION @ $PH_DATE"
		} >"$tmp"
	fi
	cat "$tmp" >"$CHG"
	rm -f "$tmp"
	echo "CHANGELOG.md: - $PH_VERSION @ $PH_DATE"
}

cmd_bump() {
	local old new
	if [ "$(chg_top_version)" != "$PH_VERSION" ]; then
		die "oberster Eintrag in $CHG hat keinen Platzhalter \"$PH_VERSION\" (vorher \"$PROG new\" oder \"$PROG version <x.y[.z]>\")"
	fi
	old=$(json_get version)
	check_version "$old"
	new=$(bump_version "$old" "$1")
	set_version "$new"
	echo "Version: $old -> $new"
}

cmd_version() {
	local old
	[ $# -eq 1 ] || die "Aufruf: $PROG version <x.y[.z]>"
	check_version "$1"
	old=$(json_get version)
	set_version "$1"
	echo "Version: $old -> $1"
}

cmd_build() {
	local old
	old=$(json_get build)
	[[ $old =~ ^[0-9]+$ ]] || die "ungültige Build-Nummer \"$old\" in $LIB"
	json_set build "$((old + 1))"
	echo "Build: $old -> $((old + 1))"
}

cmd_build_init() {
	local old commits new
	old=$(json_get build)
	[[ $old =~ ^[0-9]+$ ]] || die "ungültige Build-Nummer \"$old\" in $LIB"
	commits=$(git rev-list --count HEAD 2>/dev/null) || die "Anzahl der Commits nicht ermittelbar (kein git-Repository oder noch kein Commit?)"
	# +1, weil der Commit mit dieser Änderung selbst mitzählt
	new=$((commits + 1))
	if [ "$old" -ge "$new" ]; then
		die "Build-Nummer $old ist nicht kleiner als Anzahl der Commits + 1 ($new), keine Änderung"
	fi
	json_set build "$new"
	echo "Build: $old -> $new ($commits Commits + 1)"
}

cmd_date() {
	local ts str
	ts=$(date +%s)
	str=$(date -d "@$ts" '+%d.%m.%Y %H:%M')
	json_set date "$ts"
	chg_set_top "" "$str"
	echo "Datum: $str ($ts)"
}

# --- main --------------------------------------------------------------------

[ $# -ge 1 ] || {
	usage
	exit 1
}

root=$(git rev-parse --show-toplevel 2>/dev/null || pwd)
cd "$root"
[ -f "$LIB" ] || die "$LIB nicht gefunden in $root"
[ -f "$CHG" ] || die "$CHG nicht gefunden in $root"

cmd=$1
shift
case $cmd in
	show) cmd_show ;;
	new) cmd_new ;;
	major | minor | patch) cmd_bump "$cmd" ;;
	version) cmd_version "$@" ;;
	build) cmd_build ;;
	build-init) cmd_build_init ;;
	date) cmd_date ;;
	-h | --help | help) usage ;;
	*)
		usage >&2
		exit 1
		;;
esac
