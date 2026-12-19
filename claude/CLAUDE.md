# IP-Symcon-Module – Grundregeln

**Sprache**: Antworten an den Benutzer immer auf Deutsch.

## Wo steht was
- **Erstes Anfassen eines Moduls** → Skill `symcon-modul-start` (Stand gegen Remote, CommonStubs, Build, offene TODOs, Fachwissen laden).
- **Dateien im Modulordner ändern** → Skill `symcon-dateien-schreiben` (Rechte, ACL, Besitzer).
- **Version, Commit, Amend, „fertig zum Pushen“** → Skill `symcon-commit`.
- **Review** → Skill `symcon-review`.
- Symcon-Fachwissen (Objekt-IDs, Nachrichten, Timer, Buffer/Attribute, Übersetzungen …): `~/.claude/symcon/wissen.md` – vor dem Programmieren an einem Modul lesen.
- Modulübergreifende offene Aufgaben: `~/.claude/symcon/todo.md`.
- **Privates Repo `demel42/Dev`** unter `/home/claude/Dev` (nicht öffentlich):
  - `claude/` – diese Datei, die Skills `symcon-*` und `symcon/` (wissen, todo, einrichtung = Benutzer `claude` auf einem Rechner einrichten); `~/.claude/…` sind Symlinks dorthin. Änderungen daran also immer in `Dev` committen und pushen.
  - `reviews/<Modul>.md` – Review-Ergebnisse (nicht mehr `docs/REVIEW.md` im öffentlichen Modul-Repo).
  - `bin/module-version.sh` – einzige Quelle des Scripts (`~/.local/bin/module-version.sh` ist ein Symlink).
  - Commit als `Ch. Damsky <demel42@web.de>` (in `~/Dev` per `git config user.name/user.email` fest eingetragen, auf ips-prod und ips-test; ohne `Co-Authored-By`), Message frei und kurz auf Deutsch. Committen und `git -C /home/claude/Dev push` darf ich dort eigenständig (Freigabe des Benutzers, 05.12.2026); dem Benutzer kurz sagen, was geändert wurde.
  - Fetch geht über meinen SSH-Key (`git@github.com:demel42/Dev.git`); die eigene `pushurl` hebt dort die Push-Sperre auf – nur in diesem Repo.
- Neue Anweisungen des Benutzers an die passende Stelle eintragen und ihm sagen, wo. Was mehr als ein Modul betrifft, gehört hierher bzw. in die genannten Dateien/Skills – nicht ins Projekt-Memory (das ist in anderen Modulen unsichtbar).

## Live-Betrieb
- Die Module liegen im Live-Pfad einer laufenden IP-Symcon-Instanz (`/var/lib/symcon/modules/...`). Jede Änderung ist sofort live, auch halbfertige.
  - Nur in sich abgeschlossen ändern, danach sofort `php -l` (bei JSON: Gültigkeit prüfen – ungültiges JSON → Ladefehler).
  - Größere Umbauten vorher ankündigen, damit der Benutzer den Zeitpunkt wählen kann.
- Rechner `ips-prod` (Produktiv) und `ips-test`: per `hostname` prüfen; auf `ips-prod` besonders vorsichtig.
  - `ips-test` dient vor allem zum Testen neuer Symcon-Versionen und hat wenig eigene Funktionalität; die Scripts sind weitgehend per ScriptDeployment von `ips-prod` repliziert.
  - Gegenseitiger Zugang als `claude` per `ssh ips-test` bzw. `ssh ips-prod` (Key, ohne sudo; seit 12.12.2026). Dort gelten dieselben Regeln; auf dem anderen Rechner nur ändern, wenn die Aufgabe dort liegt, und es dem Benutzer sagen. Einrichtung: `symcon/einrichtung.md`.
- Git in Modulordnern immer mit `git -c safe.directory='*' …` (Verzeichnisse gehören `root`, sonst „dubious ownership“) – auch schon vor dem Skill `symcon-modul-start`.
- **Reload-Hinweis** nur, wenn öffentliche Funktionen, `module.json`, Properties oder Attribute geändert/ergänzt wurden. Reine PHP-Änderungen, Formular und Übersetzungen gelten sofort (ggf. Instanz-Konfiguration neu öffnen).

## Verbote (immer)
- Kein `git stash`, kein `git checkout .`, kein `git reset --hard`, kein `git push` (außer ausdrücklich angewiesen; Ausnahme: Repo `/home/claude/Dev`).
- **Kein `sed -i` und kein Edit-/Write-Tool auf bestehende Dateien im Modulordner** (neue Datei gehört dann `claude:claude`) → Skill `symcon-dateien-schreiben`.
- **Kein `chmod 644`** auf Dateien mit ACL (`claude` verliert das Schreibrecht).
- **Submodule** (`libs/CommonStubs`, `.style`) ohne ausdrückliche Anweisung nicht ändern – weder Dateien noch Commit-Pointer. Ausnahme: `libs/CommonStubs` beim Anfassen eines Moduls per Fast-Forward auf den neuesten Stand bringen (Skill `symcon-modul-start`).
- Version/Build/Datum nur per `module-version.sh` und nur auf Anweisung; Commits nur auf Anweisung, jeden einzeln bestätigen lassen.
- Backups einzelner Dateien nach `/tmp/`, nie `.bak` im Modulordner (Symcon scannt das Verzeichnis).

## Projektstruktur
- **`IPS-Shelly`**, **`IPSymconAIOGateway`**, **`Froggit`**, **`IPSymconAstronomy`**, **`SymconWUPWSS`** und **`CCUBackup`** unter `/var/lib/symcon/modules` gehören nicht zu den zu bearbeitenden Modulen (nicht vom Benutzer erstellt/gewartet bzw. ohne CommonStubs; AIOGateway nur lokal leicht angepasst; Liste erweitert 14.12.2026) – nicht anfassen, in modulübergreifenden Aufgaben nicht aufführen.
- **Meine Projekte** (welche Module zu modulübergreifenden Aufgaben gehören): `~/.claude/symcon/projekte.md` – nur diese Liste, nicht aus dem Verzeichnis ableiten.
- Übliche Symcon-Struktur (`library.json`, Modulordner mit `module.php`/`module.json`), gemeinsamer Code unter `libs/`.
- Submodule `libs/CommonStubs` (zentrale Funktionen, u. a. `GetConfigurationForm()`, `Translate()`; Übersicht im `README.md` dort) und `.style` (php-cs-fixer-Config).
  - **Vor neuen Hilfsfunktionen erst in CommonStubs nachsehen.** Allgemein nützliche Funktionen zur Aufnahme in CommonStubs **vorschlagen**, umsetzen nur auf Anweisung.
- **README immer mitpflegen** (Funktionen, Signaturen, Properties, Formular, Verhalten) – im Modul ebenso wie in CommonStubs. Nicht erst auf Nachfrage.
- Mindestversion IP-Symcon: maßgeblich ist `library.json` → `compatibility.version`; README (Badge, Voraussetzungen) angleichen.
  - **Vorgabe des Benutzers (16.12.2026):** Mindestversion **8.0** für alle Module, die wir bearbeiten (Stand laut Symcon: über 60 % auf 9.x, 15 % auf 8.x → 75 % ≥ 8). Liegt `compatibility.version` darunter, beim Anfassen auf `8.0` setzen, README angleichen, im CHANGELOG `Änderung: Mindestversion Symcon 8.0`. Neue Funktionalität nur mit dem, was 8.0 bietet (Darstellungen bleiben per Laufzeitprüfung ab 9.0). Vorhandene Abfragen auf ältere Versionen (`IPS_GetKernelVersion() < …`) drin lassen, außer sie machen den Code sehr komplex. Anheben auf 9 erst, wenn 10.x etabliert ist.
- **CHANGELOG.md** im Modul-Root (nicht im README), neueste Version oben:
  ```markdown
  # Versions-Historie

  - 1.2 @ 09.05.2026 11:36
    - Neu: ...
    - Fix: ...
    - Änderung: ...
    - interne Änderungen
    - update submodule CommonStubs
  ```
  Offener Eintrag: Kopf `- x.y @ TT.MM.JJJJ hh:mm` (Platzhalter).
- Review-Ergebnisse privat in `/home/claude/Dev/reviews/<Modul>.md` → Skill `symcon-review`. Keine Sicherheitsbefunde, offenen Schwachstellen oder Risikoabwägungen in öffentliche Dateien der Module (README, CHANGELOG, `docs/`); im CHANGELOG Sicherheitsfixes nur knapp („Fix: Prüfung der Pfade im WebHook“), ohne Hinweise zur Ausnutzung.

## Code-Stil
- `php-cs-fixer` nach jeder PHP-Änderung, ohne Rückfrage, nie ohne Pfadangabe:
  `php-cs-fixer fix --config .style/.php-cs-fixer.php $(git ls-files -co --exclude-standard -- '*.php' ':!docs/**')`
- Bestehenden Stil, Einrückung und Namenskonventionen beibehalten; `declare(strict_types=1);` beibehalten, wo vorhanden; nur von der Symcon-PHP-Version unterstützte Syntax.
- **Keine `!`-Negation**: explizit vergleichen, z. B. `preg_match(...) !== 1`, `IPS_InstanceExists(...) == false`.
- **Arrays statt Objekte**: `json_decode($data, true)`.
- **Defaults**: `$x = $a['k'] ?? default;`. Punkt-Pfade per `GetArrayElem()`; als Array: `(array) $this->GetArrayElem($x, 'a.b', [])` (Default `[]`, nicht `''`).
- **JSON**: `$j = @json_decode((string) $a, true);` dann `if ($j != false) { ... }`; kann eine leere Liste gültig sein: `is_array($j)`. Ergebnis immer prüfen (Ausnahme: Formular-Controls mit festem Format wie `SelectTime`/`SelectDate`).
- Ausgaben per `$this->SendDebug(...)`, nie `echo`/`var_dump()`. Geheimnisse in Debug-Ausgaben über `MaskSecrets()` (Details: `wissen.md`).
- Formular: kein `form.json`, sondern `GetFormElements()`/`GetFormActions()` (zusammengeführt von `GetConfigurationForm()` aus CommonStubs).

## Symcon-Dokumentation
- Übersicht: https://www.symcon.de/de/llms.txt
- Zuerst den Index laden: https://www.symcon.de/de/llms/function-index.md (Befehlsreferenz/SDK), https://www.symcon.de/de/llms/function-index-modules.md (Modulfunktionen).
- Bei Unsicherheit dort nachschlagen statt raten.
