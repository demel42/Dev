# Review

- **Letztes Review**: 02.12.2026
- **Geprüfter Stand**: `34964ac` (v1.17) + offene Änderungen (Fix KR_READY, CommonStubs `7eea3f4`)
- **Umfang**: `Icinga2/module.php`, `libs/local.php`, Übersetzungen, `module.json`/`library.json`, README; nicht: Beispiele unter `docs/`

## Befunde

| # | Stelle | Befund | Schwere | Status |
|---|--------|--------|---------|--------|
| 1 | `do_HttpRequest()` | API-Passwort im Klartext im Debug (`auth=user:password`). | hoch | behoben: `MaskSecrets()`, Schalter über `GetInformationFormAction(true)` |
| 2 | `ProcessHookData()` | `$_SERVER` komplett im Debug, inkl. `PHP_AUTH_PW`/`HTTP_AUTHORIZATION`. | hoch | behoben: `MaskSecrets()` (maskiert auch `PHP_AUTH_USER`, da „auth“ im Namen) |
| 3 | `ProcessHookData()` | Vergleich Benutzer/Passwort mit `!=`: nicht zeitkonstant, bei numerischen Strings lose (`"1e3" == "1000"`). | mittel | behoben: `hash_equals()` |
| 4 | `ProcessHookData()` | WebHook lief auch bei deaktivierter Instanz (Hook bleibt registriert). | mittel | behoben: HTTP 503 |
| 5 | `ProcessHookData()` | Ohne Benutzer/Passwort ist der WebHook ungeschützt; über die Connect-Adresse erreichbar, `check` liefert Systeminfos, `event`/`notify` starten Scripte mit beliebigen POST-Daten. | mittel | behoben: Warnung im Formular (Panel wird dann aufgeklappt), README; keine Pflicht, damit bestehende Installationen nicht ausfallen |
| 6 | `MessageSink()` | Timer bei `KR_READY` auch bei deaktivierter Instanz. | gering | behoben |
| 7 | `do_HttpRequest()` | `json_decode()` ohne Prüfung. | gering | behoben: `is_array()`, sonst `IS_INVALIDDATA` |
| 8 | `Query4Host()`/`Query4Service()` | Einzelwerte wie `"123"` wurden als JSON-Zahl statt als Name übernommen. | gering | behoben |
| 9 | `do_HttpRequest()` | Gibt bei ungültigem Status `null` zurück; Aufrufer werten das als 0 (ok) und landen erst über fehlendes `results` im Fehlerpfad. | gering | behoben: gibt den aktuellen Status zurück |
| 10 | `PerformCheck()` | `IPS_GetSnapshotChanges()` und `json_decode()` ungeprüft: bei Fehler Warnung bzw. `TypeError` (`count(null)`), bei „reset failed“ HTTP 404. (`IPS_GetSnapshotChanges(0)` liefert nur die aktuellste Meldung, Größe ist kein Problem.) | gering | behoben: `GetSnapshotCounter()`/`GetSnapshotChanges()`, ohne Snapshot Check ohne Raten |
| 11 | diverse | `!`-Negationen, `isset ? :`, unbenutztes `$root`, Property-Default `'60'` als String. | Stil | behoben |
| 12 | README | Mindestversion 6.0 (laut `library.json` 6.2), Default HTTPS falsch angegeben, Versions-Historie im README. | gering | behoben |
| 13 | `docs/*_ipsymcon.php`, `ProcessHookData()` | Plugin-Scripte schicken `webhook_user`/`webhook_password` auch als POST-Felder; im Modul landeten sie im Klartext im Debug (`jdata`, `_POST`) und in den Daten für Check-/Event-/Notify-Script. Beim Praxistest 02.12.2026 aufgefallen. | hoch | behoben: Scripte senden sie nicht mehr, Modul entfernt sie (für alte Scripte) |

## Praxistest (02.12.2026, ips-prod)

- WebHook mit Basic Auth: Check (`status`) zyklisch aus Icinga, Notify per „Benachrichtigung senden“ (Custom) aus Icinga, Event per Hand mit `event_ipsymcon.php` (in Icinga ist das EventCommand derzeit keinem Objekt zugeordnet). Alle drei ok, `jdata` ohne Zugangsdaten.
- `MaskSecrets()`: maskiert `PHP_AUTH_*`/`HTTP_AUTHORIZATION`, entmaskiert für die eingestellte Dauer, Ablauf ok.
- Raten waren auf ips-prod immer 0: zwischen zwei Checks (~60 s) laufen > 8192 Meldungen auf (Ringpuffer `MessageRingBufferSize`), der Zähler wurde jedes Mal zurückgesetzt. Seitdem wird `messages/s` aus der Differenz der Meldungsnummern berechnet; `updates/s`/`logs/s` bleiben dort 0 (nur mit größerem Ringpuffer oder kürzerem Check-Intervall).

## Geprüft, ohne Befund

- `Destroy()` räumt den Hook auf (`CleanupHook()`); kein OAuth.
- `LogMessage()` bei Fehlern enthält nur die URL, keine Zugangsdaten.
- Formatierung (`php-cs-fixer`) sauber.

## Bewusste Entscheidungen

- **`IPS_GetSnapshotChanges()`** ist laut Doku nur für den internen Gebrauch und soll später entfallen. Fehlt die Funktion, liefert der Check weiter Ergebnisse, nur ohne `messages/s`, `updates/s`, `logs/s`. Bei Wegfall auf einen anderen Weg umstellen.
- **TLS ohne Zertifikatsprüfung** (`CURLOPT_SSL_VERIFYPEER/HOST = false`): Die Icinga-API nutzt üblicherweise ein selbst signiertes Zertifikat der Icinga-CA.

## Nachträge

- **07.12.2026, v1.18.2** (`7ac195f`): GitHub-Action entfernt, Fremdzeichen/Tippfehler in der README. `LogMessage()` geprüft: URL ohne Query, nichts zu tun. WebHook seit dem Review (v1.18, v1.18.1) nur in den Review-Fixes und der Warnung oben im Formular geändert – geprüft, kein Befund.

- **18.12.2026, v1.19**: Formular (Panel „Protokollierung und Debug“ bzw. Experten-Bereich mit Modul-Informationen), Mindestversion 8.0, CommonStubs `2d6111f`, `use_presentation` + `Migrate()` (Standardprofile). WebHook-Code nicht geändert (nur Formular/Darstellungen), keine erneute Prüfung nötig. Getestet auf ips-test (Laden, Formular).
