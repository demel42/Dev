# Review

- Letztes Review: 30.11.2026
- Geprüfter Stand: v1.27 (fd40cee) + Änderungen bis v1.28

## Befunde

| # | Stelle | Befund | Status |
|---|--------|--------|--------|
| 1 | `MessageSink` | Timer wurde bei KR_READY auch bei deaktivierter Instanz bzw. ungültigem Status gesetzt | behoben (`CheckStatus()`) |
| 2 | `get_version` (Docker) | ohne `PRETTY_NAME`/`NAME` wurde das Array `$res` als `OsVersion` gesetzt | behoben |
| 3 | `get_symcon` (SymBox) | RSS-Fallback rechnete mit `$col_size` statt `$col_rss` | behoben |
| 4 | `get_symcon` (default) | `count($r) < 5` bei Zugriff auf `$r[5]`; führende Leerzeichen der `ps`-Ausgabe verschoben die Spalten | behoben (`trim()`, `< 6`) |
| 5 | `get_cpuload` | `$CpuUsage` ggf. undefiniert, Division durch 0, `$CpuLoad` ungenutzt | behoben |
| 6 | `get_hddtemp` | `$s[2]` ungeprüft; Fehler bei einer Platte brach die übrigen ab | behoben |
| 7 | `get_memory` | doppeltes `case 'mb'` statt `'gb'` | behoben |
| 8 | `get_partition` | `df` wurde pro Partition erneut ausgeführt; nicht gefundenes Device lieferte stillschweigend 0-Werte | behoben (`df -kP` einmalig, Debug-Meldung) |
| 9 | Stil | `isset(...) ? :` → `??`, `!in_array(...)`, `if ($exitcode)` | behoben |

## Organisatorisches

- Versions-Historie aus README nach `CHANGELOG.md` verschoben
- Build per `build-init` auf 103 gesetzt (102 Commits + 1)

## Nachträge

- **07.12.2026, v1.28.1**: Geheimnisse im Debug geprüft – keine Zugangsdaten, nur Ausgaben fester Systembefehle (`ps` ohne Kommandozeile); kein `MaskSecrets()` nötig. CommonStubs `7eea3f4`.
- **WebHooks/OAuth**: keine.

## v1.29 (17.12.2026)
- Darstellungen (Wertanzeige; Speichergrößen abgestuft per ScaledValuePresentation, Sekunden als Dauer per DurationPresentation(s, d)), Experten-Bereich mit Modul-Informationen, Mindestversion 8.0, CommonStubs `2371df2`. README korrigiert (Standardwert Intervall, HDD-Temperatur, Profilliste).
- WebHook-/OAuth-Prüfung: keine WebHooks, kein OAuth.

- **18.12.2026, Nachtrag (`#n`)**: nur `Migrate()` (Voreinstellung `use_presentation` für bestehende Instanzen) und CommonStubs `2d6111f`; an WebHooks/OAuth nichts geändert, keine erneute Prüfung nötig. Auf ips-prod neu geladen, ohne Fehler.

- **19.12.2026, Umstellung auf IPSModuleStrict (Major-Release)**: Signaturen/Rückgabetypen, Mindestversion 8.2, CommonStubs `3547a24`; PHPStan Level 5 ohne Befunde zu Rückgabe-/Argumenttypen; auf ips-test (neue Instanz, Formular, ApplyChanges) und ips-prod (Neuladen, Betrieb, Funktionstest durch den Benutzer) geprüft. WebHooks/OAuth: keine.
