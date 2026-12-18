# Review

- Letztes Review: 01.12.2026
- Geprüfter Stand: v1.17.1 (56eb718 v1.17.1) + Änderungen im offenen CHANGELOG-Eintrag

## Befunde

| # | Stelle | Befund | Status |
|---|--------|--------|--------|
| 1 | `ReceiveData()` | Nachricht ungeprüft dekodiert; bei unbekanntem `Type` undefiniertes `$ndata`; Daten auch bei inaktiver Instanz verarbeitet | behoben |
| 2 | `ProcessData()` | fehlende `zeitpunkt`/`sec_seit_reset`/`WLAN_Signal_dBm` setzten 0 bzw. `''`; `vars` mit Default `''` (foreach auf String) | behoben |
| 3 | `RecalcGasEnergy()` | `AC_GetLoggedValues()` liefert max. 10000 Werte je Abschnitt (30 Tage) → Werte gingen verloren; jetzt rückwärts in Blöcken | behoben |
| 4 | `RecalcGasEnergy()` | Zielvariable wurde gelöscht, bevor feststand, dass Quelldaten existieren; Absturz ohne Archiv-Instanz; Meldungen ohne Zeilenumbruch | behoben |
| 5 | `ApplyChanges()` | toter Code (`$use = true`) | behoben |

## Bewusste Entscheidungen

- Bei mehr als 10000 Werten mit identischem Zeitstempel an einer Blockgrenze könnten Werte fehlen – praktisch nicht relevant

## Organisatorisches

- Versions-Historie aus README nach `CHANGELOG.md` verschoben
- GitHub-Action (Style-Check) entfernt, CommonStubs auf `463fbb9`
- Build per `build-init` auf 50 gesetzt (49 Commits + 1)

## Nachträge

- **07.12.2026, v1.18.1**: Fremdzeichen in der README (`_Typ_`). CommonStubs `463fbb9` → `7eea3f4`; keine Geheimnisse im Debug, daher kein `GetInformationFormAction(true)`.
- **WebHooks/OAuth**: keine.

- **18.12.2026, v1.19: Darstellungen (`ModuleVarProfile()`: Wifi, sec, kWh, kW, m3_h, m3), Profile nur ohne Darstellungen (auch in `CompleteModuleUpdate()`), `Migrate()`, Mindestversion 8.0, CommonStubs `2d6111f`.** Test auf ips-test (Instanzen mit Profil und mit Darstellungen, alle Modul-Typen/Felder, `GetValueFormatted()`-Vergleich): gleich bis auf bekannte Abweichungen (Abschneiden statt Runden, Werte außerhalb der Texte) und veraltete Profile auf ips-test. **WebHooks/OAuth**: keine.
