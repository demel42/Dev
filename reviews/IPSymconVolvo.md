# Review IPSymconVolvo

Stand: 18.12.2026 (Umstellung auf v1.6, erstes Review)

## Befunde und Umsetzung (v1.6)

- **Geheimnisse im Debug** (erledigt): VolvoIO gab Tokens, OAuth-Code, Header (Authorization, vcc-api-key, DPoP) und Token-Antworten im Klartext aus. Jetzt über `MaskSecrets()` (Feld `code`, `DPoP`, bekannte Werte); doppelte Ausgabe `response=` (Kopf+Rumpf) entfernt, `head`/`body` maskiert. Panel „Protokollierung und Debug“ mit Raw-Debug (`GetLoggingDebugFormElements(true)`). Login-Formular (Passwort) wurde schon vorher nicht ausgegeben; `page=` enthält nur pageId/loginAction/summary.
- **Geheimnisse im Log** (erledigt): `Call4ApiAccessToken()` schrieb bei fehlendem HTTP-Header die Antwort (`cdata`, Tokens) per `LogMessage()` ins Log; jetzt nur die URL. `file_get_contents() failed` ohne `print_r($context)`.
- **OAuth-Rückruf** (erledigt): `ProcessOAuthData()` verwarf ohne `code` bzw. bei Fehler die bestehende Anmeldung (wie AutomowerConnect vor v3.15). Jetzt `OAuthFailed()`: bestehender Refresh-Token bleibt, Status zurück. Symcon-OAuth (`oauth.ipmagic.de`), kein eigener Hook, `state` daher nicht nötig. Verbindungstyp OAuth ist ohnehin als „nicht funktionsfähig“ markiert.
- **Kind-Instanzen**: VolvoConfig/VolvoVehicle bekommen vom IO nur Nutzdaten (Fahrzeugliste, VIN, Zustände, Position) – keine Tokens/Keys; Debug dort unverändert.
- **WebHooks**: keine eigenen; nur Symcon-OAuth (`RegisterOAuth`), `CleanupOAuth()` in `Destroy()` vorhanden (10.0-Beta-Einschränkung siehe wissen.md).
- Developer-Anmeldung: Authorization Code + PKCE, DPoP-Schlüssel (PEM) im Attribut `ApiDpopKey`, wird nicht ausgegeben.
- Darstellungen nur in VolvoVehicle; IO und Konfigurator legen keine Profile mehr an. Befehls-Variablen (`Volvo.TriggerCommand`) über `AdjustAction()`.
- **Anmeldung** (erledigt, 18.12.2026): Volvo zeigt vor der Anmeldeseite eine Regionsauswahl (`pageId` `region-select`, Formularfeld `region` = `local` | `federated`); neue Property `volvoid_region` (Standard `local`). Mit echtem Konto auf ips-test getestet: Anmeldung mit OTP, Token-Abruf und „Zugang prüfen“ ok; `Authorization`/`vcc-api-key` im Debug maskiert, Tokens nicht im Debug.
- README-Fehler korrigiert (Aktualisierungsintervall Minuten/60).

## Hinweise

- ACL-Masken im Modulordner waren `r--`/`r-x` (früheres `chmod 644/755`), vom Benutzer am 18.12.2026 per Script korrigiert.
- Test: auf ips-test Profil/Darstellung (46 Variablen, hybrid) gleich bis auf Werte außerhalb der Texte; Formulare von IO, Konfigurator, Fahrzeug geprüft. Anmeldung/Abruf ohne Fahrzeug nur am IO testbar.

## Offen

- (keine)
