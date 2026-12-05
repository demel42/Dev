# Review IPSymconFiatUconnect

- Letztes Review: 05.12.2026 (Stand v1.10 + lokale Änderungen, CommonStubs `7eea3f4`)
- Auf `ips-prod` keine Instanz vorhanden – Tests nur mit Konto/Fahrzeug des Benutzers möglich.

## Befunde

| # | Befund | Status |
|---|--------|--------|
| 1 | Geheimnisse im Debug: Passwort (Postfields `accounts.login`), `login_token`, `id_token`, Cognito-Token, AWS-Credentials (`AccessKeyId`, `SecretKey`, `SessionToken`, auch in `GetApiSettings()`), Header `x-amz-security-token`/`Authorization`, Cookies, PIN (base64) und PIN-Token in `DeepRefresh()` → `MaskSecrets()` + `GetInformationFormAction(true)`. Sonderfälle: Cookie-Liste als Array, `Logins => ['cognito-identity.amazonaws.com' => <token>]` (kein Feldname) → `$secrets`; `pin` → `$fields` | offen |
| 2 | `DeepRefresh()`: `$token = $jbody['token']` auch im Fehlerfall (Warnung, bei curl-Fehler `$jbody` undefiniert) | offen |
| 3 | `CallApi()`: Ergebnis von `GetApiSettings()` nicht geprüft → bei fehlgeschlagenem Login Warnungen/TypeError | offen |
| 4 | `ApplyChanges()` ruft `OverwriteUpdateInterval()` → per Aktion gesetztes Intervall geht bei jedem Speichern/Reload verloren; Panasonic: `SetUpdateInterval()` | offen |
| 5 | `OverwriteUpdateInterval()`: Zahl an `WriteAttributeString()` → `(string)` | offen |
| 6 | `random_string()`: `rand(0, strlen)` eins zu weit (leeres Zeichen möglich), kein `random_int` | offen |
| 7 | `UpdateStatus()`: `$jdata['vehicles']`, `$vehicle['vin']` ungeprüft | offen |
| 8 | `GetApiSettings()`: `json_decode` ungeprüft, Debug-Text „AccessToken“ falsch | offen |
| 9 | Ident `ClearToken` läuft auch bei deaktivierter Instanz (vor der Inaktiv-Prüfung) → `Login()` setzt Status aktiv | offen |
| 10 | `accounts.getJWT`: Parameter `'format='` (Tippfehler, ergibt `format==json`) – Korrektur ändert den API-Aufruf, nur mit Test | offen, Hinweis |
| 11 | Code-Stil: `isset ? :` (2×), `json_decode` ohne `@`/`(string)`, `preg_match(...) == false` | offen |
| 12 | README: Signatur `?int $Minutes`, Tippfehler „Aktualisierumgsintervall“ | offen |

## Geprüft ohne Befund
- `LogMessage()`: keine Verwendung.
- Kein WebHook, kein OAuth.
- Timer bei Neustart: KR_READY nutzt `SetUpdateInterval()` (behoben vor dem Review, wie Panasonic).
- Mindestversion README = `compatibility.version` (6.0).

## Bewusste Entscheidungen
- UID und VIN (in URL-Pfaden) gelten nicht als Geheimnis, werden nicht maskiert.
- Feste API-Keys der App (`x-api-key`, `APIKey`) werden mitmaskiert (stehen ohnehin im Quelltext).
