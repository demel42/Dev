# Review IPSymconMediolaServer

- Letztes Review: 04.12.2026 (ips-prod)
- Geprüfter Stand: v1.25 (`0ff5525`) + lokale Änderung in `ApplyChanges()`, CommonStubs `7eea3f4`
- Umgesetzt (noch nicht committet, Build 98): Befunde 1–10 und 12; zusätzlich gefunden: `CheckAction()` gab bei leerer Queue den Semaphor nicht frei.

## Befunde

| # | Bereich | Befund | Status |
| :- | :------ | :----- | :----- |
| 1 | Sicherheit | WebHook `/hook/MediolaServer` ohne Absicherung (über Connect erreichbar): `mode=query` liefert und quittiert die wartende Aktion, `mode=status`/`value` setzen den Status beliebiger Aktionen; bei `value` wird der übergebene Wert in die Ziel-Variable geschrieben bzw. das Ziel-Script ausgeführt. Keine Prüfung auf deaktivierte Instanz. | erledigt: nur Aufrufe von der IP des MediolaServer (Connect kommt als `127.0.0.1` an, getestet 04.12.2026), nur bei aktiver Instanz, nur für offene Aktionen (`waiting`/`overdue`, sowie `done` – bei `wait4reply=false` beim Abruf schon quittiert, Antwort kommt danach), Eingaben geprüft; Formular-Hinweis bei lokaler/fehlender Adresse |
| 2 | Geheimnisse | `do_HttpRequest()`: URL mit `at=<Accesstoken>` bzw. `auth=<Passwort>` im Debug **und bei Fehlern im Log** (`LogMessage`). `MaskSecrets()` mit Accesstoken als `$secrets` (`at` passt auf kein Feldmuster) und `GetInformationFormAction(true)`. | erledigt |
| 3 | Fehler | `$this->semaphoreTM` liest die `static`-Property nicht (Notice + `null`) → `IPS_SemaphoreEnter(…, null)`; richtig `self::$semaphoreTM`. | erledigt |
| 4 | Fehler | `VerifyConfiguration()`: Zweig `XC_ERR` nutzt undefiniertes `$data['msg']` statt `$ret['XC_ERR']['msg']`. | erledigt |
| 5 | Fehler | `SetValueFloat()`: `(int) $fval * 100` schneidet die Nachkommastellen ab → `(int) round($fval * 100)`. | erledigt |
| 6 | Fehler | `decode_num()`: Grenze `214748367` statt `2147483647` → Werte ab ≈ 214 Mio. werden negativ. | erledigt |
| 7 | Fehler | Callback `mode=status`: speichert den Fehler unter `error`, gelesen wird `err` (Log-Warnung, `ShowQueue()`) → Fehlertext geht verloren, PHP-Warnung. | erledigt |
| 8 | Robustheit | Callback `status`/`value`: `json_decode()` von leerer Queue → `foreach` über `null`; `value`: `IPS_GetObject($objID)` ohne `IPS_ObjectExists()`. | erledigt |
| 9 | Kleinigkeiten | `GetValueBoolean()` überschreibt `invalid` mit `ok`; `ShowQueue()` `$md` bei unbekanntem Modus undefiniert; Accesstoken/Passwort in der URL nicht kodiert; `RegisterPropertyInteger(…, '80')`/`'5'` als String. | erledigt |
| 10 | Code-Stil | `!`-Negationen (z. B. Z. 851, 974, 1095, 1124, 1174, 1178, 1354), `json_decode()` ohne Ergebnisprüfung, `isset() ? :` statt `??`. | erledigt |
| 11 | Lokale Änderung | `module_disable`-Abfrage im `KR_READY`-Zweig von `ApplyChanges()` ist wirkungslos (deaktivierte Instanz kehrt vorher schon zurück); schadet nicht. | Hinweis |
| 12 | Doku | README: Mindestversion 6.0 statt 6.2; `GetActionStatus()` ohne `InstanzID`; Beispiel `GetState()` ohne `objID`; Versions-Historie noch im README statt `CHANGELOG.md` (blockiert `module-version.sh`); `url` in `library.json`/`module.json` zeigt auf `IPSymconMediolaGateway`. | erledigt |

## Geprüft, in Ordnung
- `Destroy()` ruft `CleanupHook()`.
- Timer nach Neustart: `Cycle`/`UpdateStatus` werden bei `KR_READY` aus der Queue-Variable neu gesetzt.
- Kein OAuth, kein Push-IO.

## Bewusste Entscheidungen
- WebHook ohne Schlüssel/Login, nur Absenderprüfung über die IP: keine Änderung am Mediola-Script nötig; aus dem Internet (Connect) nicht erreichbar. Restrisiko: IP-Spoofing im LAN.
- Symcon liefert in `REQUEST_URI` des Hooks keine Query (`$_GET` ist trotzdem gefüllt).

## Nachträge

- **07.12.2026, v1.26.1** (`d1404f6`): GitHub-Action entfernt, Fremdzeichen in Debug-Ausgabe. `LogMessage()` geprüft: URL im Log über `$url_masked` (`at`/`auth` immer `***`), sonst keine Geheimnisse – nichts zu tun. WebHook seit v1.26 unverändert.

- **18.12.2026, v1.27**: Formular (Panel „Protokollierung und Debug“ bzw. Experten-Bereich mit Modul-Informationen), Mindestversion 8.0, CommonStubs `2d6111f`, `use_presentation` + `Migrate()` (Standardprofile). WebHook-Code nicht geändert (nur Formular/Darstellungen), keine erneute Prüfung nötig. Getestet auf ips-test (Laden, Formular).
