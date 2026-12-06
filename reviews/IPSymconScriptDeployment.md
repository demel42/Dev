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

## Bewusste Entscheidungen

- `ReadAutoload()`/`WriteAutoload()` geben Fehler zusätzlich per `echo` aus – einmalig per Hand im Skript zur Initialisierung, `echo` ist dort das Mittel der Wahl (Benutzer, 06.12.2026)
- Im Repository gelöschte Skripte werden beim Abgleich nicht gelöscht, nur als „removed“ markiert – Hinweis an den Anwender, der selbst entscheidet (Benutzer, 06.12.2026)
