# Review

- **Letztes Review**: 02.12.2026
- **Geprüfter Stand**: `846e98e` (v2.11) + Fixes für v2.12, CommonStubs `b9a87e5` (aktualisiert von `6c96e44`) + `MaskSecrets()`
- **Umfang**: `GoogleMaps/module.php`, `libs/local.php`, Übersetzungen, `library.json`, README, Beispiele unter `docs/`

## Befunde

| # | Stelle | Befund | Schwere | Status |
|---|--------|--------|---------|--------|
| 1 | `do_HttpRequest()` | `self::$$IS_HTTPERROR` → fatal „Access to undeclared static property“ bei HTTP-Code ≠ 200/403/5xx. | hoch | behoben |
| 2 | `GenerateDynamicMap()` | `info` der Marker-Punkte wurde nicht übernommen → Infofenster nie angezeigt (laut Historie nie funktioniert). | mittel | behoben |
| 3 | `VerifyConfiguration()`/`GetDistanceMatrix()` | DistanceMatrix immer „ok“ (Fehlerantwort bzw. `REQUEST_DENIED` mit HTTP 200); bei curl-Fehler Rückgabe `false`. | mittel | behoben: Rückgabe `''` bei Fehler, Prüfung auf `status == OK` |
| 4 | alle öffentlichen Funktionen | `json_decode()` ungeprüft. | gering | behoben: `DecodeMapData()` (leerer String = `[]`, ungültig → `''` + Warnung) |
| 5 | `do_HttpRequest()` | Fehlerstatus wurde nach erfolgreichem Abruf nie zurückgesetzt. | gering | behoben (`CheckStatus()` == retryable → `IS_ACTIVE`) |
| 6 | `GenerateStaticMap()` | `count($points)` nur letzter Pfad/undefiniert; `skip_points = 0` → DivisionByZero; zu lange Stil-Angabe verwarf alle folgenden Pfade. | gering | behoben |
| 7 | `GenerateDynamicMap()` | Zeitangaben unmaskiert in `new Date("…")`; `<div …/>`. | gering | behoben (`json_encode`) |
| 8 | Debug/Formular | API-Key im Klartext im Debug und im Formular. | gering | behoben: `MaskApiKey()` (nutzt `MaskSecrets()` aus CommonStubs, dort neu), `PasswordTextBox` |
| 9 | `LogMessage` | kyrillisches „і“ in „required“. | Hinweis | behoben |
| 10 | `VerifyConfiguration()` | toter Code, nutzloser Abruf der JS-API. | Hinweis | behoben |
| 11 | Stil | `isset() ? :` statt `??`, `!in_array`. | Hinweis | behoben |
| 12 | README/Repo | Versionsangabe 6.0 statt 6.2, Signatur `GetDistanceMatrix` fehlte, Tippfehler, veraltete Preisangaben; Historie im README; `.github/workflows/style.yml`; `build` = 0. | Hinweis | behoben: README, `CHANGELOG.md`, `.github/` entfernt, `build-init` → 138 |

## Nachträge

- **07.12.2026**: `LogMessage()` geprüft – keine URL, kein Key, keine Antwortdaten im Log; nichts zu tun.

## Bewusste Entscheidungen / offen

- `GenerateStaticMap()` funktioniert weiterhin auch ohne API-Key (laut README akzeptiert Google das teilweise).
- Die öffentlichen Funktionen prüfen den Instanzstatus nicht (reine URL/HTML-Erzeugung) – unverändert.
- **Offen (eigene Version)**: Google führt DistanceMatrix- und Directions-API als „Legacy“ (Nachfolger Routes API); `google.maps.Marker` ist deprecated (`AdvancedMarkerElement`). Umstellung erst bei Bedarf.

## Geprüft, ohne Befund

- `php -l`, JSON, `php-cs-fixer`: sauber. Kein WebHook, kein OAuth → modulübergreifende TODOs nicht betroffen.

- **18.12.2026, v2.13**: Formular (Panel „Protokollierung und Debug“ bzw. Experten-Bereich mit Modul-Informationen), Mindestversion 8.0, CommonStubs `2d6111f`. keine WebHooks/OAuth. Getestet auf ips-test (Laden, Formular).

- **19.12.2026, Umstellung auf IPSModuleStrict (Major-Release)**: Signaturen/Rückgabetypen, Mindestversion 8.2, CommonStubs `3547a24`; PHPStan Level 5 ohne Befunde zu Rückgabe-/Argumenttypen; auf ips-test (neue Instanz, Formular, ApplyChanges) und ips-prod (Neuladen, Betrieb, Funktionstest durch den Benutzer) geprüft. WebHooks/OAuth: keine.
