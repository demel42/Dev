# Review

## Letztes Review

- 04.12.2026
- Stand: v1.9 (`699d545`) + lokale Änderung vom 02.11.2026 (KR_READY bei deaktivierter Instanz) → nächste Version (Build 20), CommonStubs `7eea3f4`
- Kein Test auf ips-prod möglich (Instanz läuft nur beim Bruder des Benutzers)

## Befunde

| Befund | Status |
|---|---|
| `UpdateData()`: Alarm-Vergleich `time() - timestamp > inactivity_duration` mit Minuten statt Sekunden → Fehlalarm beim Blink-Timer (Beobachtungs-Zeitraum + 1 s), bei Dauer 0 immer | behoben (`* 60`, Dauer 0 = keine Überwachung, `>=`) |
| `DetermineState()`: Zählung startete mit `STATE_UNKNOWN` statt dem letzten Zustand → Wechsel um ±1 falsch | behoben |
| Timer lief bei deaktivierter Instanz weiter | behoben (`ApplyChanges()`, `MessageSink()`) |
| `json_decode()` ungeprüft, Topic ohne `/`, ungültiges `Time` (TypeError bei `date()`) | behoben |
| Debug-Zeilen mit falscher Beschriftung (`begin=` zeigte `now`) | behoben |
| README weitgehend leer | ergänzt |

## Bewusste Entscheidungen

- **Invertierte Auswertung**: Eingang `ON` = LED aus, `OFF` = LED an (Lichtsensor; Bestätigung des Benutzers 04.12.2026).
- `state_name` und `max_age` bleiben ohne Formularfeld.
- Zeitbasis der Einträge ist die Zeit aus der Tasmota-Meldung (`Time`), verglichen mit der Symcon-Zeit; setzt synchrone Uhren voraus (Debug zeigt `delay`).
- `SetReceiveDataFilter()` verwendet das Topic unmaskiert als Regex (Topic ohne Sonderzeichen erwartet).
- Keine Geheimnisse im Debug, daher kein `MaskSecrets()`.

## Nachträge

- **07.12.2026, v1.10.1**: GitHub-Action entfernt.
- **WebHooks/OAuth**: keine.

- **18.12.2026, v1.11**: Darstellungen (`use_presentation`; `State` aus `ModuleVarProfile('StatusIndicatorMonitor.State')`, `Alarm` `~Alert`), Profile nur ohne Darstellungen in `ApplyChanges()`, Modul-Informationen im Experten-Bereich, `Migrate()`, Mindestversion 8.0, CommonStubs `2d6111f` (u. a. `CheckVarProfile4Value()` ohne Profil – Debug-Text). Test auf ips-test: Profil/Darstellung per `GetValueFormatted()` gleich (0–4, Alarm), Abweichung nur bei ungültigem −1; ips-prod: neue Instanz 43592 → Darstellungen, kein Profil angelegt. **WebHooks/OAuth**: keine.
