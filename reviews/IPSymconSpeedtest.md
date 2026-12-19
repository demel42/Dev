# Review

- Letztes Review: 02.12.2026 (v2.14, Build 90, CommonStubs `7eea3f4`)
- Umfang: `Speedtest/module.php`, `libs/local.php`, `module.json`, `library.json`

## Befunde

| # | Befund | Status |
|---|--------|--------|
| 1 | `MessageSink()`/`KR_READY`: Timer wurde auch bei deaktivierter Instanz gesetzt | erledigt (v2.14) |
| 2 | `CheckModulePrerequisites()`: `return $s;` mit undefiniertem `$s` bei ungültiger Programmversion → Prüfung griff nicht | erledigt (v2.14) |
| 3 | `PerformTest()`: `json_decode` ohne Standardmuster (`@json_decode((string) …, true)`, Prüfung `== false`) | erledigt (v2.14) |
| 4 | `exec()` mit ungeschützten Werten aus `full_path` und `exclude_server` (Letzteres auch über öffentliches `Speedtest_PerformTest()`); `escapeshellarg()` bzw. Prüfung auf Ziffern/Komma | erledigt (v2.14) |
| 5 | `PerformTest()`: unbekannte `program_version` → `$cmd` undefiniert (praktisch durch #2 abgefangen) | erledigt (v2.14) |
| 6 | `PerformTest()`: fehlende Felder bleiben `''` und gehen per `SetValue()` an Float-Variablen (`Ping`, `Upload`, `Download`) | erledigt (v2.14) |
| 7 | `isset(...) ? ... :`-Kaskaden statt `?? default` | erledigt (v2.14) |
| 8 | README nannte IP-Symcon 6.0, `library.json` verlangt 6.2 | erledigt (v2.14) |
| 9 | Regression aus #4: `escapeshellarg()` auf den ganzen `full_path` brach vorangestellte Umgebungsvariablen (`HOME=/root /usr/bin/speedtest`, exitcode 127); jetzt `BuildProgramCmd()`: `NAME=wert` am Anfang abgetrennt, Name geprüft, Wert und Pfad einzeln geschützt | erledigt (03.12.2026) |

## Bewusste Entscheidungen

- Fehlen Messwerte, bleiben die Variablen `Ping`/`Upload`/`Download` unverändert (kein 0-Wert); `LastTest` wird trotzdem gesetzt.
- Keine WebHooks, kein OAuth; Debug-Ausgaben enthalten keine Zugangsdaten → `MaskSecrets()` nicht nötig.

## Nachträge

- **07.12.2026, v2.14.2**: GitHub-Action entfernt, Fremdzeichen in der README.
- **WebHooks/OAuth**: keine.
- **WebHooks/OAuth (v2.15, `bc68a8a`, 17.12.2026: Darstellungen, Mindestversion 8.0)**: keine WebHooks, kein OAuth-Rückruf.

- **18.12.2026, Nachtrag (`#n`)**: nur `Migrate()` (Voreinstellung `use_presentation` für bestehende Instanzen) und CommonStubs `2d6111f`; an WebHooks/OAuth nichts geändert, keine erneute Prüfung nötig. Auf ips-prod neu geladen, ohne Fehler.

- **19.12.2026, Umstellung auf IPSModuleStrict (Major-Release)**: Signaturen/Rückgabetypen, Mindestversion 8.2, CommonStubs `3547a24`; PHPStan Level 5 ohne Befunde zu Rückgabe-/Argumenttypen; auf ips-test (neue Instanz, Formular, ApplyChanges) und ips-prod (Neuladen, Betrieb, Funktionstest durch den Benutzer) geprüft. WebHooks/OAuth: keine.
