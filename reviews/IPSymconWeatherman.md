# Review

- Letztes Review: 01.12.2026
- Geprüfter Stand: v1.19 (b421510 v1.19) + Änderungen im offenen CHANGELOG-Eintrag

## Befunde

| # | Stelle | Befund | Status |
|---|--------|--------|--------|
| 1 | `UpdateUseFields()` | seit Einführung ohne Funktion: `onClick` an `Select` feuert nicht, Aufruf ohne Parameter; jetzt `onChange` mit `$module_type` | behoben |
| 2 | Edition 2.1 | Zusatzberechnungen prüften/lasen `w_*` statt `wm_*` → nicht konfigurierbar | behoben (`getIdentPrefix()`) |
| 3 | `ApplyChanges()` | Variablen anderer Typen nur per `^w_` gesucht → `wm_*` blieben stehen; jetzt alle bekannten Idents aller Typen | behoben |
| 4 | Formular | `minumum` statt `minimum` (Regensensor) | behoben |
| 5 | `Create()` | `RegisterPropertyInteger('altitude', false)` | behoben |
| 6 | `ReceiveData()` | Nachricht ungeprüft dekodiert; bei unbekanntem `Type` undefiniertes `$ndata`; Daten auch bei inaktiver Instanz verarbeitet | behoben |
| 7 | `ProcessData()` | fehlende `zeitpunkt`/`sec_seit_reset`/`WLAN_Signal_dBm` setzten 0 bzw. `''`; `vars` mit Default `''` (foreach auf String) | behoben |
| 8 | Stil | `!`-Negationen, ungeprüftes `json_decode` von `use_fields` | behoben |

## Bewusste Entscheidungen

- Unbekannte Idents werden bei jeder Übertragung per `LogMessage` gemeldet (fällt bei Firmware-Änderungen auf)
- `calcAbsolutePressure()`: Näherung mit Stationstemperatur statt Meereshöhen-Temperatur (Abweichung < 0,1 hPa) – unverändert
- Umbenennungs-Hotfix (`w_rtest`, `w_regen_stunden_heute`) nur für `w_*`

## Organisatorisches

- Versions-Historie aus README nach `CHANGELOG.md` verschoben
- GitHub-Action (Style-Check) entfernt, CommonStubs auf `463fbb9`
- Build per `build-init` auf 81 gesetzt (80 Commits + 1)

- **18.12.2026, v1.21: Darstellungen (`ModuleVarProfile()`, 24 Profile; `Weatherman.Pressure` war doppelt angelegt – die erste Definition 0/0 blieb, wie bisher wirksam), Einheit von `Weatherman.WindSpeed` folgt `windspeed_in_kmh` auch bei Darstellungen (Testbefund), Profile nur ohne Darstellungen, `Migrate()`, Mindestversion 8.0, CommonStubs `2d6111f`.** Test auf ips-test (Instanzen mit Profil und mit Darstellungen, alle Modul-Typen/Felder, `GetValueFormatted()`-Vergleich): gleich bis auf bekannte Abweichungen (Abschneiden statt Runden, Werte außerhalb der Texte) und veraltete Profile auf ips-test. **WebHooks/OAuth**: keine.
