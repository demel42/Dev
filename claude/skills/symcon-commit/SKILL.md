---
name: symcon-commit
description: Version, Build und Datum per module-version.sh setzen, Commits und Nachträge (amend) in IP-Symcon-Modulen, Meldung „fertig zum Pushen“ und das fix-perms-Script für root. Verwenden, wenn der Benutzer eine neue Version, einen Commit oder einen Nachtrag möchte oder ein Modul zum Push bereit ist.
---

# Version, Commit, Push-Vorbereitung

## Version, Build, Datum
- **Version** `<major>.<minor>[.<patch>]`: im CHANGELOG-Kopf und in `library.json` → `"version"` (oberste Ebene, nicht `compatibility.version`). Welcher Teil erhöht wird, entscheidet der Benutzer. Major/Minor setzen die folgenden Teile auf 0; Patchlevel 0 wird nicht angezeigt (1.2.3 → 1.3, 1.2 → 1.2.1).
  - Vorschlag (Benutzer, 13.12.2026): Ergänzungen und Korrekturen zu einem gerade veröffentlichten Thema → **Patchlevel** (1.13 → 1.13.1), nicht gleich Minor. Viele Minor-Versionen in den Release-Notes sind schwer zu lesen, weil Zusammengehöriges nicht beisammen steht. Minor nur für ein wirklich neues Thema. Beim Vorschlag einer Version die Stufe kurz begründen.
- **Build** (`library.json` → `"build"`): bei **jedem** Commit+Push +1, nie zurückgesetzt. Startwert pro Modul: Anzahl Commits + 1 (`build-init`).
- **Datum**: `library.json` → `"date"` (Unix-Zeitstempel) und CHANGELOG-Kopf nach `@` als `dd.mm.yyyy HH:MM` – derselbe Zeitpunkt.
- **Werkzeug** `module-version.sh` (bei mir `~/.local/bin`, beim Benutzer `/root/bin`), im Modulverzeichnis aufrufen. Kommandos: `show`, `new`, `major`/`minor`/`patch`, `version <x.y[.z]>`, `build`, `build-init`, `date`.
  - Nur über das Script setzen, nie von Hand.
  - Neue Version = **drei Aufrufe**: `major`/`minor`/`patch` (bzw. `version`), `build`, `date` – die Versionskommandos erhöhen den Build nicht (vergessen bei Strict-Runde 1, 19.12.2026 → amend). Vor dem Commit prüfen: Build = `rev-list --count HEAD` + 1.
  - Nur auf Aufforderung; vorher `show` – der Benutzer arbeitet auch ohne mich mit dem Script.
  - `build-init` scheitert an „dubious ownership“ → `GIT_CONFIG_COUNT=1 GIT_CONFIG_KEY_0=safe.directory GIT_CONFIG_VALUE_0='*' module-version.sh build-init`.
  - Quelle ist `/home/claude/Dev/bin/module-version.sh` (`~/.local/bin` ist ein Symlink). Ändere ich das Script: dort ändern, in `Dev` committen und pushen, Benutzer darauf hinweisen, die geprüfte Fassung nach `/root/bin` zu kopieren.

## Vor dem Commit
- `php-cs-fixer` gelaufen, `php -l`, JSON gültig.
- Bei Modulen auf `IPSModuleStrict`: `phpstan-module.sh <kopie> 5` ohne Befunde zu `return.type`/`argument.type` (Details `wissen.md`).
- README und CHANGELOG nachgezogen.
- Besitzer/Rechte der angefassten Dateien geprüft (Skill `symcon-dateien-schreiben`).

## Commit
- `claude` hat keine Git-Identität. Nur einmalig per
  `git -c safe.directory='*' -c user.name='Ch. Damsky' -c user.email='demel42@web.de' commit …`
  (keine globale Konfiguration), **ohne** `Co-Authored-By`-Zeile.
- Message = Version: `v<version>` (z. B. `v2.13.2`). Weiterer Commit ohne neue Version (z. B. nur Doku): `v<version>#<n>`; Build wird trotzdem erhöht.
- Jeden Commit einzeln bestätigen lassen. Push macht der Benutzer (`root`); `claude` kann ohnehin nicht pushen (`url.no_push.pushInsteadOf`).

## Nachträge vor dem Push
- Erst `fetch`, dann `status -sb`. Zeigt es `ahead` (letzter Commit noch nicht gepusht): weitere Änderungen in denselben Commit und dieselbe Version – in den bestehenden CHANGELOG-Eintrag einarbeiten, `module-version.sh date`, `commit --amend` (Build bleibt).
- Schon gepusht: nachfragen (neue Version bzw. `#<n>`).
- Vorgabe des Benutzers (06.12.2026): Kleine, kurzfristige Korrekturen kurz nach einem Release → `v<version>#<n>` statt neuer Patch-Version (nur Build +1 und Datum, Fix in den bestehenden CHANGELOG-Eintrag). Bei solchen Nachträgen `#<n>` vorschlagen.

## „Fertig zum Pushen“ melden
**WebHook-Prüfung bei jeder Änderung** (Anweisung des Benutzers, 07.12.2026): Wurde am Modul seit dem letzten Review etwas geändert (Stand/Datum in `/home/claude/Dev/reviews/<Modul>.md` gegen `git log`), vor der Meldung alle von außen erreichbaren Einstiege prüfen – `RegisterHook()`/`ProcessHookData()` und OAuth-Rückruf (`ProcessOAuthData()`) –, Prüfpunkte wie im Skill `symcon-review`. Ergebnis bzw. Befund im privaten Review festhalten; ohne Hook und OAuth dort kurz „keine WebHooks“ vermerken. Anlass: AutomowerConnect v3.15 (OAuth-Rückruf ohne `code` verwarf die Anmeldung).

Der Benutzer pusht danach sofort. Deshalb **vorher** alle offenen Punkte aller betroffenen Module ausdrücklich nennen (z. B. „offen“ in `/home/claude/Dev/reviews/<Modul>.md`, Treffer in `~/.claude/symcon/todo.md`) und fragen, ob sie noch in diese Version sollen – nicht erst nach dem Push (Anlass: Wiffi v1.14 → Nachtrag v1.14#1).

## fix-perms-Script nach jedem Commit (auch `--amend`)
Datei `/tmp/fix-perms-<Modul>.sh`, Mode `644`. Der Benutzer führt sie **als root in seinem eigenen Terminal** aus (`sh /tmp/fix-perms-<Modul>.sh`) – nicht als `! …`, das läuft als `claude` und scheitert mit „Operation not permitted“. Inhalt:
- `chown -R root:root` auf den Modulordner (auch `.git` und Submodule; Commits/Fetches von `claude` legen dort Objekte als `claude` an).
- ACL-Maske außerhalb von `.git`: Verzeichnisse `rwx`, Dateien `rw-` (bewusst ausführbare mit `u+x` ausnehmen).
- `chmod o-w` für die angefassten Dateien.
- Am Ende eine Kontrolle: Dateien, die nicht `root:root` gehören; Dateien mit x-Bit.

Dem Benutzer nur den Aufruf nennen. Nach seiner Bestätigung kurz prüfen (Besitzer, x-Bit) und das Script löschen.
