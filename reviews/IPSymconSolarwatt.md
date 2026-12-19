# Review

- Letztes Review: 04.12.2026
- Geprüfter Stand: v1.5 (`fac0d96`) plus offene Änderung in `Energymanager/module.php` (KR_READY nur bei aktiver Instanz), CommonStubs `6c96e44`

## Befunde

| # | Befund | Status |
| - | ------ | ------ |
| 1 | `UpdateStatus()`: beim Zusammenfassen mehrerer Geräte derselben Klasse wird `$component['devices']` (Gerät aus dem vorigen Schleifendurchlauf) statt `$c['devices']` übernommen; bei mehreren Geräten einer Klasse, die nicht direkt aufeinander folgen, können Geräte einer anderen Klasse in die Liste geraten (`devices.0` → falsche Werte). Außerdem wird nach `class` gesucht, aber unter `type` abgelegt. | erledigt v1.6 |
| 2 | Property `password` wird nirgends verwendet (Reboot-Funktion nicht umgesetzt). | erledigt v1.6 (entfernt) |
| 3 | README: Funktion `Solarwatt_UpdateStatus()` gibt es nicht (nur `IPS_RequestAction($id, "UpdateStatus", "")`); Mindestversion 6.0 statt 6.5 (`compatibility.version`); Install-URL `demel42/Solarwatt.git` statt `IPSymconSolarwatt.git`; Profil `Solarwatt.BatteryConverterMode` fehlt. | erledigt v1.6 |
| 4 | Versions-Historie steht im README, `CHANGELOG.md` fehlt. | erledigt v1.6 |
| 5 | `library.json`: `build` = 0 (20 Commits) → `module-version.sh build-init`. | erledigt v1.6 |
| 6 | Code-Stil: `do_HttpRequest()` prüft `json_decode()` mit `== ''` statt `== false`; `use_fields` ohne Prüfung dekodiert; `$tagValues`/`$item['guid']` ohne `??`; doppeltes `$statuscode = 0;`, unbenutztes `$models`; implizite Bool-Prüfungen (`if ($cerrno)`, `if ($statuscode)`). | erledigt v1.6 |
| 7 | Offene Änderung KR_READY: Timer startet auch bei ungültiger Konfiguration (unschädlich, `UpdateStatus()` prüft den Status); besser `GetStatus() == IS_ACTIVE` prüfen. | erledigt v1.6 |

## Feste Prüfpunkte

- Geheimnisse im Debug: keine – Abruf per HTTP ohne Authentifizierung. `MaskSecrets()` nicht nötig.
- WebHooks, OAuth, Splitter/IO: nicht vorhanden.
- Timer bei Neustart: Abfrage-Timer wird bei `KR_READY` bzw. in `ApplyChanges()` gesetzt – in Ordnung.

## Bewusste Entscheidungen

- `UpdateStatus` bleibt nicht öffentlich (nur `IPS_RequestAction`).

## Nachträge

- **07.12.2026, v1.6.1**: GitHub-Action entfernt, weiches Trennzeichen/Tippfehler in der README.
- **WebHooks/OAuth**: keine.

## 16.12.2026 – v1.7 (Darstellungen)
- Umstellung auf Darstellungen, Leistung/Energie abgestuft (`ScaledPresentation()`), negative Werte rot; Modul-Informationen/Ressourcenverbrauch im Experten-Bereich.
- WebHook/OAuth-Prüfung: keine WebHooks, kein OAuth.

## v1.7.1 (16.12.2026)
- Fix: Warnung „unknown value“ bei Darstellungen (CheckVarProfile4Value ohne angelegtes Profil), über CommonStubs `f5f9bd2`. WebHook-/OAuth-Prüfung: unverändert, keine WebHooks, kein OAuth.

- **18.12.2026, Nachtrag (`#n`)**: nur `Migrate()` (Voreinstellung `use_presentation` für bestehende Instanzen) und CommonStubs `2d6111f`; an WebHooks/OAuth nichts geändert, keine erneute Prüfung nötig. Auf ips-prod neu geladen, ohne Fehler.

- **19.12.2026, Umstellung auf IPSModuleStrict (Major-Release)**: Signaturen/Rückgabetypen, Mindestversion 8.2, CommonStubs `3547a24`; PHPStan Level 5 ohne Befunde zu Rückgabe-/Argumenttypen; auf ips-test (neue Instanz, Formular, ApplyChanges) und ips-prod (Neuladen, Betrieb, Funktionstest durch den Benutzer) geprüft. WebHooks/OAuth: keine.
