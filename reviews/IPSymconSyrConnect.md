# Review

- Letztes Review: 02.12.2026 (Claude), Stand v1.3 (Build 19), CommonStubs `7eea3f4`
- API-Referenz: https://iotsyrpublicapi.z1.web.core.windows.net

## Befunde

| # | Befund | Status |
| - | ------ | ------ |
| 1 | `UpdateStatus()`: CND ohne `(int)` bei `SetValue()` auf Integer-Variable | erledigt (v1.3) |
| 2 | `TestAccess()`: LAN-Block entfallen | erledigt (v1.3): nur wenn `EIP` geliefert wird |
| 3 | `TestAccess()`: „nicht konfiguriert“ an falscher Stelle, WLAN-Status aus veraltetem `$val`, fehlende Leerzeilen | erledigt (v1.3) |
| 4 | `RequestAction()`: Aufruf `ClearCurrentNotіfication()` mit kyrillischem „і“ → undefined method | erledigt (v1.3) |
| 5 | Debug-Ausgabe der Antworten (inkl. Sammelabruf) ohne `MaskSecrets()` | erledigt (v1.3), Felder `getWFK`/`setWFK`; laut API ist WFK nicht lesbar, also nur vorsorglich |
| 6 | `do_HttpRequest()`: bis zu 3 × 30 s je Abruf bei Timeout; ohne Sammelabruf bis zu ≈ 15 Abrufe je Zyklus, Semaphore währenddessen belegt (andere warten nur 5 s). | erledigt (v1.3): Wiederholung nur bei curl-errno 7, kein Sleep nach dem letzten Versuch, `CURLOPT_CONNECTTIMEOUT` 5 s, nach `IS_SERVERERROR` entfallen die restlichen Einzelabrufe (`$serverFailed`) |
| 7 | Sammelabruf `get/all` ist nicht dokumentiert; verschwindet er aus der Firmware, fallen alle Werte stillschweigend aus | erledigt (v1.3): Erkennung über HTTP 404 (am Gerät geprüft: unbekanntes Kommando → 404, leerer Body), zusätzlich < 2 `get…`-Werte, Status `IS_NOBULKCALL` (EBASE+14) + Log-Warnung, kein stiller Rückgriff auf Einzelabrufe (bewusst) |
| 8 | Kleinkram: doppeltes `$statuscode = 0; $err = '';` in `do_HttpRequest()`, `"__opions__"` in `libs/translation.json` | erledigt (v1.3) |

## Bewusste Entscheidungen

- Gerätepfad `safe-tec` nur für SafeTech (ohne Plus, ältere Schnittstelle: `MAC` statt `MAC1`, VOL als `Vol[L]…`); in der API-Doku nicht aufgeführt, bewusst so belassen. TrioDFR LS nutzt laut Doku `trio` (bis v1.3 fälschlich `safe-tec`, Gerätetyp derzeit nicht auswählbar).
- SafeTech nutzt `MAC` statt `MAC1`. LAN (`EIP`, `EGW`, `MAC2`) wird nur ausgegeben, wenn das Gerät `EIP` liefert (z. B. SafeTech+), ohne Abfrage des Gerätetyps.

## Nachträge

- **07.12.2026, v1.3.1**: Profil `SyrConnect.Temperature` mit `ºC` (Ordinalzeichen) → `°C`; bestehende Profile per `CheckModuleUpdate()`/`CompleteModuleUpdate()` (nur Suffix, kein Löschen). GitHub-Action entfernt.
- **WebHooks/OAuth**: keine.

- **15.12.2026, v1.4**: Darstellungen statt Variablenprofilen (Property `use_presentation`); 21 Profile als Definition in `libs/local.php`, Instanzprofil `SyrConnect.Profiles_<ID>` (fest Anwesend/Abwesend) aus Vorlage `SyrConnect.Profiles`; Profile nur ohne Darstellungen in `ApplyChanges()`. Vergleich Profil/Darstellung auf ips-test: gültige Werte identisch. ips-prod: Instanz umgestellt, 22 Profile per `DeleteVarProfiles()` gelöscht, Log ohne Warnung. **WebHooks/OAuth**: keine.

- **18.12.2026, v1.5**: Panel „Protokollierung und Debug“ (Geheimnisse), Modul-Informationen im Experten-Bereich, `Migrate()`, Mindestversion 8.0, CommonStubs `2d6111f`. Vom Benutzer geprüft. **WebHooks/OAuth**: keine.
