# Review

- **Letztes Review**: 30.11.2026
- **Geprüfter Stand**: v1.9, Commit `4039524`; danach CommonStubs auf `4f74add` aktualisiert
- **Umfang**: `Markdown/module.php`, `libs/local.php`, Übersetzungen, README, Modul-Metadaten (Parsedown nicht geprüft)

## Befunde

| # | Schwere | Befund | Status |
|---|---------|--------|--------|
| 1 | hoch | Reflected XSS im Editor: `html_varID` aus `$_GET` geht ungeprüft in den JS-String `save_url` (`GetEditorPage`), wenn `IsValidID()` false liefert (z. B. `</script><script>…`). Gleiches für `$header` (Titel/Variablenname) im `<h3>`. | behoben (1.10) |
| 2 | mittel | Editor-Seite verwendet fest `../../hook/Markdown/load|save` statt des konfigurierten Hooks → bei einer zweiten Instanz (README empfiehlt dafür eigenen Hook) laufen Laden/Speichern über die erste Instanz (andere Items/Zugangsdaten, ggf. 404). | behoben (1.10) |
| 3 | mittel | `save`: `json_decode` ungeprüft, `$jdata['text']` ohne Default → bei leerem/kaputtem Body TypeError in `SetValueString`. | behoben (1.10) |
| 4 | niedrig | `json_decode` der Property `items` überall ungeprüft; `$item['markdown_varID']`/`['html_varID']`/`['title']` ohne `?? …`. | behoben (1.10) |
| 5 | niedrig | Hook-Passwort als `ValidationTextBox` statt `PasswordTextBox`; Vergleich nicht per `hash_equals`. | behoben (1.10) |
| 6 | niedrig | `GetEditorPage()` macht `echo` statt `return`; `ProcessHookData` gibt danach zusätzlich `null . PHP_EOL` aus. | behoben (1.10) |
| 7 | niedrig | Editor/Highlight per CDN mit `latest` (SimpleMDE unmaintained) – kein Pinning/SRI. | behoben (1.10, EasyMDE 2.21.0) |
| 8 | niedrig | Doppelte HTML-Variablen-Prüfung in `editor`/`save` (Item-Suche per `FindItem()` zusammengefasst); nach `if (substr($uri,-1)=='/') die()` ist die folgende Bedingung immer wahr. | behoben (1.10) |
| 9 | niedrig | `isset(...) ? … : …` statt `??` (Hook-Parameter, `Convert2HTML`-Opts); `!isset` bei `PHP_AUTH_*` (Negationsregel). | behoben (1.10) |
| 10 | niedrig | Listen-Default `'add' => 0` für Variablen-IDs (seit Symcon 8: `1` = kein Objekt); README nennt ebenfalls 0. | behoben (1.10) |
| 11 | kosmetisch | Tippfehler in Fehlertext/README; Editor-Texte fest deutsch. | behoben (1.10) |
| 12 | Struktur | Kein `CHANGELOG.md` (Historie im README), `build` = 0 (24 Commits). | behoben (1.10) |

## Bewusste Entscheidungen

- CDN-Ressourcen (EasyMDE, highlight.js) mit fester Version + SRI-Hash; bei Versionswechsel Hashes neu berechnen (`openssl dgst -sha384 -binary <datei> | openssl base64 -A`).

- "Editor öffnen" mit Zugangsschlüssel (03.12.2026): `user:pass@` in der URL ignoriert Safari/iOS. Deshalb ein zufälliger Token (nur im Buffer `EditorToken`, 8 Stunden, beim Öffnen der Konfiguration verlängert), den `ProcessHookData()` alternativ zu Basic Auth akzeptiert; Aufrufe per iframe/Link weiterhin nur mit Basic Auth. Auf dem iPad getestet.

- Kein dauerhaft gültiger (signierter) Editor-Link für iframe/Link in Variablen (03.12.2026, verworfen): wäre ein zweites Passwort im Klartext in der Variable und würde die Absicherung unterlaufen; dort bleibt der Login-Dialog (Basic Auth).

- `SafeMode` standardmäßig aus: HTML im Markdown ist gewollt (Ausgabe in eigene `~HTMLBox`).

- **18.12.2026, v1.11**: Formular (Panel „Protokollierung und Debug“ bzw. Experten-Bereich mit Modul-Informationen), Mindestversion 8.0, CommonStubs `2d6111f`. WebHook-Code nicht geändert (nur Formular/Darstellungen), keine erneute Prüfung nötig. Getestet auf ips-test (Laden, Formular).
