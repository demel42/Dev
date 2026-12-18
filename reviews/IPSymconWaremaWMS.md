# Review IPSymconWaremaWMS

- Letztes Review: 05.12.2026
- Geprüfter Stand: v2.4 (`9c6057d`) + offene Änderungen für die nächste Version (CommonStubs `7eea3f4`, `.github` entfernt, CHANGELOG.md, Build 57)

## Befunde

| # | Art | Stelle | Befund | Status |
|---|-----|--------|--------|--------|
| 1 | Fehler | Device `SendDataToIO()` | Antwort ungeprüft: ist der IO inaktiv/antwortet nicht, kommt `null` zurück → `$ret['State']` Warnung, `SetValue('State', null)` Fehler (in `UpdateStatus()` und allen `Send*()`). Ersatzantwort mit Fehlerzustand liefern. | behoben (nächste Version) |
| 2 | Fehler | IO Pro `SendAction()`, `SendPing()`, `GetDevices()` | HTTP-Fehler (`false`) wird als Erfolg gewertet: Aktion gilt als ausgeführt (`STATE_OK`), „Zugriff prüfen“ zeigt OK, Konfigurator zeigt leere Liste statt Fehler. | behoben (nächste Version) |
| 3 | Fehler | IO Pro `SendPing()` | Zweig `status != 0` nutzt `implode($response['errors'])`, obwohl `errors` dort nicht gesetzt ist → TypeError. | behoben (nächste Version) |
| 4 | Fehler | Device `SendStop/Up/Down/Position()` (Pro) | `$product` in der Debug-Meldung „no action …“ undefiniert. | behoben (nächste Version) |
| 5 | Fehler | Device Property `actions` | Default `0` (int) statt `''`; `actionType2action()`/`ShowConfiguration()` ohne `is_array()` → Warnung bei leerer/ungültiger Aktionsliste. | behoben (nächste Version) |
| 6 | Robustheit | IO Pro `WebControlPro_HttpRequest()` | Setzt nach Erfolg `IS_ACTIVE` auch bei deaktivierter Instanz (z. B. nach „Zugriff prüfen“); die WebControl-Variante beachtet `module_disable`. | behoben (nächste Version) |
| 7 | Robustheit | Device `SetUpdateInterval()` | `$sec == null` wertet `0` wie `null` → Standardintervall statt Timer aus; `is_null()`. | behoben (nächste Version); praktisch ohne Auswirkung, da nie explizit 0 übergeben wird |
| 8 | Hinweis | IO `curl_close()` | Seit PHP 8.0 ohne Wirkung, ab PHP 8.5 deprecated (System: 8.3.6). | behoben (nächste Version): `if (IPS_GetKernelVersion() < 8.5)` wie in PanasonicComfortCloud |
| 9 | Code-Stil | IO/Device | `isset() ? :` statt `??`; Fehlertext „URGS“; „Konfiguration anzeigen“ bei WebControl ohne Ausgabe. | behoben (nächste Version) |
| 10 | README | | Funktionsreferenz fehlt (`WMS_SendStop/Up/Down/Position/Rotation/Switch/Dim`, `WMS_QueryDeviceStatus`); Profilliste falsch (`Switch`, `Brightness`, `Power` gibt es nicht, `Percentage` fehlt); Device-Property „Meldung bei inaktivem Gateway“ fehlt. | behoben (nächste Version) |
| 11 | Fehler | Device `SetUpdateInterval(0.5)` | TypeError (`?int` mit `strict_types`) bei Aktualisierung nach einer Aktion. | behoben (nächste Version) |
| 12 | Timer bei Neustart | Device `MessageSink()` | Timer bei `KR_READY` auch für deaktivierte Instanzen. | behoben (nächste Version) |
| 13 | README | Mindestversion | 6.0 statt 6.2. | behoben (nächste Version) |

## Nebenbei
- Übersetzung „Gateway unreachable“ fehlte (Profil `WaremaWMS.State`); greift bei bestehenden Installationen erst nach „Variablenprofile neu installieren“.
- Fehlerzustand bei fehlender Antwort jetzt `STATE_GATEWAY_UNREACHABLE` statt `STATE_ERROR` mit „URGS“.

## Nicht zutreffend / in Ordnung
- Keine Zugangsdaten (nur Host im LAN, HTTP) → keine Geheimnisse im Debug, kein `MaskSecrets()` nötig.
- `LogMessage()` im IO gibt die URL (Host + WMS-Kommando) aus – keine Geheimnisse.
- Keine WebHooks, kein OAuth.

## Nachträge

- **07.12.2026, v2.5#1**: Fremdzeichen: Kommentar Befehlszähler in `WaremaWMSIO/module.php` („1..254“, wie im Code), CHANGELOG („mehrere“).
- **WebHooks/OAuth**: keine.

## v2.6 (17.12.2026)
- Darstellungen (Steuerung als Aufzählung, Soll-Werte als Schieberegler, Wendung ohne rote negative Werte), Panel „Protokollierung und Debug“, Experten-Bereiche, IO legt keine Profile mehr an, Mindestversion 8.0, CommonStubs `2371df2`.
- Fix: Übersetzung „Status“ (Zugriff prüfen, WebControl Pro), Schreibfehler „letze Aktualisierung“.
- WebHook-/OAuth-Prüfung: keine WebHooks, kein OAuth.

- **18.12.2026, Nachtrag (`#n`)**: nur `Migrate()` (Voreinstellung `use_presentation` für bestehende Instanzen) und CommonStubs `2d6111f`; an WebHooks/OAuth nichts geändert, keine erneute Prüfung nötig. Auf ips-prod neu geladen, ohne Fehler.
