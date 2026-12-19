# Review

- **Letztes Review:** 06.12.2026
- **Geprüfter Stand:** v1.6 → umgesetzt in v1.7; (`main`, 49 Commits) plus lokale, nicht committete Änderung in `MessageSink()` (Timer bei KR_READY nur ohne `module_disable`, vom Benutzer 02.11.2026)
- **Umfang:** `ScriptDeployment/module.php`, `libs/local.php`, README, Pflege (CHANGELOG, Build, CommonStubs, `.github`)

## Erledigt in v1.7 (06.12.2026)

- Pflege: CHANGELOG.md angelegt (Historie aus README), Build initialisiert (50), CommonStubs `7eea3f4`, `.github` und Rest `libs/CommonStubs/.style` entfernt, README korrigiert (`&$err`, `BuildExport()`, `tstamp` statt `timestamp`)
- `PerformAdjustment()`: Semaphore wird auf allen Abbruchpfaden freigegeben; leeres TopArchive bricht ab
- `PerformCheck()`: `DownloadArchive()` mit Timeout, HTTP 200 und ZIP-Signatur; Timer zu Beginn neu geplant; KR_READY nur ohne `module_disable`
- Mapping-Funktion per `function_exists()`; fehlt sie, gelten alle `requires` als unbekannt
- `ValidateDictionaryFiles()`: nur reine Dateinamen (`basename`), `name` Pflicht – die drei Pakete auf ips-prod (security, inventory, basics) bestehen
- `preg_quote()` bei Namenssuche und `SetObjectInfo()`; `diffFiles()` mit `escapeshellarg()` und gemeinsamer Plattform-Zuordnung; `execute()` entfernt; leere `location` = Wurzel
- Debug: Download-URL maskiert (`MaskUrl()`, auch `user:token@`), `GetInformationFormAction(true)`; Code-Stil

## Erweiterung v1.8 (06.12.2026): Quellsystem

- Ablauf des Benutzers: Skripte entstehen auf ips-prod, Repo pro Paket auf GitHub (`demel42/ips-deployment-*`), Clone unter `/space/symcon/script-deployment/<Paket>/clone`; Kindsysteme (ips-test, Familie) holen per URL
- Neu: `repository_path` (gesetzt = Quellsystem), `source_categories`, `excluded_objects`; „Quelle prüfen“, „Skript ins Paket aufnehmen“ (Select im Popup – Spalten-`onClick` einer Liste in einem ExpansionPanel der Aktionen löste nicht aus), „Ins Repository übernehmen“ (Dateien, dictionary.json, Version +1, tstamp, `requires` aus `GetLocalConfig('…')`, Verknüpfung in FileList); Commit/Push von Hand
- Verknüpft, aber nicht im Clone-dictionary → „nicht im Repository“, wird bei der Übernahme übergangen
- `CheckFileList()`: neu im Repository und schon verknüpft → Verknüpfung bleibt
- Getestet mit Paket security (26770): requires-Korrektur v4 gepusht, Aufnahme/Ausschluss, Prüfung/Abgleich auf ips-prod und ips-test
- Bekannt: neu aufgenommenes Skript erscheint auf dem Quellsystem bis Push + Prüfung als „im Repository gelöscht“ (Übergang)

## v1.8.1 (07.12.2026)

- „Skript ins Paket aufnehmen“ über Spalten-`onClick` der Kandidatenliste (Abschnitt Quellsystem dafür aus dem ExpansionPanel auf oberste Ebene geholt), Popup nur bei markierter Zeile
- Im Clone umbenannte Datei (Groß-/Kleinschreibung bzw. gleicher Name+Ort) wird dem verknüpften Skript zugeordnet („filename changed“), Übernahme stellt FileList um
- „Eintrag löschen“ für „nicht im Repository“ (nur FileList); Dateinamen-Vorschlag behält Groß-/Kleinschreibung, Eindeutigkeit ohne Groß-/Kleinschreibung
- `dictionary.json` wird per `JSON_PRETTY_PRINT` mit 4 Leerzeichen geschrieben (Benutzer einverstanden, 07.12.2026)
- Quellsystem-Bereich wieder ExpansionPanel (Listen im ColumnLayout, Laden beim Aufklappen), vorgemerkte Skripte in der oberen Liste mit „Vormerkung entfernen“, Listen bis 20 Zeilen – vom Benutzer getestet
- WebHook-Prüfung: keine WebHooks, kein OAuth

## v1.9 (12.12.2026)

- Quellsystem: „Skript aus Paket entfernen“ (Popup mit Select aller Paketskripte, Vormerkung im Buffer `SourcePendingRemoval`, Option Ausschluss); „Ins Repository übernehmen“ löscht Datei, dictionary-Eintrag und Verknüpfung, Ausschluss nur per `UpdateFormField('excluded_objects', …)` (Store: kein `IPS_SetProperty`) – Benutzer übernimmt
- Getestet mit basics v40 (35884 auf ips-prod, 20767 auf ips-test): Quellsystem zeigt bis zum Abgleich den Eintrag als „fehlt“ (id 0, aus altem lokalen Archiv) – verschwindet beim Abgleich; Ziel: „im Repository gelöscht“, Skript bleibt
- WebHook-Prüfung: keine WebHooks, kein OAuth

## v1.10 (18.12.2026)

- Darstellungen optional (`use_presentation`), `Zustand` als Wertanzeige mit Intervallen (wie Profil `ScriptDeployment.State`), `Zeitstempel` als Datum/Uhrzeit; Profile nur ohne Darstellungen, erst in `ApplyChanges()`; Panel „Protokollierung und Debug“, Modul-Informationen im Experten-Bereich; Mindestversion 8.0; CommonStubs `2d6111f`
- Erstes Modul mit `Migrate()` (CommonStubs `MigratePresentationProperty()`): bestehende Instanzen 26770/30279/47095 → `use_presentation=false`, neue Instanz → `true` (Gegentest mit 11244, Variablen mit Darstellung), zweites Neuladen ändert nichts – getestet auf ips-prod
- WebHook-Prüfung: keine WebHooks, kein OAuth

## Bewusste Entscheidungen

- `ReadAutoload()`/`WriteAutoload()` geben Fehler zusätzlich per `echo` aus – einmalig per Hand im Skript zur Initialisierung, `echo` ist dort das Mittel der Wahl (Benutzer, 06.12.2026)
- Im Repository gelöschte Skripte werden beim Abgleich nicht gelöscht, nur als „removed“ markiert – Hinweis an den Anwender, der selbst entscheidet (Benutzer, 06.12.2026)

- **19.12.2026, Umstellung auf IPSModuleStrict (Major-Release)**: Signaturen/Rückgabetypen, Mindestversion 8.2, CommonStubs `3547a24`; PHPStan Level 5 ohne Befunde zu Rückgabe-/Argumenttypen; auf ips-test (neue Instanz, Formular, ApplyChanges) und ips-prod (Neuladen, Betrieb, Funktionstest durch den Benutzer) geprüft. WebHooks/OAuth: keine.
