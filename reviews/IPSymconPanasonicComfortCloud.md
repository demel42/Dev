# Review IPSymconPanasonicComfortCloud

- Letztes Review: 05.12.2026
- Geprüfter Stand: v2.8 (`f9d9d04`) + offene Änderungen für die nächste Version (CommonStubs `7eea3f4`, `.github` entfernt, CHANGELOG.md, Build 107)

## Befunde

| # | Art | Stelle | Befund | Status |
|---|-----|--------|--------|--------|
| 1 | Sicherheit | IO `do_HttpRequest()`, `FetchAccessToken_ASC()` (alle Schritte) | `CURLOPT_SSL_VERIFYPEER`/`VERIFYHOST` = `false`: Zertifikat wird nicht geprüft – betrifft API-Aufrufe mit Token und den Aquarea-Login mit Benutzername/Passwort. Optionen entfernen (vorher prüfen, ob die Aquarea-Server ein gültiges Zertifikat liefern). | offen |
| 2 | Geheimnisse im Debug | IO, v. a. Login CC/ASC, `RefreshAccessToken_CC()`, `GetAccessToken_*()`, `ClearToken()`, `do_HttpRequest()` | Passwort (postfields/postdata), `code_verifier`, `code`, Access-/Refresh-Token, Cookies, Header `x-user-authorization-v2`/`x-cfc-api-key` im Klartext. → `MaskSecrets()` + `GetInformationFormAction(true)`. Sonderfälle s. u. | offen |
| 3 | Fehler | Device `UpdateStatus()` (Status und Energie) | `@json_decode()` liefert bei Fehler `null`, geprüft wird `=== false` → bei Fehler im IO wird weitergemacht: `device_options` mit Leerwerten überschrieben (Aktionen werden danach abgelehnt), `LastUpdate` gesetzt. Prüfung auf `is_array()`. | offen |
| 4 | Fehler | Aquarea `UpdateStatus()` | Ergebnis von `GetDeviceStatus` ungeprüft (leerer Status wird verarbeitet), `$configuration` undefiniert, wenn das Gerät nicht in der Liste ist; Energieabruf ohne Auswertung. | offen |
| 5 | Fehler | Device `SetNanoeMode()` | `$map` undefiniert → Prüfung „nanoe nicht verfügbar“ greift nie; gemeint `$options['nanoe'] != 1`. | offen |
| 6 | Fehler | Aquarea `LocalRequestAction('ControlDevice')` | Fehlgeschlagene Steuerung gibt `false` zurück → Aufruf läuft weiter in `CommonRequestAction()`/„invalid ident“; ungültiges JSON in `$value` → TypeError (`array`-Parameter). | offen |
| 7 | Robustheit | IO Login CC Schritt 1/5 | `$query['state']`/`$query['code']` ohne `isset()` (Warnung statt sauberer Fehlermeldung, z. B. bei falschem Passwort); Schritt 5 ohne Prüfung des HTTP-Codes. | offen |
| 8 | Robustheit | IO Semaphore | Timeout 5 s, ein CC-Login sind bis zu 7 Aufrufe à 30 s → parallele Abrufe mehrerer Instanzen scheitern mit „unable to lock“ und liefern `null` (teils `return;` statt `return false;`). | offen, Hinweis |
| 9 | Sicherheit (gering) | IO `random_string()` | Kein Off-by-one (Vermutung aus todo.md unzutreffend), aber `rand()` für PKCE-`code_verifier` → `random_int()`. | offen |
| 10 | Code-Stil | alle | `isset() ? :` statt `??`; ungenutztes `$vops`; leere `KR_READY`-Blöcke im IO; doppeltes `json_decode` (CC Schritt 7); Binär-Body wird in CC Schritt 3 trotzdem ausgegeben; `$_IPS['CallerID']` in `ForwardData()` wirkungslos; `GetGroups()` mit Default `''`. | offen, Hinweis |
| 11 | Timer bei Neustart | Device/Aquarea `MessageSink()` | Timer bei `KR_READY` auch für deaktivierte Instanzen gesetzt. | behoben (nächste Version) |
| 12 | README | Mindestversion | 6.0 statt 6.2 (`compatibility.version`). | behoben (nächste Version) |

## Sonderfälle für `MaskSecrets()` (mit dem Benutzer entscheiden)
- `code_verifier`, `code` → `$fields`.
- Cookies `did`/`did_compat` passen auf kein Muster → `$secrets` oder in Kauf nehmen.
- `authorizeUrl` (ASC) passt auf `auth` → ganze URL wird maskiert, obwohl nur Parameter enthalten sind, die danach einzeln ausgegeben werden.
- Token im Cookie `accessToken=…` innerhalb der Header-Liste (`print_r` von `build_header()`) – prüfen, ob die `Cookie:`-Zeile im Array erkannt wird.
- `state`, `x-client-id` sind keine Geheimnisse.

## Nicht zutreffend / in Ordnung
- Keine WebHooks, kein Symcon-OAuth → kein `Destroy()`-Aufräumen, keine OAuth-state-Prüfung nötig (Login bildet die App nach, `state` kommt direkt in der Antwort).
- `LogMessage()` nur „Instance has no active gateway“ – keine Geheimnisse.
- `ApiCallCollect()` speichert URLs ohne Query.
