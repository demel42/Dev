# Review IPSymconPanasonicComfortCloud

- Letztes Review: 05.12.2026
- Geprüfter Stand: v2.8 (`f9d9d04`) + offene Änderungen für v3.0 (CommonStubs `7eea3f4`, `.github` entfernt, CHANGELOG.md, Build 107)
- Entscheidung 05.12.2026: Aquarea (Aquarea Smart Cloud) komplett entfernt – API nicht öffentlich, nie ernsthaft getestet. Modul `PanasonicCloudAquarea` und ASC-Teil im IO entfallen ab v3.0; `_ASC`-Profile per `CompleteModuleUpdate()` im IO gelöscht.

## Befunde

| # | Art | Stelle | Befund | Status |
|---|-----|--------|--------|--------|
| 1 | Sicherheit | IO `do_HttpRequest()` | `CURLOPT_SSL_VERIFYPEER`/`VERIFYHOST` = `false`: Zertifikat wird nicht geprüft (API-Aufrufe mit Token). `accsmart.panasonic.com` liefert ein gültiges Zertifikat (curl-Test 05.12.2026) → Optionen entfernen. ASC-Login entfallen (v3.0). | behoben (v3.0) |
| 2 | Geheimnisse im Debug | IO, v. a. Login CC/ASC, `RefreshAccessToken_CC()`, `GetAccessToken_*()`, `ClearToken()`, `do_HttpRequest()` | Passwort (postfields/postdata), `code_verifier`, `code`, Access-/Refresh-Token, Cookies, Header `x-user-authorization-v2`/`x-cfc-api-key` im Klartext. → `MaskSecrets()` + `GetInformationFormAction(true)`. Sonderfälle s. u. | behoben (v3.0): `MaskDebug()` im IO (Passwort, gespeicherte Token, Felder `code`, `code_verifier`, `did`, `did_compat`, `wresult`, `wctx`), `GetInformationFormAction(true)`; HTML-Antwort in Schritt 3 nur noch mit Größe |
| 3 | Fehler | Device `UpdateStatus()` (Status und Energie) | `@json_decode()` liefert bei Fehler `null`, geprüft wird `=== false` → bei Fehler im IO wird weitergemacht: `device_options` mit Leerwerten überschrieben (Aktionen werden danach abgelehnt), `LastUpdate` gesetzt. Prüfung auf `is_array()`. | behoben (v3.0) |
| 4 | Fehler | Aquarea `UpdateStatus()` | Ergebnis ungeprüft, `$configuration` undefiniert. | entfällt (Aquarea entfernt, v3.0) |
| 5 | Fehler | Device `SetNanoeMode()` | `$map` undefiniert → Prüfung „nanoe nicht verfügbar“ greift nie; gemeint `$options['nanoe'] != 1`. | behoben (v3.0) |
| 6 | Fehler | Aquarea `LocalRequestAction('ControlDevice')` | Fehlschlag fällt in `CommonRequestAction()` durch. | entfällt (Aquarea entfernt, v3.0) |
| 7 | Robustheit | IO Login CC Schritt 1/5 | `$query['state']`/`$query['code']` ohne `isset()` (Warnung statt sauberer Fehlermeldung, z. B. bei falschem Passwort); Schritt 5 ohne Prüfung des HTTP-Codes. | behoben (v3.0): `isset()` für `state`/`code`; HTTP-Code in Schritt 5 bewusst weiter ungeprüft (nicht testbar ohne Login-Fehler) |
| 8 | Robustheit | IO Semaphore | Timeout 5 s, ein CC-Login sind bis zu 7 Aufrufe à 30 s → parallele Abrufe mehrerer Instanzen scheitern mit „unable to lock“ und liefern `null` (teils `return;` statt `return false;`). | teilweise (v3.0): `return false;` statt `return;`; Timeout bewusst unverändert |
| 9 | Sicherheit (gering) | IO `random_string()` | Kein Off-by-one (Vermutung aus todo.md unzutreffend), aber `rand()` für PKCE-`code_verifier` → `random_int()`. | behoben (v3.0) |
| 10 | Code-Stil | alle | `isset() ? :` statt `??`; ungenutztes `$vops`; leere `KR_READY`-Blöcke im IO; doppeltes `json_decode` (CC Schritt 7); Binär-Body wird in CC Schritt 3 trotzdem ausgegeben; `$_IPS['CallerID']` in `ForwardData()` wirkungslos; `GetGroups()` mit Default `''`. | behoben (v3.0); `GetGroups()`-Default bewusst belassen (Konfigurator prüft `is_array()`) |
| 11 | Timer bei Neustart | Device/Aquarea `MessageSink()` | Timer bei `KR_READY` auch für deaktivierte Instanzen gesetzt. | behoben (nächste Version) |
| 12 | README | Mindestversion | 6.0 statt 6.2 (`compatibility.version`). | behoben (nächste Version) |

## Entscheidungen zu `MaskSecrets()` (v3.0, Vorschlag umgesetzt)
- `code`, `code_verifier`, `did`, `did_compat`, `wresult`, `wctx` über `$fields`; Passwort und gespeicherte Token über `$secrets`.
- Header `Auth0-Client` wird mitmaskiert (Teilwort `auth`, Wert ist nur eine feste Client-Kennung) – hingenommen.
- Benutzername (Mail-Adresse) bleibt sichtbar; `state`, `x-client-id`, `code_challenge` sind keine Geheimnisse.

## Nicht zutreffend / in Ordnung
- Keine WebHooks, kein Symcon-OAuth → kein `Destroy()`-Aufräumen, keine OAuth-state-Prüfung nötig (Login bildet die App nach, `state` kommt direkt in der Antwort).
- `LogMessage()` nur „Instance has no active gateway“ – keine Geheimnisse.
- `ApiCallCollect()` speichert URLs ohne Query.
- README: Properties der Geräte-Instanz unvollständig (u. a. `with_energy`, `combine_fan_with_nanoe`, Verzögerungen, `log_no_parent`) – bei Gelegenheit ergänzen.

## Nachträge

- **07.12.2026, v3.0#1**: nur CHANGELOG (4× „API“ mit kyrillischem І). Kein Code geändert, WebHooks/OAuth unverändert.

## v3.1 (16.12.2026)
- Darstellungen (Ein/Aus als Schalter, Solltemperatur als Schieberegler mit Temperatur-Farbverlauf nach Vorlage des Benutzers), Symbole FanSpeed/AirflowVertical aus den Profilen des Benutzers, Panel „Protokollierung und Debug“, Mindestversion 8.0, CommonStubs `2c217dc`.
- WebHook-/OAuth-Prüfung: keine WebHooks, kein OAuth.
- Getestet: ips-test (Profil/Darstellung, Gerät aus/an), ips-prod Instanz 34435 mit Darstellungen.

## v3.1#1 (17.12.2026)
- Nur CommonStubs `f5f9bd2`. Keine WebHooks, kein OAuth.

- **18.12.2026, Nachtrag (`#n`)**: nur `Migrate()` (Voreinstellung `use_presentation` für bestehende Instanzen) und CommonStubs `2d6111f`; an WebHooks/OAuth nichts geändert, keine erneute Prüfung nötig. Auf ips-prod neu geladen, ohne Fehler.
