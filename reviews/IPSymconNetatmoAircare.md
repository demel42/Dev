# Review IPSymconNetatmoAircare

- Letztes Review: 05.12.2026 (Stand v1.18 + lokale Änderungen, CommonStubs `7eea3f4`)
- Auf `ips-prod` keine Instanz vorhanden.
- Gleiche Codebasis wie NetatmoWeather/NetatmoSecurity; dort bereits behobene Punkte gelten hier noch.

## Befunde

| # | Befund | Status |
|---|--------|--------|
| 1 | OAuth-state: `random_string()` (Off-by-one, `rand`), Callback prüft den state nicht → Muster NetatmoWeather v1.53 (`GetOAuthState()`/`CheckOAuthState()`/`ClearOAuthState()`, `OAuthStep2()` gibt `true` zurück, `ReloadForm()`, Statusänderung bei Fehler nur ohne gültigen Token) | offen |
| 2 | `LogMessage()` in `Call4AccessToken()` schreibt den Stream-Context per `print_r` ins Log, darin `code` bzw. `refresh_token` (nur Verbindung über Symcon Connect, derzeit nicht funktionsfähig). Übrige `LogMessage()` nur mit URL ohne Query → unkritisch | offen |
| 3 | Geheimnisse im Debug: `client_secret`, `code`, Access-/Refresh-Token (auch `ClearToken()`/`SetRefreshToken()`), `Authorization`-Header, Token-Antworten → `MaskSecrets()` (`code` per `$fields`) + `GetInformationFormAction(true)`. In Weather/Security ebenfalls noch offen | offen |
| 4 | `CheckModuleConfiguration()`: undefinierte `$connection_type` (wie Weather) | offen |
| 5 | Timer `UpdateData` wird bei KR_READY/`ApplyChanges()` auch bei ungültigem Status gestartet (Weather: nur bei gültigem Status) | offen |
| 6 | `OAuthStep2()`/`GetApiAccessToken()`/`UpdateData()`: `json_decode` ungeprüft, `$params['access_token']`, `$jdata['status']` ohne `isset` | offen |
| 7 | Konfigurator: bei unbekanntem Gerätetyp `$camera` undefiniert und `SendDebug()` mit 2 Argumenten → ArgumentCountError; `station_name`/`type` ungeprüft | offen |
| 8 | Sensor `ReceiveData()`: `json_decode` ungeprüft, `_id`/`last_status_store` ungeprüft | offen |
| 9 | `RegisterPropertyInteger('UpdateDataInterval', '5')` mit String | offen |
| 10 | Code-Stil: `isset ? :`, `!isset`/`!defined`, `json_decode`-Muster | offen |

## Geprüft ohne Befund
- `Destroy()` mit `CleanupHook()`/`CleanupOAuth()` vorhanden.
- Hook: bei deaktivierter Instanz 404, Pfad per `parse_url`, nur `oauth` (keine Dateiausgabe).
- `curl_close()` nur vor IPS 8.5.

## Bewusste Entscheidungen
- Verbindung „über IP-Symcon Connect“ ist als nicht funktionsfähig ausgewiesen; nur Fehler beheben (wie Weather).
- HTTP 409 gilt als Erfolg (wie Weather, dort als offen geführt).
