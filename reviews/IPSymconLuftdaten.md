# Review

- Letztes Review: 02.12.2026 (ips-prod)
- Geprüfter Stand: v1.24 (`67b75ad`) + offene Änderung `LuftdatenPublic/module.php` (MessageSink/KR_READY), CommonStubs `6c96e44`; Korrekturen in v1.25 (CommonStubs `7eea3f4`)

## Befunde

| # | Bereich | Befund | Status |
|---|---------|--------|--------|
| 1 | Local | `getIdents()` liefert `PMS_P0/P1/P2`, `HTU21D_temperature/_humidity`, `DS18B20_temperature`, die in `getIdentMap()` fehlen → Variablen werden nie angelegt, Werte nie gespeichert | erledigt (Einträge am Ende von `getIdentMap()`, damit sich Positionen nicht verschieben) |
| 2 | beide | `decodeData()` gibt unbekannte Werte per `echo` aus (Hook: landet in der HTTP-Antwort; Timer: Fehlermeldung im Log) → `SendDebug()` | erledigt (`SendDebug()`, kaputte Einträge werden übersprungen) |
| 3 | Local | Hook setzt bei jedem Empfang `IS_ACTIVE`, überschreibt also `IS_NOSENSOR`/`IS_INVALIDCONFIG` | erledigt (Hook verarbeitet nur bei gültigem Status, sonst 503; kaputte Daten → 400) |
| 4 | Local | WebHook ohne Absicherung (keine Methode-/Größenprüfung, kein Auth, Fehler ohne HTTP-Status 400); `print_r($_SERVER)` im Debug → `MaskSecrets()` | erledigt v1.25.1: optional Basic Auth (`hash_equals()`, 401), Warnung oben im Formular, nur POST (405), max. 16 KB (413), `MaskSecrets($_SERVER)`, `GetInformationFormAction(true)`; getestet 07.12.2026 |
| 5 | Public | `VerifyConfiguration()` vergleicht API-Typnamen (z. B. `PMS5003`, `DNMS`) mit `getSensors()` (`PMS`, `DNMS (Laerm)`) → falsche Meldung „mismatch“. Gegen API geprüft (02.12.2026): nur PMS betroffen (`PMS1003`…`PMS7003`), `DNMS (Laerm)` passt | erledigt (`PMS?003` wird vor dem Vergleich auf `PMS` abgebildet) |
| 6 | Public | Antwort nicht abgesichert: `$jdata[0]['sensor']…`, `$jdata[$idx]['sensordatavalues']`; `json_decode` ohne `@`/`is_array` | erledigt |
| 7 | Public | `sensor_id` ohne Validierung direkt in der URL → `validate` `^[0-9]+$` | erledigt (`validate` im Formular + Prüfung in `CheckModuleConfiguration()`) |
| 8 | Public | `'sensorѕ'` mit kyrillischem `ѕ` (U+0455) in Debug-Text und Übersetzungsschlüssel | erledigt |
| 9 | Local | Geänderter Hook-Pfad: alter Hook bleibt registriert (`UnregisterHook()` ab CommonStubs `7eea3f4`) | erledigt (`MaintainHook()`: fremde Pfade dieser Instanz → `CleanupHook()`; ohne CommonStubs-Update, dessen `UnregisterHook()` hat in `6c96e44` einen Fehler) |
| 10 | Repo | Build 0 statt 117/118 (`build-init` offen); `CHANGELOG.md` angelegt, Historie aus README verschoben | erledigt (Build 118, `CHANGELOG.md`) |
| 11 | README | Badge/Voraussetzungen 5.3 statt 6.2; `LuftdatenPublic_UpdateData()` existiert nicht mehr (private, `IPS_RequestAction`); Tippfehler (`WebHoom`, `Konfigurætion`, `Dien`, `ausgewähler`, `Standarwert`) | erledigt |
| 12 | Übersetzung | `LuftdatenLocal/translation.json` Zeile 7 mit Leerzeichen statt Tabs, `__elemets__` | erledigt |
| 13 | Public | offene Änderung: Timer bei KR_READY nur ohne `module_disable` – ok; besser `GetStatus() == IS_ACTIVE` (auch bei ungültiger Konfiguration kein Timer) | erledigt |
| 14 | Public | `IS_PAGENOTFOUND` ist nicht „retryable“: nach einem einmaligen 404 ruft die Instanz bis zum nächsten `ApplyChanges()` nicht mehr ab | erledigt (404 gilt als „retryable“) |

## Bewusste Entscheidungen

- (noch keine)

## Beobachtung

- 02.12.2026: data.sensor.community antwortet häufig erst nach > 15 s oder gar nicht (curl-Timeout 30 s → `IS_SERVERERROR`, Warnung im Log, nächster Timer-Lauf versucht erneut). Testinstanzen: 46041 (öffentlicher Sensor), 46566 (lokale Station, Debug in `/var/log/symcon/debug_46566.log`). Lokale Station liefert zusätzlich `interval` (wird ab v1.25 ignoriert).

## Nachträge

- **07.12.2026, v1.25.1** (`b652ccf`): Befund 4 erledigt (s. o.), GitHub-Action entfernt. `LogMessage()` (LuftdatenPublic) geprüft: öffentliche Sensor-URL ohne Key – nichts zu tun.

## v1.26 (17.12.2026)
- Darstellungen (Wertanzeige; Temperatur ohne rote Schrift, dBm über CommonStubs), Panel „Protokollierung und Debug“ (Local: Unmaskieren WebHook-Passwort), Experten-Bereiche, Mindestversion 8.0, CommonStubs `7d761d1`.
- WebHook-/OAuth-Prüfung: WebHook (`ProcessHookData()`) unverändert, kein OAuth. Beobachtung: WebHooks gelöschter Testinstanzen blieben auf ips-test stehen (Destroy/CleanupHook, s. todo).

- **18.12.2026, Nachtrag (`#n`)**: nur `Migrate()` (Voreinstellung `use_presentation` für bestehende Instanzen) und CommonStubs `2d6111f`; an WebHooks/OAuth nichts geändert, keine erneute Prüfung nötig. Auf ips-prod neu geladen, ohne Fehler.
