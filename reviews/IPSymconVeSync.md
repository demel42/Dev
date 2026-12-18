# Review

- **Letztes Review**: 03.12.2026
- **Geprüfter Stand**: `bc0b00a` (v1.12) + Fixes für v1.13, CommonStubs `7eea3f4` (aktualisiert von `6c96e44`)
- **Umfang**: `VeSyncIO`, `VeSyncConfig`, `VeSyncDevice` (`module.php`), `libs/local.php`, Übersetzungen, `library.json`, README

## Befunde

| # | Stelle | Befund | Schwere | Status |
|---|--------|--------|---------|--------|
| 1 | Device `SwitchPower()` u. a. | `$jdata != json_encode([])` (Array gegen String) immer `true` → Variable auch bei Fehlschlag gesetzt. | mittel | behoben: IO prüft `code`/`result.code` und liefert sonst `false`, Device prüft `is_array()` |
| 2 | IO `do_HttpRequest()` | `$resp` undefiniert statt `$jbody` → Token-Fehler nie erkannt. | mittel | behoben |
| 3 | IO `do_HttpRequest()` | Prüfung `json_decode() === false` (liefert `null`) → TypeError beim Rückgabetyp `array\|false`. | mittel | behoben |
| 4 | IO `GetDevices()` | Semaphore bei Fehler-Returns nicht freigegeben; fehlendes `return` bei ungültigem Format. | mittel | behoben |
| 5 | IO `CallBypassV2()` | Kein Neu-Login bei Token-Fehler; `return;` statt `false`; `method` doppelt; Payload ungeprüft. | gering | behoben (ein Wiederholungsversuch) |
| 6 | Debug IO | Token, md5-Passwort, `authorizeCode`, `bizToken` im Klartext. | gering | behoben: `MaskDebug()` → `MaskSecrets()`, `GetInformationFormAction(true)` |
| 7 | Device/IO | `json_decode()` von `SendDataToParent()`/`ForwardData()` ungeprüft. | gering | behoben; `UpdateStatus()` bricht ohne Gerätestatus ab |
| 8 | `DeviceType2Model()` | Debug gab `$model` statt `$deviceType` aus. | gering | behoben |
| 9 | IO | Schlüssel `expireѕ` mit kyrillischem „ѕ“. | Hinweis | behoben (`expires`, einmaliger Neu-Login) |
| 10 | IO | `parse_error()` unbenutzt; `$_IPS['CallerID'] = …` in `ForwardData()` wirkungslos. | Hinweis | behoben (entfernt) |
| 11 | Device | Debug-Label bei LightDetection, `SetSpeedLevel()` mit festem `'setLevel'`, `SetUpdateInterval()` `== ''`; Timer bei `KR_READY` trotz ungültigem Status. | Hinweis | behoben |
| 12 | Device `UpdateStatus()` | Pro Intervall und Gerät zusätzlich komplette Geräteliste (`GetDeviceDetails` → `GetDevices`) = 2 Cloud-Aufrufe. | Hinweis | behoben: Geräteliste 30 s im Buffer `DeviceListCache`, verworfen nach `set…`-Befehl; spart nur bei mehreren Geräten bzw. kurz aufeinanderfolgenden Abrufen (bei 1 Gerät/60 s kein Effekt) |
| 13 | Vital200S | im Konfigurator bekannt, im Device nicht unterstützt. | Hinweis | behoben (wie Vital100S, ungetestet) |
| 14 | Stil | `!`-Negationen, `isset() ? :`, „strenght“. | Hinweis | behoben |
| 15 | README/Repo | falsche Install-URL, doppeltes „Quellen“, Tippfehler, Historie im README, `.github/`, `build` = 0, fehlende Properties. | Hinweis | behoben: `CHANGELOG.md`, `.github/` entfernt, `build-init` → 38 |
| 16 | Device `SetWorkMode()` | Betriebsart „Aus“ sendet `workMode: off` → vom Gerät abgelehnt (`11000000` BYPASS_PARAMETER_INVALID); war bisher unbemerkt, weil jeder Befehl als Erfolg galt; bei ausgeschaltetem Gerät werden Einstellungen abgelehnt bzw. ignoriert. | gering | behoben: „Aus“ aus den Profilen (Update-Schritt 1.13), bei Power = aus alle Einstellungen gesperrt (WorkMode, SpeedLevel, DisplayMode, LightDetection; wie in der App, dort bleibt nur die Zeitsteuerung, die das Modul nicht unterstützt) über `AdjustActions()`/`CheckAction()`, Muster DysonDevice |

## Bewusste Entscheidungen

- Im Debug bleiben E-Mail-Adresse und `accountID` sichtbar (zur Fehlersuche nötig, kein Zugangsgeheimnis).
- Fehler eines Gerätes (z. B. offline) bei `bypassV2` setzen keinen Fehlerstatus am IO, nur Debug + `false` an das Device.
- Die Bezeichnung der WLAN-Variable ändert sich nur bei neu angelegten Variablen.

## Test (03.12.2026, Benutzer, Debug-Dateien IO + Device)

- Vital 100S, laut Cloud online. Geklappt: Anmeldung, Konfigurator, Anlegen des Device, Statusabruf (alle Werte inkl. RSSI).
- Antwortformat `bypassV2`: Abfragen liefern `result.result`, Befehle bei Erfolg nur `code` = 0 und `result.code` = 0 (ohne `result.result`, gesehen bei `setSwitch`). Fehler des Gerätes stehen in `result.code` (gesehen: `11000000` BYPASS_PARAMETER_INVALID) → wird erkannt, Variable bleibt unverändert.
- Erfolgsfall bestätigt: `setSwitch` (Power aus) → `code`/`result.code` = 0, folgender Status `powerSwitch: 0`. `setDisplay` bei ausgeschaltetem Gerät → `11005000` BYPASS_DEVICE_IS_OFF, korrekt abgelehnt (Text in `get_error_info()` war doppelt, korrigiert).
- Gerät aus: `setPurifierMode` mit echter Betriebsart (`sleep`) → Cloud meldet Erfolg (`code`/`result.code` = 0), das Gerät übernimmt den Modus aber nicht (nächster Status wieder `auto`). `workMode: off` → immer `11000000`, auch bei eingeschaltetem Gerät.
- Ablauf 10:06 (Power an, Stufe 3, Stufe 2, Modus auto, Power aus): alle Befehle erfolgreich, in der App bestätigt; Sperren/Freigeben der Variablen bei Power aus/an korrekt.
- Beobachtet 10:02: Nach schnell aufeinanderfolgenden Befehlen lieferte `getPurifierStatus` bis zu ≈ 1½ min einen veralteten Stand (Power wieder „an“ → Felder kurz freigegeben). Beim Ablauf 10:06 nicht aufgetreten. **Offen/beobachten**: ggf. nach einem Befehl den Wert der Variable für ≈ 2 min gegen den Status halten.
- Maskierung: im IO-Debug kein Token/Passwort im Klartext.
- Ungetestet: Neu-Login bei abgelaufenem Token, Vital 200S, Core-Modelle.

## Geprüft, ohne Befund

- `php -l`, JSON, `php-cs-fixer`, Übersetzungen (vollständig), Mindestversion 6.0 (README stimmt). Kein WebHook, kein OAuth → modulübergreifende TODOs zu Hooks/OAuth nicht betroffen.

## v1.14 (16.12.2026)
- Darstellungen, Panel „Protokollierung und Debug“, Mindestversion 8.0, CommonStubs `2c217dc` (`AdjustAction()` stellt die Darstellung mit um).
- WebHook-/OAuth-Prüfung: keine WebHooks, kein OAuth.
- Auf ips-prod mit neuer Instanz getestet (Gerät ohne Daten, da nicht erreichbar); Darstellung mit und ohne Aktion per Screenshot geprüft.
- Weiter offen: veralteter Status nach schnellen Befehlen (s. oben).

## v1.14#1 (16.12.2026)
- Nur interne Bereinigung (doppelt verschachtelte Abfrage um InstallVarProfiles() in ApplyChanges des Geräts). WebHook-/OAuth-Prüfung: weiterhin keine WebHooks, kein OAuth.

- **18.12.2026, Nachtrag (`#n`)**: nur `Migrate()` (Voreinstellung `use_presentation` für bestehende Instanzen) und CommonStubs `2d6111f`; an WebHooks/OAuth nichts geändert, keine erneute Prüfung nötig. Auf ips-prod neu geladen, ohne Fehler.
