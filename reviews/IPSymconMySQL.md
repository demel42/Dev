# Review

- Zeitpunkt: 30.11.2026 (ips-prod)
- Stand: v1.16 (`07a191c`), CommonStubs `6c96e44`; danach CommonStubs auf `4f74add` aktualisiert

## Befunde

| # | Schwere | Ort | Befund | Status |
| - | ------- | --- | ------ | ------ |
| 1 | hoch | `module.php` Open()/Query() | Seit PHP 8.1 wirft mysqli standardmäßig `mysqli_sql_exception` (Report-Modus ERROR\|STRICT). `connect_errno`- und `$res == false`-Zweige werden nie erreicht; bei falschen Zugangsdaten bricht z. B. der Verbindungstest mit einer Exception ab, statt den Status `IS_INVALIDCONFIG` zu setzen. Abhilfe: `try/catch (mysqli_sql_exception)` oder `mysqli_report(MYSQLI_REPORT_OFF)` vor dem Verbinden. | behoben (30.11.2026) |
| 2 | mittel | ExecuteSimple() | Handle wird nie geschlossen. README spricht von „Persistent Connections“, die werden aber nur mit Host-Präfix `p:` genutzt – jeder Aufruf öffnet eine neue Verbindung, die erst beim Skriptende freigegeben wird. | behoben (30.11.2026) |
| 3 | niedrig | Close()/Query() | Parameter ist `object`, daher sind `$dbHandle == false`-Prüfungen toter Code; ein `false` aus Open() führt beim Aufrufer zu einem TypeError. | behoben (30.11.2026) |
| 4 | niedrig | Create() | `RegisterPropertyInteger('port', '3306')` – String statt Integer. | behoben (30.11.2026) |
| 5 | niedrig | ExecuteSimple()/Query() | `$server`/`$database` in ExecuteSimple() ungenutzt; `!isset($res->num_rows)` (Negationsregel) → besser `$res === true` bzw. `instanceof mysqli_result`. | behoben (30.11.2026) |
| 6 | niedrig | TestConnection() | Popup-Text nicht übersetzt; Zeitvergleich über `strtotime()` der Server-Zeit ist zeitzonenabhängig. | behoben (30.11.2026) |
| 7 | Konvention | Repo | Kein `CHANGELOG.md` (Historie steht im README); `library.json` `build` = 0 (erwartet 64/65). | behoben (30.11.2026): CHANGELOG.md angelegt, Build per build-init auf 65 |
| 8 | Konvention | README | Badge/Voraussetzung „6.0“, `compatibility.version` ist 6.2. | behoben (30.11.2026) |
| 9 | Konvention | `.github/workflows/style.yml` | `actions/checkout@master`; `PHP_CS_FIXER_IGNORE_ENV` (laut 1.7) fehlt. | erledigt (30.11.2026): `.github` entfernt |

## Nachträge

- **07.12.2026, v1.17.1**: Geheimnisse im Debug geprüft – Passwort erscheint weder im Debug noch in `echo`-Meldungen (mysqli-Fehler nur „using password: YES“, `print_r($dbHandle)` ohne Zugangsdaten); kein `MaskSecrets()` nötig. CommonStubs `7eea3f4`.
- **WebHooks/OAuth**: keine.

## Bewusste Entscheidungen

- `echo` bei Fehlern in den öffentlichen Funktionen ist gewollt (Ausgabe im Meldungsfenster des aufrufenden Skripts), kein Ersatz durch `SendDebug`.
- Ergebniszeilen als Objekte (`fetch_object`) – öffentliche API, Umstellung auf Arrays würde Aufrufer brechen.
- GitHub-Actions (Style-Check) werden nicht mehr verwendet; Formatierung nur lokal per php-cs-fixer.

- **18.12.2026, v1.18**: Formular (Panel „Protokollierung und Debug“ bzw. Experten-Bereich mit Modul-Informationen), Mindestversion 8.0, CommonStubs `2d6111f`. keine WebHooks/OAuth. Getestet auf ips-test (Laden, Formular).

- **19.12.2026, Umstellung auf IPSModuleStrict (Major-Release)**: Signaturen/Rückgabetypen, Mindestversion 8.2, CommonStubs `3547a24`; PHPStan Level 5 ohne Befunde zu Rückgabe-/Argumenttypen; auf ips-test (neue Instanz, Formular, ApplyChanges) und ips-prod (Neuladen, Betrieb, Funktionstest durch den Benutzer) geprüft. WebHooks/OAuth: keine.
