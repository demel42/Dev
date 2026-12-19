# Review

- **Letztes Review:** 01.12.2026
- **Geprüfter Stand:** alle `module.php` (IO, Device, Config) inkl. `libs/local.php`; Stand v1.52 (`ce88abd`), Korrekturen im Arbeitsstand danach (offener CHANGELOG-Eintrag)
- **Umfang:** Logikfehler, Fehlerbehandlung bei API-Aufrufen, Timer

## Erledigt

- IO: `CheckModuleConfiguration()` (undefinierte `$connection_type`), `Call4AccessToken()` (`$jbody` statt `$jdata`)
- IO: Timer `UpdateData` – Start bei `KR_READY` nur bei gültigem Status, Stopp bei `IS_NOSYMCONCONNECT`, Neustart nach `OAuthStep2()`/`SetRefreshToken()`
- IO: `do_HttpRequest()` nutzt `curl_exec_timeout` (Formular-Minimum 1)
- Alle Module: API-/IO-Antworten abgesichert (`@json_decode((string) …)`, Status-/Schlüsselprüfung), `isset ? :` → `??`, `!` → expliziter Vergleich
- Device `ReceiveData()`: Alarm-Variablen bei Abbruch an der Station (statt `NAMain`), `Wunderground` nur falls vorhanden, kein `echo`
- Device: Wunderground überträgt Temperaturen ≤ 0 °C, `dateutc` in UTC
- Device: `ConvertWindDirection2Text()` ohne Float-Modulo (Deprecated unter PHP 8.x), `CalcAbsolutePressure()` ohne `echo`
- Device: fehlende Felder bei nicht erreichbaren Modulen (`wifi_status`, `rf_status`, `battery_vp`, `last_message`), doppelte Taupunkt-Berechnung entfernt
- Device-Hook: Abweisung bei deaktivierter Instanz, Pfad per `parse_url`
- IO: OAuth-`state` wird geprüft (1 h gültig, verbraucht erst nach erfolgreichem Token-Abruf – Callbacks können doppelt kommen, z. B. durch Link-Vorschau, `random_bytes` statt `random_string()` mit Off-by-one); Funktionen liegen in CommonStubs, andere Module mit Developer-OAuth (u. a. NetatmoSecurity, NetatmoAircare) können sie übernehmen

## Erledigt in v1.54 (05.12.2026)

- Debug maskiert (`MaskDebug()` = `MaskSecrets()` mit Feld `code`; Device: Wunderground-`PASSWORD` in der URL), „Geheimnisse im Debug anzeigen“ in IO und Device
- Refresh-Token ungültig (HTTP 400 `invalid_grant`) → Token verworfen, `IS_NOLOGIN`, Meldung im Log; HTTP-Fehler enthalten die Fehlerangabe von Netatmo
- Doppelter OAuth-Callback: `LogMessage()` nur ohne gültigen Token
- `LogMessage()` geprüft: keine Geheimnisse (URLs ohne Query, Wunderground ohne URL)

## Bewusste Entscheidungen

- Wunderground wird kaum noch genutzt (eigenes Symcon-Modul vorhanden) – nur Fehler behoben, keine Weiterentwicklung
- Webhook (`/webhooks/v1`): eigene Netatmo-App je Modul (DELETE löscht alle Webhooks der App); Fehler bei den Webhook-Abrufen setzen wie die übrigen HTTP-Abrufe den Instanzstatus (wiederholbar, die Abfrage läuft weiter)
- Webhook-Meldungen werden im IO in den letzten Stand von `getstationsdata` eingepflegt (Device unverändert); Tages-Min/Max werden nachgeführt, die Abfrage korrigiert sie
- Webhook: die Abfrage bei aktivem Webhook bleibt Notnagel mit 60 min (häufiger würde fehlende Push-Daten verdecken), auch wenn Netatmo nur einen Teil der Messungen meldet (siehe Offen)
- `docs/*.php` bzw. Beispielskripte nicht stilistisch angepasst

## Offen

- Webhook: Netatmo meldet nur etwa jede 4. Messung, unabhängig von Wertänderungen, nachts Lücken bis 2 h 41 min (01./02.12.2026); bei gleicher Messung sind die Werte identisch mit `getstationsdata`, außer Luftdruck (±0,1 hPa); Lautstärke wird aus `noise_avg` übernommen (mittlerer Schallpegel wie in der App), `noise_current` weicht ab. Intervall bleibt 60 min, weiter beobachten (Netatmo-Umstellung 1.3.2027)
- Webhook: `device_event` liefert die Messwerte von Basis- und Außenmodul (getestet 01.12.2026); Feldnamen von Wind-/Regenmesser und Innenmodul unbekannt (unbekannte Felder werden einmalig protokolliert)
- IO: HTTP 409 gilt als Erfolg (Bedeutung bei Netatmo unklar, läuft seit Jahren – bewusst so gelassen)
- IO: Verbindung „über IP-Symcon Connect“ weiterhin nicht funktionsfähig

## Nachträge

- **07.12.2026, v1.54.1**: Fremdzeichen: Konstante `IS_STATIONMISSING` (3 Stellen), README. WebHooks/OAuth seit v1.54 unverändert.
- **07.12.2026, v1.54.2**: Erneuerung des Access-Token per Semaphor (`$this->SemaphoreID`, `GetSemaphoreTM()`); kein paralleles `AddWebhook` mehr bei KR_READY (Ursache 403 nach Neustart). WebHooks/OAuth geprüft: `ProcessHookData()`/`/event` (HMAC) und `/oauth` (state) unverändert.

## v1.55 (14.12.2026)
- Darstellungen statt Variablenprofilen (NetatmoWeatherDevice); WebHook-Prüfung: Hooks (IO `/event`, `/oauth`, Device-Status) von der Änderung nicht berührt, Stand wie oben.

- **15.12.2026, v1.55.1**: Standardprofile über `CommonMaintainVariable()` (CommonStubs `a6483dc`, `StandardProfile2Presentation()`). WebHooks/OAuth: unverändert (nur Variablenpflege angefasst).

- **15.12.2026, v1.55.2**: Variablenprofile nur noch ohne Darstellungen anlegen (`ApplyChanges()`, `ModuleVarProfileNames()`), IO/Konfigurator ohne `InstallVarProfiles()`; CommonStubs `4d5210d` (`DeleteVarProfiles()`). WebHooks/OAuth: unverändert. Löschfunktion auf ips-prod ohne Folgewarnungen.

- **18.12.2026, v1.56**: Panel „Protokollierung und Debug“ (IO: API-Aufrufe, Geheimnisse; Device: Geheimnisse/Wunderground), Modul-Informationen im Experten-Bereich (IO, Device, Konfigurator neu mit Experten-Bereich), `Migrate()` im Device, Mindestversion 8.0, CommonStubs `2d6111f` (u. a. `CheckVarProfile4Value()` ohne Profil – WLAN-/Funk-/Batterietexte fehlten bei Darstellungen); `CompleteModuleUpdate()` legt Profile nur ohne Darstellungen an. Auf ips-prod geprüft (Texte wieder da). WebHooks/OAuth: `ProcessHookData()`/OAuth nicht angefasst (nur Create, Formular, Migrate) – unverändert.

- **19.12.2026, v2.0**: Umstellung auf `IPSModuleStrict` (Typangaben, `ConnectParent` entfernt, `ReceiveData`/`ForwardData` liefern immer String, `Login()` mit Vorgabe `''`), Mindestversion 8.2, CommonStubs `3547a24` (`CommonRegisterHook()`/`CommonRegisterOAuth()` nativ, alte Einträge der Instanz in WebHook-/OAuth-Control werden dabei entfernt – Vergleich mit/ohne `/hook/`). WebHooks/OAuth geprüft: Hook-Inhalte (`ProcessHookData()`: IO `/event` mit HMAC, `/oauth` mit state; Device-Status/Bilder) unverändert, nur die Registrierung ist jetzt nativ und flüchtig (bei Neustart neu, beim Löschen automatisch weg – auf ips-test getestet). Auf ips-prod: alte Einträge `NetatmoWeather`/`NetatmoWeatherIO` entfernt, Netatmo-Webhook (`/event`) und stündlicher Abruf laufen, Stationen bekommen Daten, keine Fehler.

- **19.12.2026, v2.0#1**: PHPStan (Level 5): `ReceiveData()` lieferte im Fehlerfall `-1` (unter Strict TypeError) → `''`; `RegisterPropertyInteger('UpdateDataInterval', '5')` → `5`. WebHooks/OAuth: nicht angefasst.
