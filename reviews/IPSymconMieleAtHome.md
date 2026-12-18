# Review

- Letztes Review: 03.12.2026 (ips-prod)
- Geprüfter Stand: v2.13 (`e9a8f7c`) + offene Änderungen (Device `MessageSink`, Splitter `ProcessOAuthData`)
- `php -l` und `php-cs-fixer` (dry-run): ohne Befund; alle JSON-Dateien gültig

## Befunde

| # | Modul | Befund | Status |
|---|-------|--------|--------|
| 1 | Splitter | `GetConfigurationForParent()`: `$access_token != []` (String gegen Array) ist immer wahr → SSE-IO wird auch ohne Token aktiv geschaltet und läuft in 401 | erledigt (2.14) |
| 2 | Splitter | `ApplyChanges()`: `ReadAttributeString('ApiRefreshToken') == ''` ist nie wahr (Attribut ist JSON) → Status „nicht angemeldet“ wird bei fehlendem Login nicht gesetzt; richtig wäre `GetRefreshToken()` | erledigt (2.14) |
| 3 | Splitter | `IM_CHANGESTATUS`: reagiert nur auf „IO wieder aktiv“ (Erneuerung nach 60 s), nicht auf den Fehler des IO (zentrale TODO-Liste, Muster AutomowerConnect v3.14 `ParentCheck()`) | erledigt (2.14) |
| 4 | Splitter | `RenewTimer` bleibt nach fehlgeschlagener Erneuerung auf dem alten Intervall – war der Token schon abgelaufen, sind das 100 ms (Dauer-Wiederholung) | erledigt (2.14) |
| 5 | Splitter | Geheimnisse im Debug: Access-/Refresh-Token im Klartext (`SetAccessToken`, `SetRefreshToken`), OAuth-`code`, Token-Antworten, `Authorization`-Header, `client_secret`/Passwort (Postdata Developer-Token), `GetConfigurationForParent` → `MaskSecrets()` + `GetInformationFormAction(true)` | erledigt (2.14) |
| 6 | Splitter | `Destroy()` mit `CleanupOAuth()` fehlt (zentrale TODO-Liste) | erledigt (2.14) |
| 7 | Splitter | KR_READY: `RegisterOAuth()`/`SetRefreshTimer()` auch bei deaktivierter bzw. ungültig konfigurierter Instanz | erledigt (2.14) |
| 8 | Splitter | `Client-Secret` als `ValidationTextBox` (im Formular lesbar) statt `PasswordTextBox` | erledigt (2.14) |
| 9 | Device | `CallAction()`/`CallProgram()`: `json_decode()` ungeprüft, `$jdata['Status']` bei leerer Antwort (Splitter inaktiv) → Warnung | erledigt (2.14) |
| 10 | Device | `ReceiveData()`: `json_decode()` ungeprüft; fehlt `Data`, wird `json_decode(0)` aufgerufen (strict_types → TypeError) | erledigt (2.14) |
| 11 | Device | `UpdateData()`: schlägt `queryEnabledActions()` fehl (`false`), werden die gespeicherten Aktionen überschrieben → Aktionen bis zum nächsten Abruf gesperrt | erledigt (2.14) |
| 12 | Device | KR_READY: besser auf `IS_ACTIVE` prüfen statt nur `module_disable` (sonst Timer auch bei ungültiger Konfiguration) | erledigt (2.14) |
| 13 | Splitter/Config | `json_decode()` ungeprüft (`DeveloperApiAccessToken`, `ReceiveData`, `ForwardData`, `TestAccess` → `count(null)` TypeError); Config: Gerätefelder ohne `GetArrayElem()` | erledigt (2.14) |
| 14 | alle | Kleinkram: `$_IPS['CallerID']` in `ForwardData` wirkungslos, `!`-Negationen, `isset ? :`, `Accept-Language` fest `de` statt Property `language`, `do_ActionCall()`/`do_ProgramCall()` identisch | erledigt (2.14) |
| 15 | Repo | kein `CHANGELOG.md` (Historie steht im README), `build` = 0 (Commits: 284) | erledigt (2.14) |
| 16 | README | Mindestversion 6.0 statt 6.2 (`library.json`); `SetTargetTemperature()`, `SetOperationMode()` fehlen in der Funktionsreferenz | erledigt (2.14) |

## Bewusste Entscheidungen

- `GetConfigurationForParent()` bleibt: die Werte des SSE-IO sind fest vorgegeben und im IO schreibgeschützt (wie AutomowerConnect).
- `Accept-Language` des SSE-IO aus der Spracheinstellung des Splitters (leer → `de`, wie bisher).
- IO-Fehler: Token < 15 min gültig → sofort erneuern; sonst 5 min auf Reconnect des IO warten, dann erneuern + IO neu aufsetzen (Neustart nur, wenn der Token unverändert blieb), Wiederholung 5/10/20/40/60 min. Die Erneuerung 60 s nach „IO wieder aktiv“ entfällt.
- Retry nach fehlgeschlagener Token-Erneuerung: 5 Minuten (`RenewTimer`); ohne Refresh-Token (OAuth) wird der Timer gestoppt.
- `do_ActionCall()`/`do_ProgramCall()` zu `do_PutCall()` zusammengelegt.

## Nachträge

- **07.12.2026, v2.14.1** (`046f482`): Splitter `do_HttpRequest()`: Token-Abruf `/thirdparty/token` hat `client_secret`/`username`/`password` in der Query; die URL stand bei jedem Fehler vollständig im Log und immer unmaskiert im Debug → Log nur noch Basis-URL ohne Query, Debug über `MaskSecrets()`. Aktuelles Symcon-Log ohne Treffer. GitHub-Action entfernt. Device: `LogMessage()` unkritisch.
- **WebHooks/OAuth**: kein WebHook; Symcon-OAuth (`ProcessOAuthData()`) seit dem Review (v2.14) unverändert.
- **15.12.2026, v2.15**: Device mit Darstellungen statt Variablenprofilen (Property `use_presentation`, Attribut `programs`); Profile als Definition in `libs/local.php`; `InstallVarProfiles()` nur ohne Darstellungen in `ApplyChanges()`, Splitter/Config ohne; Programmauswahl aus dem Attribut, Status-/Programmprüfung ohne Profil; Wert 0 (undefiniert) bei Aktion/Strom/Licht/Superfrost/Supercooling ohne Aktion als „-“ (`RefreshVariablePresentation()` nach `MaintainAction()`). Auf ips-prod alle Instanzen umgestellt, alle `MieleAtHome.*`-Profile per `DeleteVarProfiles()` gelöscht, Log ohne Warnung. **WebHooks/OAuth**: kein WebHook; `ProcessOAuthData()` unverändert (Splitter nur `InstallVarProfiles()` aus `Create()` entfernt).
- **17.12.2026, v2.16 (`b027bf0`)**: Developer-Zugang auf Authorization Code Grant beim neuen Miele-Provider (`auth.domestic.miele-iot.com/partner/realms/mcs`) umgestellt, da Miele den Password-Grant abgeschaltet hat (401 seit ca. 22.10.2026, Token-Refresh lief bis heute weiter). Properties `userid`/`password`/`vg_selector` entfernt; Formular: Panel „Protokollierung und Debug“, Info im Experten-Bereich; Mindestversion 8.0. **WebHooks/OAuth**: neuer WebHook aus Property `hook` (Standard `/hook/MieleAtHomeSplitter`, nicht im Formular; nur bei Developer registriert, sonst bzw. bei Änderung des Hooks abgemeldet über Attribut `RegisteredHook`; belegter/ungültiger Hook → Konfigurationsfehler; `Destroy()` → `CleanupHook()`) – geprüft: deaktiviert bzw. anderer Verbindungstyp → 404; nur exakter Pfad `…/oauth`, sonst 404; `state` per `CheckOAuthState()` vor jeder Verarbeitung (400 bei unbekannt/abgelaufen), nach Erfolg `ClearOAuthState()`; ohne `code` bzw. bei Fehler des Token-Abrufs bleibt ein gültiger Token samt Status erhalten (doppelter Callback); Token-Abruf unter Semaphore; `code`, `state`, `session_state`, `client_id`/`client_secret`, Tokens im Debug maskiert. Getestet auf ips-test (400/404/fehlender `code`/`invalid_client`) und ips-prod (Anmeldung erfolgreich, SSE verbunden, Token-Erneuerung per `refresh_token` 17:02 erfolgreich, neuer Refresh-Token gespeichert). `ProcessOAuthData()` (Symcon Connect) unverändert. Offen: Hook bleibt beim Löschen der Instanz stehen (`IPS_InstanceExists()` in `Destroy()` noch true, betrifft auch `CleanupOAuth()` und andere Module → todo).

- **18.12.2026, Nachtrag (`#n`)**: nur `Migrate()` (Voreinstellung `use_presentation` für bestehende Instanzen) und CommonStubs `2d6111f`; an WebHooks/OAuth nichts geändert, keine erneute Prüfung nötig. Auf ips-prod neu geladen, ohne Fehler.
