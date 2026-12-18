# Review

- **Letztes Review**: 02.12.2026
- **Geprüfter Stand**: `e458270` (v1.6) + Fixes für die nächste Version, CommonStubs `b9a87e5` (aktualisiert von `6c96e44`)
- **Umfang**: `HmIP_WRCD/module.php`, `HmIP_RGBW/module.php`, `libs/local.php`, Actions, `library.json`, README

## Befunde

| # | Stelle | Befund | Schwere | Status |
|---|--------|--------|---------|--------|
| 1 | RGBW `calculateSunrise()` | `round($maxBrightness / 100)` bzw. `round($minBrightness / 100)` rundet auf 0 oder 1: max. Helligkeit < 50 % → Lichtwecker bleibt dunkel (V = 0), Werte ≥ 50 % → immer 100 %; Minimum wirkt nie. | hoch | behoben: ohne `round()` |
| 2 | RGBW `GetFormElements()` | NumberSpinner mit Tippfehlern `minumum`/`auffix` → kein Minimum, keine Einheit. Dauer bzw. Schrittweite 0 → `DivisionByZeroError` in `StartWakeUpLight()`/`LoopWakeUpLight()`. | mittel | behoben: Formular korrigiert, Prüfung von Dauer/Schrittweite |
| 3 | RGBW `StartWakeUpLight()` | Bleibt `wakeup_light_params` mit `step > 0` stehen (Timer verloren, Abbruch durch Fehler), verweigert der Start dauerhaft („almost active“); keine Prüfung, ob `start_ts + duration` längst vorbei ist. | mittel | behoben: veralteter Lauf (Ende + 2 Schritte vorbei) wird verworfen |
| 4 | RGBW `SyncFromDevice()` | `RGB2Kelvin()` liefert `false` (z. B. Licht aus, RGB 0/0/0) → `SetValue('ColorTemp', false)` auf Integer-Variable. | gering | behoben: `false` wird nicht übernommen |
| 5 | RGBW `ApplyChanges()`/`MessageSink()` | `VM_UPDATE`-Registrierungen werden nie aufgehoben: nach Wechsel von `chan1_instID` lösen die alte Geräte-Variablen weiter `SyncFromDevice()` aus; bei KR_READY Registrierung auch bei inaktiver/ungültiger Instanz. | gering | behoben: `UnregisterMessages([VM_UPDATE])` in `ApplyChanges()`, Anmeldung nur bei `IS_ACTIVE`, `MessageSink()` prüft Status und Sender |
| 6 | RGBW `SetBrightness()` | `L=` mit Nachkommastellen (z. B. `33.3`), keine Bereichsprüfung. | gering | behoben: ganzzahlig, Bereich 0..1 |
| 7 | WRCD `Transmit()` | Nur Signal gesetzt (keine Zeilen) → Zugriff auf undefiniertes `$parameter['lines']`. | gering | behoben: Default `[]` |
| 8 | WRCD `Deliver()` | Keine Statusprüfung; bei ungültiger Konfiguration existiert `LastSync` nicht → Fehler bei `GetValue()`. | gering | behoben: Statusprüfung, Rückgabe `bool` |
| 9 | WRCD `SetLine()` | Textlänge (`$maxCharOnly`/`$maxCharWithIcon` ungenutzt) und Sonderzeichen `,` `{` `}` `=` (Trenner in `COMBINED_PARAMETER`) nicht geprüft. | Hinweis | behoben: nur Hinweis im Debug (Text bleibt unverändert, da Grenzen des Geräts nicht verifiziert) |
| 10 | WRCD `*Decode()` | Ungenutzt und fehlerhaft (`strtolower()` gegen Großbuchstaben-Tags). | Hinweis | behoben: entfernt |
| 11 | beide | Tippfehler in Debug-/Variablentexten (`succed`, `sempahore`, `almost active`, `CLOUD_AND_MOOON`, `Color temperatur`); Debug-Texte mit `'$level'` in einfachen Anführungszeichen. | Hinweis | behoben (`CLOUD_AND_MOON` nur Doku/Tag, übertragen wird die Nummer) |
| 12 | RGBW | `SetPower()`/`SetBrightness()`/`FadeOutLight()` nahezu identisch; `Kelvin2HSV()` berechnet `$v`, gibt aber `$brightness` zurück. | Hinweis | behoben: `InterruptWakeUpLight()`/`TransmitLevel()`; `Kelvin2HSV()` liefert begrenztes V |
| 13 | `library.json` | `url` zeigt auf `…/HomematicUtilities` statt `…/IPSymconHomematicUtilities`; `build` = 0 (15 Commits). | gering | behoben: `url` korrigiert, `build-init` → 16 |
| 14 | README | HmIP_RGBW nicht dokumentiert (Funktionen, Properties, Profil `HmIPRGBW.Kelvin`); Versions-Historie noch im README statt `CHANGELOG.md`; `.github/workflows/style.yml` noch vorhanden. | Hinweis | behoben: README ergänzt (dabei falsche WRCD-GUID korrigiert), CHANGELOG.md, `.github/` entfernt |

## Geprüft, ohne Befund

- `php -l`, JSON (`library.json`, `module.json`, Actions, Übersetzungen): sauber.
- Formatierung (`php-cs-fixer`): sauber.
- Übersetzungen: alle Captions/`Translate()`-Texte vorhanden.
- CommonStubs `4f74add` (`GetArrayElem()` liefert bei Nicht-Array den Default): für das Modul nur eine Verbesserung; `b9a87e5` (OAuth-Helfer) wird nicht genutzt.
- **WebHooks/OAuth (v1.8, `5c26173`, 17.12.2026: Darstellungen, Mindestversion 8.0)**: keine WebHooks, kein OAuth-Rückruf.

- **18.12.2026, Nachtrag (`#n`)**: nur `Migrate()` (Voreinstellung `use_presentation` für bestehende Instanzen) und CommonStubs `2d6111f`; an WebHooks/OAuth nichts geändert, keine erneute Prüfung nötig. Auf ips-prod neu geladen, ohne Fehler.
