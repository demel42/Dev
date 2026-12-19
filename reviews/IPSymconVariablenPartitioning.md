# Review

- Letztes Review: 04.12.2026 (Claude)
- Geprüfter Stand: v1.7.1 (Commit-Basis `origin/main`, 24 Commits) mit CommonStubs `7eea3f4`

## Befunde

| # | Befund | Schwere | Status |
| - | ------ | ------- | ------ |
| 1 | `ApplyChanges()` hebt die `VM_UPDATE`-Registrierung nie auf: nach Wechsel der Quellvariable schreibt die alte Quelle weiter in die Ziele; bei deaktivierter Instanz läuft `UpdateVariable()` weiter | hoch | behoben 1.7.2 (`UnregisterMessages()`, Prüfung Status/Sender in `MessageSink()`) |
| 2 | Re-Aggregation in `ApplyChanges()`: Vergleich mit der Quelle statt der Zielvariable (nie wahr) und undefinierte Konstante `archivID` (würde mit Error abbrechen) | mittel | behoben 1.7.2 |
| 3 | `RepartioningVariable()`: `AC_GetLoggedValues(..., 0)` liefert max. 10000 Werte je 30-Tage-Block, ältere Werte gehen ohne Meldung verloren | mittel | behoben 1.7.2 (seitenweises Nachladen; dabei auch: letzter Block auf Endzeit begrenzt, `variableData` der anderen Ziele bleibt erhalten) |
| 4 | `RepartioningVariable()`: Endwert der Zielvariable = Rohwert der Quelle (ohne Offset), bei Endzeit ≠ jetzt fehlt der letzte Wert im Archiv, Abzug des Startwerts auch bei Nicht-Zählern, es werden alle Archivdaten des Ziels gelöscht (nicht nur der Zeitraum) | mittel | behoben 1.7.2 (a–c); d: es werden weiterhin alle Archivwerte gelöscht, Sicherheitsabfrage sagt das jetzt (Entscheidung des Benutzers 04.12.2026) |
| 5 | Fehlermeldung „must greater than 0“ passt nicht zum Übersetzungsschlüssel („must be greater“) → unübersetzt | niedrig | behoben 1.7.2 |
| 6 | `RequestAction('Destination')` prüft nicht, ob das Ziel existiert/aktiv ist → Fehler bei `GetValue('VAR_…')` | niedrig | behoben 1.7.2 |
| 7 | `MessageSink(KR_READY)` / `ChangeDestination()`: keine Prüfung auf deaktivierte Instanz bzw. vorhandene Quellvariable | niedrig | behoben 1.7.2 |
| 8 | Stil: `json_decode()` ungeprüft, `!in_array`, `isset() ? :` | Stil | behoben 1.7.2 (`GetDestinations()`, `GetVariableData()`) |
| 9 | README: Tippfehler („wur Bildeung“, Sonderzeichen in „Nuةzung“) | Doku | behoben 1.7.2 |

## Bewusste Entscheidungen

- Keine Geheimnisse im Debug (keine Zugangsdaten, keine Netzwerkzugriffe) → `MaskSecrets()` / `GetInformationFormAction(true)` nicht nötig.

- **15.12.2026, v1.8**: Darstellungen statt Variablenprofilen (Property `use_presentation`) für die Variable „Ziel“ (String-Aufzählung, Werte als String); Instanzprofil `VariablenPartitioning_<ID>.Destinations` nur ohne Darstellungen; Experten-Bereich mit Profil-Schaltfläche; neu `Destroy()` löscht das Instanzprofil. ips-prod: Instanz 39486 umgestellt, Profil per `DeleteVarProfiles()` gelöscht. Offen (Vorschlag, nicht umgesetzt): Zielvariablen übernehmen nur das Profil der Quelle; hat die Quelle eine echte Darstellung, liefert 9.1 `VariableProfile` leer → Ziel ohne Darstellung; ggf. Darstellung der Quelle übernehmen. **WebHooks/OAuth**: keine.

- **18.12.2026, v1.9**: Modul-Informationen im Experten-Bereich, `Migrate()`, Mindestversion 8.0, CommonStubs `2d6111f`. Vom Benutzer geprüft. **WebHooks/OAuth**: keine.

- **19.12.2026, Umstellung auf IPSModuleStrict (Major-Release)**: Signaturen/Rückgabetypen, Mindestversion 8.2, CommonStubs `3547a24`; PHPStan Level 5 ohne Befunde zu Rückgabe-/Argumenttypen; auf ips-test (neue Instanz, Formular, ApplyChanges) und ips-prod (Neuladen, Betrieb, Funktionstest durch den Benutzer) geprüft. WebHooks/OAuth: keine.
