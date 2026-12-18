# Review IPSymconNetatmoAircare

- Letztes Review: 05.12.2026 (Stand v1.18 + lokale Änderungen, CommonStubs `7eea3f4`)
- Auf `ips-prod` keine Instanz vorhanden.
- Gleiche Codebasis wie NetatmoWeather/NetatmoSecurity; dort bereits behobene Punkte gelten hier noch.

## Befunde

| # | Befund | Status |
|---|--------|--------|
| 1 | OAuth-state: `random_string()` (Off-by-one, `rand`), Callback prüft den state nicht → Muster NetatmoWeather v1.53 (`GetOAuthState()`/`CheckOAuthState()`/`ClearOAuthState()`, `OAuthStep2()` gibt `true` zurück, `ReloadForm()`, Statusänderung bei Fehler nur ohne gültigen Token) | behoben (nächste Version) |
| 2 | `LogMessage()` in `Call4AccessToken()` mit `print_r($context)` – gibt nur `Resource id #…` aus, also kein Geheimnis, aber nutzlos; übrige `LogMessage()` nur mit URL ohne Query | behoben (nächste Version): nur noch URL |
| 3 | Geheimnisse im Debug: `client_secret`, `code`, Access-/Refresh-Token (auch `ClearToken()`/`SetRefreshToken()`), `Authorization`-Header, Token-Antworten → `MaskSecrets()` (`code` per `$fields`) + `GetInformationFormAction(true)`. In Weather (v1.54) und Security (v1.55) inzwischen ebenfalls erledigt | behoben (nächste Version) |
| 4 | `CheckModuleConfiguration()`: undefinierte `$connection_type` (wie Weather) | behoben (nächste Version) |
| 5 | Timer `UpdateData` wird bei KR_READY/`ApplyChanges()` auch bei ungültigem Status gestartet (Weather: nur bei gültigem Status) | behoben (nächste Version) |
| 6 | `OAuthStep2()`/`GetApiAccessToken()`/`UpdateData()`: `json_decode` ungeprüft, `$params['access_token']`, `$jdata['status']` ohne `isset` | behoben (nächste Version) |
| 7 | Konfigurator: bei unbekanntem Gerätetyp `$camera` undefiniert und `SendDebug()` mit 2 Argumenten → ArgumentCountError; `station_name`/`type` ungeprüft | behoben (nächste Version) |
| 8 | Sensor `ReceiveData()`: `json_decode` ungeprüft, `_id`/`last_status_store` ungeprüft | behoben (nächste Version) |
| 9 | `RegisterPropertyInteger('UpdateDataInterval', '5')` mit String | behoben (nächste Version) |
| 10 | Code-Stil: `isset ? :`, `!isset`/`!defined`, `json_decode`-Muster | behoben (nächste Version) |

## Test 05.12.2026 (ips-prod, Instanz 21355, ohne Aircare-Gerät)
- Login mit eigener Netatmo-App erfolgreich (Scope `read_homecoach`), doppelter Callback korrekt abgefangen, `gethomecoachsdata` → „kein Produkt“ (erwartet); Geheimnisse im Debug maskiert.
- Nachgezogen: fehlende Übersetzungen; Log-Warnung bei doppeltem Callback nur noch ohne gültigen Token.
- Sensor mit echten Messdaten ungetestet.

## Webhook (vorbereitet in v1.19)
- Kette wie NetatmoWeather (`register_webhook`, `webhook_baseurl`, `/event` mit HMAC, Add/Drop/List, Drop bei Shutdown, Add bei KR_READY), aber **nur Ausgabe im Debug** (Benutzer-Entscheidung 05.12.2026), Hinweis „noch unvollständig“ im Formular; kein eigenes Notnagel-Intervall.
- `DELETE /webhooks/v1` wirkt nur auf die eigene App: nach drei Löschungen bei Aircare (05.12.2026 18:18–18:20) war der Webhook von Weather (andere Client-ID) um 18:24 weiterhin registriert.
- Format von `device_event` für NHC unbekannt → auswerten, sobald Debug-Daten eines Nutzers vorliegen (Muster `ProcessDeviceEvent()`/`MergePushModule()` in Weather).

## Geprüft ohne Befund
- `Destroy()` mit `CleanupHook()`/`CleanupOAuth()` vorhanden.
- Hook: bei deaktivierter Instanz 404, Pfad per `parse_url`, nur `oauth` (keine Dateiausgabe).
- `curl_close()` nur vor IPS 8.5.

## Bewusste Entscheidungen
- Debug: `MaskDebug()` = `MaskSecrets()` mit Feld `code`; offline geprüft (05.12.2026), state bleibt sichtbar.
- Scope `read_homecoach`, Endpunkt `/api/gethomecoachsdata` – gegen die Doku (JS-Seite) nicht automatisch prüfbar.
- Verbindung „über IP-Symcon Connect“ ist als nicht funktionsfähig ausgewiesen; nur Fehler beheben (wie Weather).
- HTTP 409 gilt als Erfolg (wie Weather, dort als offen geführt).

## Nachträge

- **07.12.2026, v1.19.1**: Konstante `IS_PRODUCTMISSING` (kyrillisches І) in `libs/local.php` korrigiert. WebHook/OAuth unverändert seit v1.19.
- **07.12.2026, v1.19.2**: Erneuerung des Access-Token per Semaphor (`$this->SemaphoreID`, statisch `$semaphoreTM`); Webhook nach Neustart über den ersten Datenabruf (nur Developer-Key), kein paralleles `AddWebhook`. WebHook/OAuth geprüft: unverändert.
- **16.12.2026, v1.20**: Darstellungen (Sensor), Panel „Protokollierung und Debug“ (IO), Experten-Bereich (Config), Mindestversion 8.0, CommonStubs `2c217dc`. IO nur Create (InstallVarProfiles entfernt) und Formular geändert; `ProcessHookData()`/OAuth unverändert → WebHook/OAuth geprüft: unverändert. Test: ips-test (Sensor mit Profil/Darstellung, GetValueFormatted gleich bis auf bekannte Rundung), ips-prod nur IO-Anmeldung und manueller Sensor ohne Gerät.

- **18.12.2026, v1.20.1**: CommonStubs `2d6111f` (WLAN-Text bei Darstellungen), `Migrate()` im Sensor. WebHook/OAuth: nicht angefasst – unverändert.
