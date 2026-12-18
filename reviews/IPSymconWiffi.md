# Review

- Letztes Review: 01.12.2026
- Geprüfter Stand: v1.13 (e84032b v1.13) + Änderungen im offenen CHANGELOG-Eintrag

## Befunde

| # | Stelle | Befund | Status |
|---|--------|--------|--------|
| 1 | `UpdateUseFields()` | wie Weatherman: seit Einführung ohne Funktion | behoben |
| 2 | AirSniffer-mini | Hitzeindex im Formular angeboten, aber Konfiguration als ungültig abgelehnt; Hitzeindex/abs. Luftdruck nie berechnet | behoben |
| 3 | `CheckModuleConfiguration()` | Bedingung für abs. Luftdruck mit nicht existierendem Ident `feuchte_rel`; toter Code `$status` | behoben |
| 4 | `ProcessData()` | Status `IS_MODULETYPEMISMATCH` wurde nie zurückgesetzt | behoben |
| 5 | `ApplyChanges()` | Variablen per Regex `^[a-z_]+$` gesucht: `pm2_5`, `IAQ_max` u. a. blieben stehen, eigene Variablen mit passendem Ident wären gelöscht worden; jetzt alle bekannten Idents aller Typen | behoben |
| 6 | `ProcessData()` | Laufzeit Wiffi-WZ als Float (`(int) $x / 1000`) | behoben (`intdiv`) |
| 7 | `ReceiveData()` | Nachricht ungeprüft dekodiert; bei unbekanntem `Type` undefiniertes `$ndata`; Daten auch bei inaktiver Instanz verarbeitet | behoben |
| 8 | Stil | `!`-Negationen, ungeprüftes `json_decode` von `use_fields` | behoben |
| 9 | Formular | Panel „Optionen“ passte sich einem geänderten Modul-Typ erst nach erneutem Öffnen an | behoben (`visible` per `UpdateFormField`) |

## Bewusste Entscheidungen

- Workaround `,]` für AirSniffer-Firmware 10 bleibt
- Wiffi-WZ liefert nur die Uhrzeit; Zeitstempel bezieht sich auf den aktuellen Tag

## Organisatorisches

- Versions-Historie aus README nach `CHANGELOG.md` verschoben
- GitHub-Action (Style-Check) entfernt, CommonStubs auf `463fbb9`
- Build per `build-init` auf 60 gesetzt (59 Commits + 1)

- **18.12.2026, v1.15: Darstellungen (`ModuleVarProfile()`, 22 Profile), Profile nur ohne Darstellungen, `Migrate()`, Mindestversion 8.0, CommonStubs `2d6111f`.** Test auf ips-test (Instanzen mit Profil und mit Darstellungen, alle Modul-Typen/Felder, `GetValueFormatted()`-Vergleich): gleich bis auf bekannte Abweichungen (Abschneiden statt Runden, Werte außerhalb der Texte) und veraltete Profile auf ips-test. **WebHooks/OAuth**: keine.
