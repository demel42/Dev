# Review

- **Letztes Review:** 29.11.2026
- **Geprüfter Stand:** v2.13.1 (Commit `e279748`), Schwerpunkt Änderungen seit v2.12
- **Umfang:** `Sipgate/module.php`, `libs/local.php`, `actions/*.json`, Übersetzungen, README, `library.json`

## Befunde

Status: offen / erledigt / verworfen

### Wichtig (Regressionen aus 2.13 / 2.13.1)

| # | Stelle | Befund | Status |
|---|--------|--------|--------|
| 1 | `do_HttpRequest()` | HTTP 204 (leerer Body) wird jetzt als `IS_INVALIDDATA` „no data“ gewertet → `SendSMS()` und `SetForwarding()` liefern immer `false` und setzen die Instanz auf Fehler | erledigt |
| 2 | `GetApiAccessToken()` | Ein vorübergehender Fehler beim Token-Refresh (5xx, Timeout) setzt `IS_NOLOGIN`. `UpdateData()` stoppt dann den Timer, bis `ApplyChanges` läuft, obwohl das Refresh-Token noch gültig ist | erledigt |
| 3 | `GetForwardings()` | Der `/` fehlt im Endpunkt → `/w0/phonelinesp0/forwardings` | erledigt |
| 4 | `toE164()` | Rückgabetyp `?string`, gibt aber `false` zurück → TypeError (strict_types). Ist außerdem als `Sipgate_toE164` öffentlich | erledigt |
| 5 | `ShowForwardings()` | Bei Classic `$phone['name']` statt `alias`; ruft bei Neo trotzdem `/w0/phonelines` auf | erledigt |
| 6 | `GetForwardings()` | `MaintainStatus(IS_ACTIVE)` überschreibt den Fehlerstatus (schon vorher vorhanden) | erledigt |

### Schon vorher vorhanden

| # | Stelle | Befund | Status |
|---|--------|--------|--------|
| 7 | `SendSMS()` | `substr($msg, 0, 160)` kann ein Mehrbyte-Zeichen zerschneiden → `json_encode` = `false` → TypeError in `strlen()`. Abhilfe: `mb_substr` | erledigt |
| 8 | `ProcessOAuthData()` | Liefert `GetApiRefreshToken()` `false`, wird das in `WriteAttributeString()` geschrieben (TypeError). Nach erfolgreichem Login wird der Update-Timer nicht gestartet | erledigt |
| 9 | `ShowCallList()` | Operator-Rangfolge: `'x=' . $muted ? 'true' : 'false'` → hängt immer nur „true“ an | erledigt |
| 10 | `TestAccount()` | `$msg = ...company` statt `.=` → Kopfzeile geht verloren | erledigt |
| 11 | `InitiateCall()` | Prüft die Antwort auf `status == ok` (nur bei 204). Laut Swagger-Spec antwortet Classic `/sessions/calls` mit 200 und `{sessionId}` → Ergebnis `false` trotz Erfolg. Neo `POST /calls`: 200 „Call initiated successfully“, Inhalt der Antwort nicht dokumentiert. Jetzt gilt jede erfolgreiche Antwort als Erfolg (ebenso bei `SetForwarding()`, PUT laut Spec 200 mit Inhalt); 200 ohne Inhalt bei POST/PUT gilt in `do_HttpRequest()` als ok | erledigt (Testanruf steht aus) |
| 12 | allgemein | `json_decode` ohne Prüfung (UpdateData, TestAccount, ShowHistory, ShowCallList …); `strtotime` = `false` → `date()` TypeError | erledigt (überall `@json_decode` + Prüfung, Felder per `GetArrayElem`/`??`, Listeneinträge per `(array)`; `TestAccount()` über Helfer `GetApiDataForPopup()`) |

### Tests (29.11.2026, Neo)

- erfolgreich: „Zugangsdaten überprüfen“ (inkl. Telefone über `/w0/devices`; nach dem Umbau für #12 erneut getestet: Kontodaten, Anschlüsse, Telefone), SMS senden, „Anruf-Historie anzeigen“, „aktuelle Anrufe anzeigen“
- Umleitungen anzeigen: Kanalliste über `/channels` funktioniert, `/channels/{id}/forwardings` liefert 404 „No static resource“. Diesen Endpunkt gibt es nicht.
- Laut `https://api.sipgate.com/v2/swagger.json` gibt es Umleitungen nur für Classic (`/{userId}/phonelines/{id}/forwardings`, „Legacy…“). Für Neo ist kein Endpunkt zum Lesen oder Setzen dokumentiert. → Umleitungen sind unter Neo derzeit nicht möglich (neuer Befund #13).
- offen: Umleitung setzen unter Classic. Achtung: `PUT` ersetzt alle Umleitungen des Anschlusses; der Testknopf verwendet immer `p0`.

| # | Stelle | Befund | Status |
|---|--------|--------|--------|
| 13 | `GetForwardings()`, `SetForwarding()`, `ShowForwardings()` | Unter Neo werden nicht vorhandene `/channels/…/forwardings`-Endpunkte aufgerufen → 404, Instanzstatus HTTP-Fehler | erledigt (bei Neo kein API-Aufruf: `false` bzw. Hinweis) |

### Kleinigkeiten / Doku

- `RegisterPropertyInteger('UpdateDataInterval', '24')`: String statt int.
- `Call4ApiAccessToken()`: Beim Refresh wird `refresh_token` zwingend verlangt, wird aber später als optional behandelt.
- Stilregeln: `isset() ? :` statt `??` (erledigt mit #12); `!isset` steht nur noch in CommonStubs.
- CommonStubs `GetArrayElem()`: Ist `$data` kein Array, kam `$data` selbst zurück statt `$dflt`. Erledigt in CommonStubs `4f74add`, in 2.13.2 übernommen; die anderen Module bekommen es erst, wenn sie bearbeitet werden.
- README: erledigt (Signatur `SetForwarding`, Hinweis „Umleitungen nur Classic“, Profil Float, Option API-Version, Mindestversion 6.2).

## Bewusste Entscheidungen

- #2: Schlägt der Token-Refresh fehl, bleibt der von `Call4ApiAccessToken()` gesetzte (wiederholbare) Status stehen, statt auf `IS_NOLOGIN` zu wechseln. `IS_NOLOGIN` gibt es nur noch, wenn kein Refresh-Token vorhanden ist oder der Erst-Login scheitert.
- HTTP 409 in `Call4ApiAccessToken()` wird nicht mehr gesondert behandelt, sondern gilt als `IS_HTTPERROR` (wiederholbar). Der alte Zweig (`$data = $cdata`) hatte keine Wirkung. Er stammt vermutlich aus Netatmos `do_HttpRequest()`, wo `$data` ein Referenz-Parameter ist. Für oauth.ipmagic.de ist keine Bedeutung von 409 bekannt. Das gilt unabhängig von Classic/Neo, weil der Token-Abruf nicht über die Sipgate-API läuft.
- `/w0/devices` funktioniert auch unter Neo (getestet am 29.11.2026, Instanz mit `api_version` = Neo) → wird in beiden Modi abgefragt. Merke: Am Präfix `w0` lässt sich nicht ablesen, ob eine Adresse nur unter Classic geht (`/w0/phonelines` geht nur unter Classic, `/w0/devices` in beiden Modi); im Zweifel testen.
- #4: `toE164()` ist jetzt `private` (Rückgabe `string|false`).
- `IS_NODATA` zählt in `CheckStatus()` jetzt als wiederholbar (wie die übrigen Kommunikationsfehler).

## Nachträge

- **07.12.2026, v2.14**: Refresh-/Access-Token, OAuth-Code, OAuth-Antwort und `Authorization`-Header im Debug über `MaskSecrets()` (12 Stellen), `GetInformationFormAction(true)`. `LogMessage()` bei fehlender HTTP-Statuszeile enthielt die komplette OAuth-Antwort (Tokens) → nur noch URL (aktuelles Log ohne Treffer). Übrige `LogMessage()` unkritisch (`print_r($context)` = Resource-ID, API-URL ohne Query). CommonStubs `7eea3f4`.
- **WebHooks/OAuth**: kein WebHook; Symcon-OAuth (`ProcessOAuthData()`), nur Debug geändert.

- **18.12.2026, v2.15**: Darstellungen (`use_presentation`, `Credit` als Wertanzeige aus `ModuleVarProfile('Sipgate.Currency')`), Profile nur ohne Darstellungen in `ApplyChanges()`, Panel „Protokollierung und Debug“, Modul-Informationen im Experten-Bereich, `Migrate()`, Mindestversion 8.0, CommonStubs `2d6111f`. ips-prod 44365: Migrate schrieb `false` (Log „Einstellungen gespeichert“ direkt nach Migrate), danach vom Benutzer umgestellt, Datenabruf ok. WebHooks/OAuth: `ProcessOAuthData()` nicht angefasst – unverändert. Offen weiterhin: Umleitung setzen unter Classic ungetestet.
