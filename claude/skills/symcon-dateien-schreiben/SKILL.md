---
name: symcon-dateien-schreiben
description: Wie Dateien in IP-Symcon-Modulordnern (/var/lib/symcon/modules) geändert werden, ohne Besitzer, ACL und Rechte zu beschädigen – vor jeder Änderung an einer bestehenden Datei dort verwenden, ebenso beim Anlegen neuer Dateien und beim Prüfen von Dateirechten.
---

# Dateien in Modulordnern ändern

## Bestehende Dateien
- **Nie** `sed -i`, Edit- oder Write-Tool: Beide ersetzen die Datei durch eine neue, die `claude:claude` gehört (vorgekommen: `sed -i` bei Speedtest `module.php`, Edit-Tool bei Dyson `translation.json`).
- Stattdessen in die bestehende Datei schreiben:
  1. Kopie im Scratchpad bearbeiten (dort sind Edit/Write erlaubt).
  2. `php -l` bzw. JSON-Prüfung auf der Kopie.
  3. `cat kopie > datei` (oder Python mit `open(..., 'r+')` und `truncate()`).
- Danach Besitzer und Rechte prüfen: `stat -c '%a %U:%G %n' datei`.

## Sollrechte
- Alle Textdateien (`*.php`, `*.json`, `*.md` …): Mode `0644`, vor allem **kein x-Bit** (auch nicht für die Gruppe); im Git-Index `100644`.
- Ausnahme: bewusst ausführbare Scripte mit Shebang, z. B. `docs/*_ipsymcon.php` in IPSymconIcinga2 (im Index `100755`, gewollt).
- `core.fileMode` steht auf `false` – Git zeigt abweichende Rechte nicht an.

## ACL
- Die Modulordner haben eine ACL (`user:claude:rwx`, Default-ACL vererbt `rwx`). Bei Dateien mit ACL zeigt die Gruppenspalte von `stat` die **ACL-Maske**.
  - `664` mit ACL: in Ordnung (Maske `rw-`).
  - `674`/`676`: Maske `rwx` → x-Bit, korrigieren.
- Korrigieren nur mit dem Nötigen:
  - `setfacl -m m::rw datei` (kein x)
  - `chmod o-w datei` (kein Schreibrecht für andere)
- **Kein `chmod 644`** (setzt die Maske auf `r--`, `claude` verliert das Schreibrecht).
- **Kein `setfacl -m m::rwX`** auf Dateien mit `user:claude:rwx` – setzt das x-Bit.
- Prüfen: `stat -c '%a %U:%G %n'`, `getfacl -p`.
- Default-ACL der Modulordner: `default:other::r-x` (seit 06.12.2026 auf ips-prod und ips-test; vorher `rwx` → neue Dateien `666`, da die umask bei Default-ACL nicht greift). Taucht `o+w` wieder auf: Default-ACL prüfen (`getfacl -p`), Benutzer Bescheid geben.

## Was sich als `claude` nicht beheben lässt
Besitzerwechsel (`chown`) geht nur als `root` → kommt ins fix-perms-Script beim Commit (Skill `symcon-commit`).
