# Review

- **Letztes Review:** 27.11.2026, Nacharbeiten bis 29.11.2026
- **Geprüfter Stand:** alle `module.php` (IO, Camera, Detector, Person, Config) inkl. `libs/local.php`; Arbeitsstand um v1.53 (`b9f451c`), Korrekturen im Arbeitsstand danach (offener CHANGELOG-Eintrag)
- **Umfang:** Logikfehler, Fehlerbehandlung bei API-Aufrufen, Timer

## Erledigt

- IO: Timer `UpdateData` – kein Dauerlauf im Sekundentakt bei ungültiger Konfiguration (Start bei `KR_READY` nur bei gültigem Status), Neustart nach Login/Refresh-Token, Stopp auf allen Abbruchpfaden von `ApplyChanges`
- IO: `ProcessHookData()` – Abweisung bei deaktivierter Instanz, `$func` per `parse_url` (OAuth-Callback mit Query-String)
- IO: OAuth-`state` wird geprüft (CommonStubs `GetOAuthState()`/`CheckOAuthState()`/`ClearOAuthState()`, 1 h gültig, verbraucht erst nach erfolgreichem Token-Abruf – Callbacks können doppelt kommen, z. B. durch Link-Vorschau); fehlgeschlagener Login ändert den Status nicht bei gültigem Access-Token
- IO: `do_HttpRequest()` nutzt `curl_exec_timeout` (Formular-Minimum 1); `ClearLastData()` ohne Angabe = alle Teile
- IO: `Call4AccessToken()` (`$jbody` statt `$jdata`); `do_AddWebhook()` registriert nach DELETE neu
- Alle Module: API-/IO-Antworten abgesichert (`@json_decode((string) …)`, Status-/Schlüsselprüfung), `isset ? :` → `??`
- Camera: Zeitraffer-Uhrzeit, `$cur_persons`-Tippfehler, `SetTimer()` (immer neu berechnet, heute/morgen, Zeitumstellung), Bereinigung bei fehlendem/nicht gemountetem Verzeichnis, Bild-Download mit Timeout und Content-Type-Prüfung, `DimLight()` mit Statusprüfung
- Detector: Ereignisse aus `events.homes`, Soundtest-Fehler, Akku-Status (0 = low, 1 = very low), `Muted` nach Neustart (`RestoreMuteRelease()`)
- Camera/Detector: fehlende WLAN-Stärke ≠ „hoch“, `*2Text()`-Funktionen liefern wieder Text; tote Funktionen entfernt (`GetHomeStatus`, `GetHomeData`, `build_url`, `build_header`)

## Bewusste Entscheidungen

- Camera `determineLocalUrl()`: `$is_local = true` bleibt – das `is_local`-Signal von Netatmo ist unzuverlässig (kommentiert)
- IO `UpdateData()`: der „skip“-Pfad bei ungültigem Status bleibt; die Ursache (Timer-Start in `MessageSink`) wurde behoben
- Person: Formular-Element `module_disable` auskommentiert, Eigenschaft bleibt
- IO `CyclicUpdateData()`: auskommentiert, gehört zum laufenden Webhook-Umbau
- Person `SwitchPresence()`: Rückgabe weiterhin `'ok'`/`'fail'`, `false` ohne gültige Antwort (Skript-Kompatibilität)
- Bild-Download: geprüft wird der Content-Type (`image/*`), nicht der HTTP-Code; ohne Content-Type wird gespeichert; Timeout fest 15 s
- Person: `PresenceAction` ist eine Aktionsvariable („Anwesenheit ändern“) und bietet bei Abwesenheit „zu Hause“ an – gewollt
- `docs/*.php` (Beispielskripte) nicht stilistisch angepasst
- Netatmo-Webhook-API (`/webhooks/v1`): DELETE löscht alle Webhooks der App (nur der eigenen Client-ID, bestätigt 05.12.2026 mit Aircare/Weather), eine URL darf nur einmal per POST registriert werden; die alte API soll laut Netatmo im Frühjahr 2027 entfallen

## Offen

- IO: keine Anzeige der registrierten Webhooks (Weather/Aircare: „Registrierte Webhooks anzeigen“ mit zuletzt empfangenen Daten) – Benutzer-Hinweis 05.12.2026
- IO `OAuthStep2()`: bei doppeltem Callback (Code schon eingelöst, HTTP 400 `invalid_grant`) trotzdem `LogMessage()`-Warnung; `LogMessage()` nur ohne gültigen Token (Muster NetatmoAircare v1.19)
- IO `do_AddWebhook()`/`DropWebhook()`: `status`/`body`/`url` ungeprüft (Webhook-Umbau)
- IO: ungültiger Refresh-Token (HTTP 400) führt zu endlosen Wiederholungen statt `IS_NOLOGIN`; HTTP 409 gilt als Erfolg
- IO: Tokens im Klartext im Debug
- IO: Verbindung „über IP-Symcon Connect“ weiterhin nicht funktionsfähig (Statuscodes in `Call4AccessToken()` vertauscht)
- Camera Hook: `/person` ohne ID (`file_exists(null)`), unbekannter `result`-Modus (`$err` undefiniert)
- Camera: `ipInCIDR(false)` bei fehlgeschlagener DNS-Auflösung; CIDR-/IP-Regex ungenau
- Camera: Benachrichtigungen ohne `subevent_id` teilen sich `snapshot-.jpg`/`vignette-.jpg`; NACamera-Vignette unter `vignette.url` gesucht (unsicher)
- Camera: Zeitraffer-Download (120 s) ohne Prüfung auf leere Antwort
- Camera/Detector: Release-Timer werden bei deaktivierter Instanz nicht gestoppt
- Detector: PUSH ohne `device_id` wird von allen Melder-Instanzen verarbeitet (unsicher, ob vorkommend)
- Person: Porträt wird bei jeder Abfrage geladen
- Config: Person-Instanzen werden im Konfigurator nicht angeboten
