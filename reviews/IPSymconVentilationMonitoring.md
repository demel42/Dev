# Review

- Letztes Review: 04.12.2026 (Claude)
- Geprüfter Stand: v1.8 (`origin/main`, 53 Commits) + lokaler Fix `MessageSink()` (KR_READY bei deaktivierter Instanz), CommonStubs `7eea3f4`

## Befunde

| # | Befund | Schwere | Status |
| - | ------ | ------- | ------ |
| 1 | Neustart während einer Lüftungsphase: `CheckTimer` geht verloren und wird nicht wiederhergestellt (Verzögerung → keine Absenkung, keine Benachrichtigung); Überwachung der Soll-Temperaturen (`MonitorTemperature`) entfällt auch nach jedem `ApplyChanges()` | mittel | behoben 1.8.1 |
| 2 | Instanz deaktivieren / ungültige Konfiguration während einer Lüftungsphase: Timer läuft weiter, `CheckTimer()` prüft den Status nicht → Benachrichtigungen trotz deaktivierter Instanz; abgesenkte Temperatur bleibt | mittel | behoben 1.8.1 |
| 3 | Benachrichtigungs-Script (`IPS_RunScriptTextWaitEx`) läuft innerhalb der Semaphore (5 s); dauert es länger, verwirft `CheckConditions()` Fensterereignisse („unable to lock“) | mittel | behoben 1.8.1 (Benachrichtigung nach `IPS_SemaphoreLeave()`; das Absenkungs-Script läuft weiterhin in der Sperre, da sein Ergebnis (`save`) gebraucht wird) |
| 4 | „Schimmelbildung“ wird nur berechnet, wenn auch die Außenfeuchte konfiguriert ist (Konfigurationsprüfung verlangt sie nicht) | mittel | behoben 1.8.1 |
| 5 | `CheckTimer()`: Zugriff auf `$jstate['step']` ohne `isset`, `$sec` undefiniert bei Verzögerung 0 | niedrig | behoben 1.8.1 |
| 6 | Absenkung per Script: beim Absenken wird der alte Sicherungsstand (`$jstate['save']`, ggf. undefiniert) übergeben statt der gerade gesicherten Werte | niedrig | behoben 1.8.1 |
| 7 | Bezeichnungen: Konfigurationsprüfung nennt bei `outside_hum_varID` „Innenfeuchte“; Expertenbereich zeigt Innen-Taupunkt als „Innentemperatur“; Übersetzung „The value is not calculable“ fehlt | niedrig | behoben 1.8.1 |
| 8 | Rechner Wärmeübergangswiderstand: Eingabe der Außentemperatur nur 0…30 °C (im Winter negativ) | niedrig | behoben 1.8.1 |
| 9 | Taupunkt auf ganze Grad gerundet, Schwellen der Schimmel-Warnung sind 1 K / 2 K | niedrig | behoben 1.8.1 |
| 10 | Luftfeuchte 0 → `log(0)` → `-INF`/`NAN` in Taupunkt/absoluter Feuchte | niedrig | behoben 1.8.1 |
| 11 | Stil: `json_decode()` ungeprüft, `isset() ? :`, `LoweringFieldsIsVisible()` ohne Default, fehlendes `AddModuleActivity()` beim Stopp durch „Überwachung aus“ | Stil | behoben 1.8.1 |
| 12 | README: Parameter/Rückgabe des Absenkungs-Scripts (`lower`, `save`, `instanceID`, Rückgabe `{"save": …}`) nicht dokumentiert | Doku | behoben 1.8.1 |

## Bewusste Entscheidungen

- Keine Geheimnisse im Debug (keine Zugangsdaten, keine Netzwerkzugriffe; Script-Inhalt wird nicht ausgegeben) → `MaskSecrets()` / `GetInformationFormAction(true)` nicht nötig.

## v1.9 (17.12.2026)
- Darstellungen (Benachrichtigung aussetzen als Aufzählung, Lüften möglich mit Hintergrundfarbe grün/rot, Taupunkt ohne rote Schrift), Experten-Bereich mit Modul-Informationen, Mindestversion 8.0, CommonStubs `7d761d1`.
- WebHook-/OAuth-Prüfung: keine WebHooks, kein OAuth.

- **18.12.2026, Nachtrag (`#n`)**: nur `Migrate()` (Voreinstellung `use_presentation` für bestehende Instanzen) und CommonStubs `2d6111f`; an WebHooks/OAuth nichts geändert, keine erneute Prüfung nötig. Auf ips-prod neu geladen, ohne Fehler.

- **19.12.2026, Umstellung auf IPSModuleStrict (Major-Release)**: Signaturen/Rückgabetypen, Mindestversion 8.2, CommonStubs `3547a24`; PHPStan Level 5 ohne Befunde zu Rückgabe-/Argumenttypen; auf ips-test (neue Instanz, Formular, ApplyChanges) und ips-prod (Neuladen, Betrieb, Funktionstest durch den Benutzer) geprüft. WebHooks/OAuth: keine.
