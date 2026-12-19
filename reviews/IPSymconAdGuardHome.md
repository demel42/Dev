# Review

- **Letztes Review**: 30.11.2026 07:40
- **Geprüfter Stand**: `db4f321` (v1.8) + offene Änderungen (Fix KR_READY, CommonStubs `4f74add`)
- **Umfang**: `AdGuardHome/module.php`, `libs/local.php`, Übersetzungen, `module.json`/`library.json`

## Befunde

| # | Stelle | Befund | Schwere | Status |
|---|--------|--------|---------|--------|
| 1 | `MessageSink()` | Timer bei `KR_READY` lief auch bei deaktivierter bzw. ungültig konfigurierter Instanz. | gering | behoben: nur bei `IS_ACTIVE` |
| 2 | `UpdateStatus()` | `json_decode()` ohne Prüfung; bei leerem Body wurden alle Werte 0. | mittel | behoben: Prüfung, sonst `IS_INVALIDDATA` |
| 3 | `UpdateStatus()`, Filter | `enabled`/`last_updated` ohne Default, TypeError möglich. | mittel | behoben: Defaults, ungültige Zeitstempel werden übersprungen |
| 4 | `UpdateStatus()`, Statistik | Zugriff auf Index -1 bei leerem Array. | gering | behoben |
| 5 | `do_HttpRequest()` | `[]`/`{}` wurde als „malformed data“ gewertet. | gering | behoben: Prüfung über `json_last_error()` |
| 6 | `SetUpdateInterval()` | Ungenutzter Parameter. | gering | behoben |
| 7 | `CheckStatus()` | Nach einem 401 (`IS_UNAUTHORIZED`) wird nicht mehr gepollt, bis `ApplyChanges()` läuft. | Hinweis | bewusst so (s. u.) |
| 8 | `SwitchEnableProtection()` | Nutzt `POST dns_config` mit `protection_enabled`. Neuere AdGuard-Home-Versionen haben `POST /control/protection`. Laut OpenAPI-Spec und API-CHANGELOG von AdGuard Home (Stand 30.11.2026) ist `protection_enabled` in `dns_config` weder veraltet noch entfernt; `/control/protection` (seit v0.107.27) ist nur zusätzlich da (Pause mit `duration`). Auch die übrigen genutzten Felder von `status`, `stats` und `filtering/status` sind nicht veraltet. | Hinweis | erledigt: kein Handlungsbedarf, Praxistest ok (30.11.2026) |

Die Fixes 2–6 sind live gelaufen (30.11.2026 07:44): gleiche Werte wie vorher, keine Fehler im Log.

## Geprüft, ohne Befund

- CommonStubs `4f74add`: `GetArrayElem()` liefert bei Nicht-Array jetzt den Default statt der Eingabe. Für das Modul nur eine Verbesserung.
- Formatierung (`php-cs-fixer`): sauber. Keine `!`-Negationen. Zugangsdaten tauchen nicht in Debug- oder Log-Ausgaben auf.

## Nachträge

- **07.12.2026, v1.10** (`9365db9`): Debug-Ausgaben (Antworten, Postdata, `filtering/status`) über `MaskSecrets()` – Adressen privater Filterlisten können Schlüssel enthalten; `GetInformationFormAction(true)`. `LogMessage()` gibt nur `http(s)://<host>/control/<func>` ohne Query aus – nichts zu tun. CommonStubs `7eea3f4`.
- **WebHooks/OAuth**: keine WebHooks, kein OAuth-Rückruf. Erneut geprüft für v1.11 (`57da288`, 17.12.2026: Darstellungen, Panel, Mindestversion 8.0): unverändert.

## Bewusste Entscheidungen

- **401 nicht wiederholen**: Ein 401 heißt falsche Zugangsdaten. Wiederholen hilft nicht, sondern erzeugt nur Log-Einträge und Fehlversuche (AdGuard Home sperrt nach mehreren fehlgeschlagenen Logins vorübergehend). Nach Korrektur der Zugangsdaten startet `ApplyChanges()` das Polling wieder.

- **18.12.2026, Nachtrag (`#n`)**: nur `Migrate()` (Voreinstellung `use_presentation` für bestehende Instanzen) und CommonStubs `2d6111f`; an WebHooks/OAuth nichts geändert, keine erneute Prüfung nötig. Auf ips-prod neu geladen, ohne Fehler.

- **19.12.2026, Umstellung auf IPSModuleStrict (Major-Release)**: Signaturen/Rückgabetypen, Mindestversion 8.2, CommonStubs `3547a24`; PHPStan Level 5 ohne Befunde zu Rückgabe-/Argumenttypen; auf ips-test (neue Instanz, Formular, ApplyChanges) und ips-prod (Neuladen, Betrieb, Funktionstest durch den Benutzer) geprüft. WebHooks/OAuth: keine.
