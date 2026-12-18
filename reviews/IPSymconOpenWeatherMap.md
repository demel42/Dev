# Review

- Letztes Review: 05.12.2026
- Geprüfter Stand: v2.18.1 (`5e37a74`), CommonStubs `6c96e44`; Befunde 1–10 umgesetzt in v2.19, Nachträge in v2.20 (Historie neu geschrieben, daher andere Hashes als oben)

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

## Nachtrag v2.20 (One Call API 4.0)
- OneCall: Option „4.0“ (separate Endpunkte, Blättern über `start`/`cnt` aus `next`, Umbau in die 3.0-Struktur). Getestet am 05.12.2026 mit aktivierter Subscription.
- Die `next`/`prev`-Links der 4.0-Antworten enthalten den Key im Klartext → `cdata` im Debug jetzt über `MaskSecrets($cdata, [$appid])`; die Links werden nicht direkt aufgerufen, nur `start`/`cnt` übernommen.
- Log-Warnung bei HTTP-Fehlern enthält `message` der Antwort (kein Geheimnis, z. B. Hinweis auf fehlende Subscription).
- Tagesvorhersage: Windböe wurde nie nach km/h umgerechnet (Fix); 4.0 liefert keine Windböe beim Tag → Variablen entfallen bei 4.0. Zeitpunkt des Tages bei 4.0 (00:00 UTC) wird auf 12:00 Ortszeit umgerechnet wie bei 3.0.
- Formular zeigt geschätzte API-Aufrufe pro Tag, Warnung über 1000 (Kosten).

## Bewusste Entscheidungen
- Log-Meldungen enthalten die URL ohne Query (statt `MaskSecrets()`), damit der Key auch bei aktivem Raw-Debug nie ins Log gelangt.
- HTML-Boxen (OpenWeatherData) zeigen Symbol/Bewölkung nur, wenn die jeweilige Variable aktiviert ist; keine eigene Abhängigkeit im Formular.

## Nicht zutreffend
- Keine WebHooks, kein OAuth → `Destroy()`-Aufräumen, OAuth-state entfallen.
- Kein Splitter/Push-IO.
- `ApiCallCollect()` speichert nur Host/Kommando, nicht die Query (kein Key in der Statistik).

## Nachträge

- **07.12.2026, v2.20.1**: GitHub-Action entfernt, Fremdzeichen in `OpenWeatherStation/README.md`.
- **WebHooks/OAuth**: keine.

## v2.22 (14.12.2026)
- Darstellungen statt Variablenprofilen (OpenWeatherData/OneCall); WebHook-Prüfung: keine WebHooks, kein OAuth.

- **15.12.2026, v2.22.3**: Standardprofile über `CommonMaintainVariable()` (CommonStubs `a6483dc`, `StandardProfile2Presentation()`). WebHooks/OAuth: unverändert (nur Variablenpflege angefasst).

- **15.12.2026, v2.22.4**: Variablenprofile nur noch ohne Darstellungen anlegen (`ApplyChanges()`, `ModuleVarProfileNames()`), IO/Konfigurator ohne `InstallVarProfiles()`; CommonStubs `4d5210d` (`DeleteVarProfiles()`). WebHooks/OAuth: unverändert. Löschfunktion auf ips-prod ohne Folgewarnungen.

- **18.12.2026, v2.23**: Panel „Protokollierung und Debug“ (API-Aufrufe, Geheimnisse) in Data/OneCall/Station, Modul-Informationen im Experten-Bereich, `Migrate()`, Mindestversion 8.0, CommonStubs `2d6111f`; Station: Darstellungen-Schalter neu (`LastTransmission` als Datum/Uhrzeit), legt keine Profile mehr an; `CompleteModuleUpdate()` legt Profile nur ohne Darstellungen an. Station 42477: Migrate → `false` (vom Benutzer bestätigt), dann umgestellt. Absturz von Symcon beim gleichzeitigen Neuladen vieler Bibliotheken (11:01:37, direkt nach OneCall-`Migrate()`/`ApplyChanges()`, ohne Logeintrag) – Migrate war überall ohne Änderung; Benutzer: selten, nicht modulbedingt. **WebHooks/OAuth**: keine.
