# Review

- Letztes Review: 03.12.2026 (ips-prod)
- Geprüfter Stand: v3.13 (`47d881b`) + offene Änderungen (Device `MessageSink`, Splitter `ProcessOAuthData`)
- `php -l` und `php-cs-fixer` (dry-run): ohne Befund; alle JSON-Dateien gültig
- Test mit dem Mäher (Push-Events, Aktionen) steht aus – Winterpause; zur nächsten Saison prüfen, v. a. Befunde 1, 10, 11

## Befunde

| # | Modul | Befund | Status |
|---|-------|--------|--------|
| 1 | Device | `DecodeAttributes()`: `$mower_activity` ist nur gesetzt, wenn `mower` im Datensatz ist; ein `planner-event-v2` bei Status RESTRICTED führt zu „Undefined variable“ | erledigt (3.14): gespeicherter Wert `MowerActivity` statt `$mower_activity` |
| 2 | Device | `SetUpdateInterval()`: `WriteAttributeString()` bekommt ein `int` (strict_types) – wahrscheinlich TypeError bei der Aktion „Intervall setzen“ | erledigt (3.14) |
| 3 | Splitter | `RenewTimer` bleibt nach fehlgeschlagener Erneuerung auf dem alten Intervall – war der Token schon abgelaufen, sind das 100 ms (Dauer-Wiederholung) | erledigt (3.14) |
| 4 | Splitter | `do_ApiCall()` setzt nach `do_HttpRequest()` immer `IS_ACTIVE` und überschreibt damit den gerade gesetzten Fehlerstatus | erledigt (3.14) |
| 5 | Splitter | `DeveloperApiAccessToken()` und `do_HttpRequest()` nutzen fest `CURLOPT_TIMEOUT 30` statt `curl_exec_timeout`; Semaphore-Zeit passt dann nicht | erledigt (3.14) |
| 6 | Splitter | `TestAccount()`: `$msg =` statt `.=` in der Schleife – nur der letzte Mäher wird angezeigt | erledigt (3.14) |
| 7 | Splitter | Geheimnisse im Debug (Bearer-Token, Refresh-Token, OAuth-`code`, `client_secret`, Passwort, `X-Api-Key`, Token-Antworten) → `MaskSecrets()` + `GetInformationFormAction(true)` (CommonStubs-Update nötig) | erledigt (3.14) |
| 8 | Splitter | `Destroy()` mit `CleanupOAuth()` fehlt (zentrale TODO-Liste) | erledigt (3.14) |
| 9 | Splitter | WebSocket-IO mit `VerifyCertificate => false` (Bearer-Token geht ohne Zertifikatsprüfung raus) | umgesetzt (3.14): `true`; Zertifikat wird akzeptiert (Splitter und IO, 03.12.2026), weiter beobachten – früher gab es gelegentlich Zertifikatsprobleme |
| 10 | Device | `headLights-event-v2`: laut Kommentar Feld `headLight`, ausgewertet wird `settings.headlight.mode` – gegen echtes Event prüfen | erledigt (3.14): beide Schreibweisen (`headlight`/`headLight`) werden ausgewertet |
| 11 | Device/Config | `json_decode()` ohne Prüfung (`MowerCmd`, `ReceiveData`-Buffer, Event-Felder `cuttingHeight`/`position`); Config: `$mowers['data']` ungeprüft | erledigt (3.14) |
| 12 | Device | `MessageSink` (KR_READY): besser auf `IS_ACTIVE` prüfen statt nur `module_disable` (sonst Timer auch bei ungültiger Konfiguration) | erledigt (3.14), auch im Splitter (dort zusätzlich Token-Erneuerung) |
| 13 | alle | Kleinkram: `$_IPS['CallerID']` in `ForwardData` wirkungslos, `Setvalue`, `if (!$isWorking)`, unbenutztes `$wasWorking`/`$access_token`, `$enableStart = true` überschreibt Logik | erledigt (3.14); `$enableStart = true` bewusst belassen (Start immer möglich), kommentiert |
| 14 | Repo | kein `CHANGELOG.md` (erledigt: aus README ausgelagert), `build` = 0 bei 255 Commits (`build-init` offen) | erledigt (3.14): `CHANGELOG.md` angelegt, `build-init` → 256 |
| 15 | README | Mindestversion 6.0 statt 6.2 (`library.json`); Defaults Device (`update_interval` 60, `with_gps` true) falsch; Splitter-Aktionen unvollständig | erledigt (3.14) |

| 16 | Splitter | Bei `IM_CHANGESTATUS` (`$data[0]` = neu, nachgewiesen 03.12.2026) wurde nur auf „IO wieder aktiv“ reagiert (Token-Erneuerung nach 60 s), nicht auf den Fehler des IO → Verbindung hing bis zum regulären `RenewTimer` | erledigt (3.14): `ParentCheck`-Timer, Modul-Aktivitäten; im Betrieb noch zu beobachten |

| 17 | Splitter | `IM_CHANGESTATUS` auch ohne echten Wechsel (`[0] == [1]`, z. B. nach `IPS_ApplyChanges()` des IO) → überflüssiger Eintrag in den Modul-Aktivitäten | erledigt (3.14#1) |

## Bewusste Entscheidungen

- `GetConfigurationForParent()` bleibt: die Werte des WebSocket-IO (URL, Header, Zertifikatsprüfung, Aktiv) sind fest vorgegeben und im IO bewusst schreibgeschützt – der Anwender muss sich um nichts kümmern.
- `MaskSecrets()` maskiert auch `Authorization-Provider: husqvarna` (Teilwort `auth`) – harmlos, belassen.
- IO-Fehler: Token < 15 min gültig → sofort erneuern; sonst 5 min auf Reconnect des IO warten, dann erneuern + IO neu aufsetzen, Wiederholung 5/10/20/40/60 min. Die Erneuerung 60 s nach „IO wieder aktiv“ entfällt.
- Retry nach fehlgeschlagener Token-Erneuerung: 5 Minuten (`RenewTimer`); ohne Refresh-Token (OAuth) wird der Timer gestoppt.
| 18 | Splitter | `ProcessOAuthData()`: Aufruf des OAuth-Endpunkts über Connect ohne bzw. mit ungültigem `code` verwarf Access- und Refresh-Token (Instanz „nicht angemeldet“) – Störung von außen möglich, kein Datenabfluss; gefunden 07.12.2026 bei der WebHook-Prüfung (Modul hat sonst keinen Hook) | erledigt (3.15): bestehende Anmeldung bleibt, vorheriger Status wird wiederhergestellt, Vermerk in den Modul-Aktivitäten; ungetestet (kein echter Fehl-Rückruf) |

## Nachträge

- **07.12.2026, v3.15#1**: Fremdzeichen/Tippfehler in den Kopfkommentaren von `docs/*GoogelMaps.php`. Nur Doku-Beispiele, OAuth-Rückruf seit v3.15 unverändert.

### 16.12.2026 – Darstellungen und neues Formular-Panel (ips-prod)
- Umstellung auf Darstellungen (13 Profile → `ModuleVarProfile()`, 22 Variablen über `CommonMaintainVariable()`, Gesamtzeiten in Stunden „… h“), Panel „Protokollierung und Debug“, Dialoge im Experten-Bereich; CommonStubs `4637ba2`.
- Vergleich Profil/Darstellung auf ips-test: alle gültigen Werte gleich. Mäher-Instanz auf ips-prod umgestellt (Screenshot ok); Geheimnisse im Debug am Splitter vom Benutzer geprüft (unmaskiert/maskiert ok).
- WebHook/OAuth: `ProcessOAuthData()` unverändert (Stand 3.15, Befund 18); keine WebHooks.

## v3.16.1 (17.12.2026)
- Fix: „unknown error-code“ bei Darstellungen (CommonStubs `f5f9bd2`), Mindestversion 8.0. WebHook-/OAuth-Prüfung: Code der Hooks/OAuth unverändert seit v3.16-Prüfung.

- **18.12.2026, Nachtrag (`#n`)**: nur `Migrate()` (Voreinstellung `use_presentation` für bestehende Instanzen) und CommonStubs `2d6111f`; an WebHooks/OAuth nichts geändert, keine erneute Prüfung nötig. Auf ips-prod neu geladen, ohne Fehler.
