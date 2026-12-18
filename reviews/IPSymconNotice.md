# Review

- Letztes Review: 29.11.2026
- Geprüfter Stand: Commit `8dd89cf` (v1.15) + uncommittete Änderungen für 1.16 (Kachel-Visualisierung, Actions)
- Umfang: komplettes Modul (NoticeBase, NoticeRule, NoticeEvent, libs/local.php, actions/*, README), ohne Submodule

## Befunde – Änderungen 1.16 (Kachel-Visu)

| # | Schwere | Ort | Befund | Status |
|---|---------|-----|--------|--------|
| 1 | hoch | NoticeBase `GetFormActions()`, NoticeRule `GetFormActions()` | Testbereich: Webfront- und Kachel-Zeile verwenden beide die Namen `instID`/`sound` → die Buttons greifen auf die falschen Felder zu | behoben |
| 2 | mittel | NoticeBase `DeliverTileVisu()` | Default `TargetID` ist 0 (= Wurzel des Objektbaums, ein reales Objekt) statt 1 (= „ungültig“) | behoben |
| 3 | mittel | `actions/switchValueBooleanWithLog.json` | Log-Vorlagen enthalten `{VALUE, valueFormatted}`, der Code ersetzt aber nur `{VALUE}` → Platzhalter landet wörtlich im Log. `{VALUE, …}` gehört nur ins `format` | behoben |
| 4 | mittel | NoticeBase `DeliverTileVisu()` | Log-Ziel `TargetEncode($user_id, 'wf')` statt `'tile'` (Copy & Paste) | behoben |
| 5 | niedrig | NoticeBase `GetTargetList()` | vergessene Debug-Zeile mit Tab-Einrückung; php-cs-fixer meldet sie | behoben |
| 6 | niedrig | `DeliverTileVisu()` | `TargetID` aus Params/Defaults wird gemeinsam mit Webfront genutzt; eine WF-ID ist in der Kachel-Visu evtl. nicht vorhanden | behoben |
| 7 | niedrig | `DeliverTileVisu()` | Text wird nicht auf 256 Zeichen gekürzt (Titel schon auf 32) | behoben |
| 8 | niedrig | library.json | `VISU_*` braucht Symcon ≥ 7.0, compatibility ist 6.2. Nur erreichbar, wenn eine Kachel-Instanz existiert, in der Praxis also unkritisch | behoben |
| 9 | niedrig | libs/local.php | `TileVisuSounds()` ist identisch mit `WebfrontSounds()` | behoben |
| 10 | niedrig | translation.json | „Tile visualisation defaults“ fehlt; `__function__`-Marker auf nicht existierendes `DeliverWebfrontNotification` umbenannt | behoben |
| 11 | niedrig | README | Kachel-Visu nicht dokumentiert (Features, Properties, Ziel-Tag `tile`, Parameter `sound`) | behoben |
| 12 | niedrig | Versionierung | CHANGELOG.md angelegt, build-init ausgeführt (135); Version/Datum 1.16 waren von Hand gesetzt | behoben |

## Befunde – schon vorher vorhanden

| # | Schwere | Ort | Befund | Status |
|---|---------|-----|--------|--------|
| A | hoch | NoticeEvent `Notify()` | `severity_increase` rechnet mit `$severity`, bevor es gesetzt ist, und das Ergebnis wird danach überschrieben → Funktion wirkt nie | behoben |
| B | mittel | NoticeRule `TriggerRule()` | `params` werden immer vom ersten Empfänger genommen (`foreach … break`), nicht vom Empfänger des jeweiligen Ziels | behoben |
| C | niedrig | NoticeRule `TriggerRule()` | Rückgabe ist immer `false` (`$result` wird nie gesetzt) | behoben |
| D | niedrig | NoticeBase `DeliverScript()` | Log-Ziel `TargetEncode($user_id, 'failed')` statt `'script'` | behoben |
| E | niedrig | NoticeBase `BuildHtmlBox()` | Nachricht wird nicht HTML-escaped; `<tdata>` ist kein gültiges Tag (`<tbody>`) | teilweise (tbody behoben) |
| F | niedrig | NoticeBase Benutzerliste | Mail-Regex `[a-zA-z…]` (A-z umfasst Sonderzeichen), `.` nicht maskiert | behoben |
| G | niedrig | NoticeEvent `ShowNoticeDetails()` | kein Fallback auf subject/message/severity bei Recovery (anders als `Notify()`) | behoben |
| H | Stil | diverse | `!`-Negation (NoticeBase:297, :1885), ungeprüfte `json_decode`, `isset()?:` statt `??` | behoben |

## Nachträge

- **07.12.2026, v1.17**: 25 Debug-Ausgaben (Parameter, Empfänger, Ziele, Script-Ergebnisse, ungültiges Params-JSON) über `MaskSecrets()` – `script_params`/Empfänger-Params können Tokens der Zustell-Scripte enthalten; `GetInformationFormAction(true)` in allen drei Modulen. `LogMessage()` ohne Parameter – nichts zu tun. Fremdzeichen in der README. CommonStubs `7eea3f4`.
- **WebHooks/OAuth**: keine.
- Offen weiterhin: E (HTML-Box ohne Escaping, bewusst).

## v1.18.1 (18.12.2026)

- Fix: `CheckPresenceState()` las das Profil `Notice.Presence` direkt (`IPS_GetVariableProfile`) – bei Darstellungen ohne Profil Warnungen und Anwesenheitsstatus nicht mehr setzbar; jetzt über CommonStubs `CheckVarProfile4Value()` (Fallback auf `ModuleVarProfile()`). Vom Benutzer per `RequestAction()` getestet. Übrige Module durchgesehen: sonst nur mit `IPS_VariableProfileExists()` abgesichert oder im Migrationscode.
- `Migrate()` in NoticeBase/NoticeEvent (CommonStubs `2d6111f`); auf ips-prod ohne Wirkung (alle Instanzen hatten `use_presentation` schon gespeichert)
- WebHook-Prüfung: keine WebHooks, kein OAuth

## Bewusste Entscheidungen

- Test-Button Kachel-Visu nutzt `TargetID` = 1: Objekt-ID 1 ist (seit Symcon 8) der Platzhalter für „ungültig“, 0 ist die Wurzel des Objektbaums, reale IDs liegen in 10000–59999.
- „Schweregrad erhöhen“ (NoticeEvent) wirkt nur auf normale Meldungen (nicht auf Wiederherstellung) und nur für Info…Alarm; „unbekannt“ und „Debug“ bleiben unverändert.
- NoticeRule: Steht dasselbe Ziel mehrfach in der Empfängerliste, gelten die Params des ersten aktiven Eintrags mit diesem Ziel.
- #6: keine eigene Logik für getrennte `TargetID`; seit Fix B gelten die Params pro Empfänger, `TargetID` daher je Empfängerzeile angeben (im README beschrieben).
- #8: `compatibility` bleibt 6.2; `DeliverTileVisu()` prüft stattdessen per `function_exists('VISU_PostNotificationEx')`.
- E: Mitteilungstexte werden in der HTML-Box bewusst **nicht** escaped, damit HTML in Mitteilungen (z. B. `<b>`) weiter möglich ist.
- H: `json_decode` mit direkter Prüfung (`== false`/`!= false`) bleibt unverändert; nur ungeprüfte Stellen wurden angepasst.
- **WebHooks/OAuth (v1.18, `8df3f1e`, 17.12.2026: Darstellungen, Panel, Mindestversion 8.0)**: keine WebHooks, kein OAuth-Rückruf.
