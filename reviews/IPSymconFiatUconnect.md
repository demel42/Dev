# Review IPSymconFiatUconnect

- Letztes Review: 05.12.2026 (Stand v1.10 + lokale Änderungen, CommonStubs `7eea3f4`)
- Auf `ips-prod` keine Instanz vorhanden – Tests nur mit Konto/Fahrzeug des Benutzers möglich.

## Befunde

| # | Befund | Status |
|---|--------|--------|
| 1 | Geheimnisse im Debug: Passwort (Postfields `accounts.login`), `login_token`, `id_token`, Cognito-Token, AWS-Credentials (`AccessKeyId`, `SecretKey`, `SessionToken`, auch in `GetApiSettings()`), Header `x-amz-security-token`/`Authorization`, Cookies, PIN (base64) und PIN-Token in `DeepRefresh()` → `MaskSecrets()` + `GetInformationFormAction(true)`. Sonderfälle: Cookie-Liste als Array, `Logins => ['cognito-identity.amazonaws.com' => <token>]` (kein Feldname) → `$secrets`; `pin` → `$fields` | behoben (nächste Version) |
| 2 | `DeepRefresh()`: `$token = $jbody['token']` auch im Fehlerfall (Warnung, bei curl-Fehler `$jbody` undefiniert) | behoben (nächste Version) |
| 3 | `CallApi()`: Ergebnis von `GetApiSettings()` nicht geprüft → bei fehlgeschlagenem Login Warnungen/TypeError | behoben (nächste Version) |
| 4 | `ApplyChanges()` ruft `OverwriteUpdateInterval()` → per Aktion gesetztes Intervall geht bei jedem Speichern/Reload verloren; Panasonic: `SetUpdateInterval()` | behoben (nächste Version) |
| 5 | `OverwriteUpdateInterval()`: Zahl an `WriteAttributeString()` → `(string)` | behoben (nächste Version) |
| 6 | `random_string()`: `rand(0, strlen)` eins zu weit (leeres Zeichen möglich), kein `random_int` | behoben (nächste Version) |
| 7 | `UpdateStatus()`: `$jdata['vehicles']`, `$vehicle['vin']` ungeprüft | behoben (nächste Version) |
| 8 | `GetApiSettings()`: `json_decode` ungeprüft, Debug-Text „AccessToken“ falsch | behoben (nächste Version) |
| 9 | Ident `ClearToken` läuft auch bei deaktivierter Instanz (vor der Inaktiv-Prüfung) → `Login()` setzt Status aktiv | behoben (nächste Version) |
| 10 | `accounts.getJWT`: Parameter `'format='` (Tippfehler, ergibt `format==json`) – Korrektur ändert den API-Aufruf, nur mit Test | zurückgestellt (ohne Test nicht änderbar) |
| 11 | Code-Stil: `isset ? :` (2×), `json_decode` ohne `@`/`(string)`, `preg_match(...) == false` | behoben (nächste Version) |
| 12 | README: Signatur `?int $Minutes`, Tippfehler „Aktualisierumgsintervall“ | behoben (nächste Version) |

## Zurückgestellt bis zu einem Test mit echtem Konto
Vergleich mit ioBroker.fiat (https://github.com/TA2k/ioBroker.fiat, 0.0.11 vom 28.06.2026 „latest API changes“, Endpunkte und Keys identisch):
- #10: ioBroker ruft `accounts.getJWT` mit `format=json` auf → `'format='` ist sicher ein Tippfehler.
- Cookies: ioBroker schickt zusätzlich die Cookies aus der Antwort von `accounts.login` (z. B. `glt_*`) an `getJWT` („so getJWT sees the full session“), zusammengefasst in **einer** `Cookie:`-Zeile; bei Fehler 400006 fehlt laut ioBroker das GMID-Cookie. Unser Modul schickt nur die Cookies aus `webSdkBootstrap`, je Cookie eine Header-Zeile. Möglich, dass der Login seit 2026 deshalb scheitert.
- Umsetzen, sobald jemand mit Fiat-Konto testen kann (oder sich ein Nutzer mit Login-Fehler meldet).

## Geprüft ohne Befund
- `LogMessage()`: keine Verwendung.
- Kein WebHook, kein OAuth.
- Timer bei Neustart: KR_READY nutzt `SetUpdateInterval()` (behoben vor dem Review, wie Panasonic).
- Mindestversion README = `compatibility.version` (6.0).

## Bewusste Entscheidungen
- Debug: im Normalfall maskiert (`MaskDebug()` = `MaskSecrets()` mit PIN base64 und Cognito-Token als `$secrets`, Feld `pin`), Cookie-Liste nur mit Namen; volle Ausgabe nur bei „Geheimnisse im Debug anzeigen“ (`GetUnmaskSecretsUntil() > 0`). Maskierung offline geprüft (05.12.2026), nicht mit echten Daten.
- UID und VIN (in URL-Pfaden) gelten nicht als Geheimnis, werden nicht maskiert.
- Feste API-Keys der App (`x-api-key`, `APIKey`) werden mitmaskiert (stehen ohnehin im Quelltext).

## Nachträge

- **07.12.2026, v1.11 (amend, `b75ac06`)**: Fremdzeichen in `actions/resetUpdateInterval.json` („Standardwert“). v1.11 war seit 05.12. committet, aber nicht gepusht.
- **WebHooks/OAuth**: keine.

- **18.12.2026, v1.12 (`dbb69b4`)**: Darstellungen (`ModuleVarProfile()`, 9 Profile inkl. Text-Profil `Fiat.ChargingStatus`), Profile nur ohne Darstellungen, `Migrate()`, Panel „Protokollierung und Debug“ mit Raw-Debug (ersetzt `GetInformationFormAction(true)`), Mindestversion 8.0, CommonStubs `2d6111f`. Test auf ips-test ohne Konto (14 Variablen): gleich bis auf Werte außerhalb der Texte (Text-Profil zeigt bei unbekanntem Wert „N/A“, die Darstellung den Wert selbst; Integer −1). Formular geprüft. **WebHooks/OAuth**: keine. Kein Login-Test möglich (kein Konto).

- **19.12.2026, Umstellung auf IPSModuleStrict (Major-Release)**: Signaturen/Rückgabetypen, Mindestversion 8.2, CommonStubs `3547a24`; PHPStan Level 5 ohne Befunde zu Rückgabe-/Argumenttypen; auf ips-test (neue Instanz, Formular, ApplyChanges) und ips-prod (Neuladen, Betrieb, Funktionstest durch den Benutzer) geprüft. WebHooks/OAuth: keine.
