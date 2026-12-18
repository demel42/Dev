# Review

- **Letztes Review:** 27.11.2026, Nacharbeiten bis 06.12.2026 (v1.55)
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

## Erledigt in v1.55 (06.12.2026)

- Debug maskiert über `MaskDebug()` in `libs/local.php` (alle Instanzen): Tokens, Secret, `code`, Bild-`key`, Zugangsschlüssel im Pfad von `vpn_url`/`local_url` (32-Hex-Hash und `…,,`-Token); alle Datendumps; „Geheimnisse im Debug anzeigen“ in IO, Kamera, Rauchmelder, Person
- `LogMessage()` geprüft: keine Geheimnisse (URLs nur mit Home-/Geräte-IDs)
- Doppelter OAuth-Callback: `LogMessage()` nur ohne gültigen Token; `invalid_grant` beim Refresh → Token verworfen, `IS_NOLOGIN`
- IO: „Registrierte Webhooks anzeigen“ (mit zuletzt empfangenen Daten); Webhook-API-Antworten abgesichert
- Kamera: bei Aufruf per https (Connect `*.ipmagic.de`, `HTTPS`, `X-Forwarded-Proto`) immer VPN-URL – lokale http-URL wurde vom Browser blockiert (Mixed Content); Links des Moduls zeigen über `GetServerUrl()` immer auf Connect, daher praktisch immer VPN
- Kamera: `ipInCIDR()`/`determineIp()` mit `filter_var`, `false` nie lokal, XFF-Liste; Hook `/person` ohne ID → 404, unbekannter `result`-Modus → 400; leerer Zeitraffer verworfen; `html=` im Debug maskiert
- Kamera/Rauchmelder: Release-Timer bei deaktivierter Instanz gestoppt

## Bewusst offen / bei Bedarf

- Kamera: Bilder ohne `subevent_id` teilen sich `snapshot-.jpg`/`vignette-.jpg` – nur angehen, wenn falsche Bilder auffallen; NACamera-Vignette unter `vignette.url` (unsicher)
- Rauchmelder: PUSH ohne `device_id` von allen Instanzen verarbeitet – kein Gerät zum Testen
- Person: Porträt bei jeder Abfrage geladen – Cache später
- Config: Personen nicht im Konfigurator – richtig so (nur über Kamera-Instanz, nur mit Innenkamera; Original-App ebenso)
- IO: HTTP 409 gilt als Erfolg (wie Weather); Verbindung „über IP-Symcon Connect“ nicht funktionsfähig (Developer-Key wird genutzt, ohne Test nicht reparieren)
- Kamera: lokale URL bleibt (ohne Nutzen im Aufbau des Benutzers, Entfernen nur Aufräumen mit Reload)
- Debug ungeschützt (bewusst): Webhook-API-Antworten (nur Webhook-URLs), Zeitraffer-Binärdaten, externe IP/CIDRs

## Nachträge

- **07.12.2026, v1.55.1**: Fremdzeichen: Konstante `IS_PRODUCTMISSING`, README (2×), `docs/processStreamURL.php`. WebHooks/OAuth seit v1.55 unverändert.
- **07.12.2026, v1.55.2**: Erneuerung des Access-Token per eigenem Semaphor (`$this->TokenSemaphoreID`, `GetTokenSemaphoreTM()`; `SemaphoreID` bleibt für LastData); kein paralleles `AddWebhook` mehr bei KR_READY (Ursache 403 nach Neustart). WebHooks/OAuth geprüft: Hook-Code unverändert; beim OAuth-Login wird der Webhook jetzt in `FetchRefreshToken()` statt `FetchAccessToken()` registriert, Prüfungen (state, HMAC) unverändert.
- **07.12.2026, v1.55.2#1**: `docs/processUrlChanged.php` protokolliert die VPN-URL nicht mehr (Zugriff auf den Kamera-Stream), nur noch die Änderung. WebHooks/OAuth unverändert.
- **15.12.2026, v1.56**: Darstellungen statt Variablenprofilen (Kamera, Melder, Person; `ModuleVarProfile()` in `libs/local.php`, Aufrufe auf `CommonMaintainVariable()`, Standardprofile über CommonStubs `StandardProfile2Presentation()`), Übersetzung „letztes Ereignis“. WebHooks/OAuth: Hook- und OAuth-Code unverändert (nur `Create()`, `ApplyChanges()`-Variablenpflege, Formular angefasst).

- **15.12.2026, v1.56.1**: Variablenprofile nur noch ohne Darstellungen anlegen (`ApplyChanges()`, `ModuleVarProfileNames()`), IO/Konfigurator ohne `InstallVarProfiles()`; CommonStubs `4d5210d` (`DeleteVarProfiles()`). WebHooks/OAuth: unverändert. Löschfunktion auf ips-prod ohne Folgewarnungen.

- **18.12.2026, v1.57**: Panel „Protokollierung und Debug“ (IO, Camera, Detector, Person; `log_no_parent` dorthin), Experten-Bereich mit Modul-Informationen (auch Konfigurator), `Migrate()` in Camera/Detector/Person, Mindestversion 8.0, CommonStubs `2d6111f`. Vom Benutzer auf ips-prod geprüft. WebHooks/OAuth: `ProcessHookData()`/OAuth nicht angefasst – unverändert.
