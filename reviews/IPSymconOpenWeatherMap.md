# Review

- Letztes Review: 05.12.2026
- Geprüfter Stand: v2.18.1 (`5e37a74`) zzgl. nicht committeter Änderung an `MessageSink()` (alle drei Module), CommonStubs `6c96e44`; danach CommonStubs → `7eea3f4`, alle Befunde umgesetzt (noch nicht committet)

## Befunde

| # | Modul | Befund | Status |
|---|-------|--------|--------|
| 1 | alle | `appid` (API-Key) im Klartext: `SendDebug()` der URL in `do_HttpRequest()` und **`LogMessage(... url ...)` bei Fehlern** (Logdatei). Debug über `MaskSecrets()` leiten (Feld `appid` wird erkannt; CommonStubs ≥ `3f10864` nötig), `GetInformationFormAction(true)`; im Log nur noch die URL ohne Query. | erledigt |
| 2 | Station | `CheckModlueConfiguration()` (Tippfehler) → wird von `CheckConfiguration()` nie aufgerufen, fehlender `appid` fällt nicht auf. | erledigt |
| 3 | alle | Timer bei `KR_READY`: lokale Änderung prüft nur `module_disable`; Timer startet auch bei ungültiger Konfiguration/`IS_UPDATEUNCOMPLETED`. Umgesetzt als `CheckStatus() != STATUS_INVALID`. | erledigt |
| 4 | Data | `Build_CurrentCondition()` liest `GetValue('ConditionIcon')` – Variable existiert nur mit `with_icon` → Fehler bei `with_current_condition` ohne `with_icon`. Bild-URL `http://` (Mixed Content in der Visu). | erledigt |
| 5 | OneCall | Default `api_version` = 2.5; One Call 2.5 ist bei OpenWeather abgeschaltet → neue Instanzen laufen ohne Umstellung auf Fehler. Default jetzt 3.0; bestehende Instanzen behalten ihren Wert. | erledigt |
| 6 | Station | `do_HttpRequest()` gibt bei ungültigem Status `null` zurück und lässt `$result` ungesetzt (Aufrufer werten das als Erfolg); `UpdateStation()` ignoriert `$statuscode`; Rückgabe des Konvertierungs-Scripts (`json_decode`) ungeprüft, `$values['dt']` ohne `??`; `station_id` in `DeleteStation()` ungeprüft im URL-Pfad. | erledigt |
| 7 | alle | Code-Stil: `!$hourly_forecast_count` (Data), `!isset(...)` (Station), `json_decode()`-Ergebnisse per `== ''` statt `!= false`; Standort-Fallback uneinheitlich (`&&` in OneCall, `||` in Data/Station) → überall `&&` (wie im README beschrieben). | erledigt |
| 8 | – | README: Mindestversion „6“ (Badge, Voraussetzungen), `library.json` → `compatibility.version` = 6.2. | erledigt |
| 9 | – | Kein `CHANGELOG.md`, Versionshistorie steht im README. | erledigt |
| 10 | – | `library.json` → `build` = 0, Commits = 182 (`build-init` nie ausgeführt) → jetzt 183. | erledigt |

## Bewusste Entscheidungen
- Log-Meldungen enthalten die URL ohne Query (statt `MaskSecrets()`), damit der Key auch bei aktivem Raw-Debug nie ins Log gelangt.
- HTML-Boxen (OpenWeatherData) zeigen Symbol/Bewölkung nur, wenn die jeweilige Variable aktiviert ist; keine eigene Abhängigkeit im Formular.

## Nicht zutreffend
- Keine WebHooks, kein OAuth → `Destroy()`-Aufräumen, OAuth-state entfallen.
- Kein Splitter/Push-IO.
- `ApiCallCollect()` speichert nur Host/Kommando, nicht die Query (kein Key in der Statistik).
