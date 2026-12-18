# Review

- **Letztes Review:** 30.11.2026
- **Geprüfter Stand:** v1.10 (Commit `02b0c0c`) plus Änderungen für v1.11
- **Umfang:** Diff in `OpenSprinkler/module.php`, `libs/local.php`, Übersetzungen, README, `library.json`

## Befunde

Status: offen / erledigt / verworfen

### Aus den aktuellen Änderungen

| # | Stelle | Befund | Status |
|---|--------|--------|--------|
| 1 | `libs/local.php` `WeatherReasonMapping()` | Text `not configured` passte nicht zum Übersetzungsschlüssel `weather server not configured` und blieb deshalb unübersetzt. Außerdem fehlten Übersetzungen für `Unknown weather reason/status`, und es stand „resolve“ statt „resolved“ | erledigt |
| 2 | `module.php` Stationstypen 2, 4, 5, 6 | `GetArrayElem(..., '.sd', 0)` liefert ohne `sd` ein `int`: Wegen `strict_types` führt `explode()` bzw. `substr()` dann zu einem TypeError. Der `default`-Zweig nutzt ein undefiniertes oder veraltetes `$sd` aus einem früheren Schleifendurchlauf | erledigt (Default `''`, `(string)`, `??`) |
| 3 | `module.php` Backup-Aufräumen | Durch den Wechsel von `.csv` zu `.json` würden alte `.csv`-Backups nie mehr gelöscht. `$dname` stand ohne `preg_quote` im Regex | erledigt (`\.(json\|csv)$`, `preg_quote`) |
| 4 | `module.php` OTC-Station | `explode('\0', $sd)` trennt am Text `\0` (Backslash + 0), nicht am NUL-Byte. Das Format von `sd` bei OTC laut Firmware prüfen (ein NUL-Byte überlebt die JSON-Ausgabe der Firmware vermutlich gar nicht). Betrifft nur die Debug-Ausgabe | erledigt (Format an echtem Datensatz geprüft: `<Token 32 Zeichen>,<Zielstation 2 Hex-Ziffern, 0-basiert>`; Anzeige `[Sxx]` wie bei IP, Token im Debug maskiert) |
| 5 | `module.php` Meldung „kein Wasserverbrauch“ | Ohne Wasseruhr wird der Verbrauch aus `flow` der MQTT-Nachricht berechnet. Ignoriert ein Kreis den Durchflusssensor („no flow measuring“) oder kommt `flow=0` aus einem anderen Grund, gibt es bei jedem Lauf ≥ 60 s eine Fehlwarnung. Ggf. `ignore_sn1/2` bei Durchflusssensor ausnehmen | erledigt (gewarnt wird nur bei Wasseruhr oder nicht ignoriertem Durchflusssensor) |
| 6 | Profil `OpenSprinkler.YesNo` | Wird nicht mehr angelegt, bleibt auf bestehenden Systemen aber verwaist stehen. Ggf. einmalig in `ApplyChanges()` löschen, wenn es keine Variable mehr verwendet | verworfen (wurde nie genutzt; bleibt auf bestehenden Systemen stehen, Übersetzungen entfernt) |
| 7 | `libs/local.php` | `WeatherStatusMapping()` wiederholt die Texte aus den Assoziationen von `OpenSprinkler.WeatherQueryStatus`. Die Assoziationen könnten aus dem Mapping erzeugt werden | erledigt (Profil wird aus dem Mapping erzeugt, Tippfehler in den Texten korrigiert) |
| 8 | `docs/sendNotification.php` | Das Beispielskript kennt nur `type == 'flow'`. Der neue Typ `usage` fällt auf `$message` zurück (funktioniert, könnte aber ergänzt werden) | erledigt |

### Schon vorher vorhanden

| # | Stelle | Befund | Status |
|---|--------|--------|--------|
| 9 | `UpdateVarProfileAssociations()` | Fehler werden jetzt mit `@` unterdrückt. Das ist vertretbar, verdeckt aber auch echte Fehler | verworfen (bewusst) |

## Bewusste Entscheidungen

- GitHub-Action `.github/workflows/style.yml` entfernt (wie in CommonStubs); Formatierung lokal per `php-cs-fixer`

## Nachträge

- **07.12.2026, v1.12**: `pw=<md5>` (für die API gleichwertig zum Passwort) in jeder URL und vollständige Controller-Daten (`ja`: ggf. OTC-Token, MQTT-/E-Mail-Passwort, IFTTT-/Wetter-Key) im Debug → `MaskDebug()` (`MaskSecrets()` mit md5 und Feldern `pw`/`ifkey`/`key`) für URL, Antwort und 38 `print_r()`-Ausgaben; `GetInformationFormAction(true)`. Kein `LogMessage()`. Fremdzeichen in `module.php`, README, CHANGELOG. CommonStubs `7eea3f4`.
- **WebHooks/OAuth**: keine. (erneut geprüft für v1.13, 13.12.2026: keine Einstiege von außen; Änderung betrifft nur Darstellungen/Variablenprofile) (erneut geprüft für v1.13.1, 13.12.2026: weiterhin keine WebHooks/OAuth) (v1.13.2: unverändert) (v1.13.3, 14.12.2026: unverändert, nur Darstellung)

- **15.12.2026, v1.13.4**: Standardprofile über `CommonMaintainVariable()` (CommonStubs `a6483dc`, `StandardProfile2Presentation()`). WebHooks/OAuth: unverändert (nur Variablenpflege angefasst).

- **15.12.2026, v1.13.5**: Variablenprofile (Modul und Instanz) nur noch ohne Darstellungen anlegen/pflegen; Auswahl der Kreise/Programme aus den Attributen; `ModuleVarProfileNames()`/`InstanceVarProfileNames()` für `DeleteVarProfiles()` (CommonStubs `4d5210d`); toter Übersetzungsabschnitt `ControllerState` entfernt. WebHooks/OAuth: unverändert. Auf ips-prod: 14 Reste per Testskript und 37 Profile per Löschfunktion (Test-DC) entfernt, ohne Folgewarnungen.

- **18.12.2026, v1.14**: Panel „Protokollierung und Debug“ (Geheimnisse), Modul-Informationen im Experten-Bereich, `Migrate()`, Mindestversion 8.0, CommonStubs `2d6111f`. Vom Benutzer geprüft. **WebHooks/OAuth**: keine.
