# Review

- **Letztes Review:** 06.12.2026
- **Geprüfter Stand:** v1.6 (`main`, 49 Commits) plus lokale, nicht committete Änderung in `MessageSink()` (Timer bei KR_READY nur ohne `module_disable`, vom Benutzer 02.11.2026)
- **Umfang:** `ScriptDeployment/module.php`, `libs/local.php`, README, Pflege (CHANGELOG, Build, CommonStubs, `.github`)

## Offen

Pflege
- kein `CHANGELOG.md` (Historie im README), `build` = 0 → CHANGELOG anlegen, `build-init`
- CommonStubs 7 Commits zurück (`6c96e44` → `7eea3f4`), Rest `libs/CommonStubs/.style`, `.github` (Style-Action) entfernen
- README: `WriteAutoload()`/`ReadAutoload()` mit `string &$err`; `BuildExport()` undokumentiert; Tippfehler

Fehler
- `PerformAdjustment()`: Abbruch nach `SyncRepository()` ohne `IPS_SemaphoreLeave()` → Instanz bleibt gesperrt; leeres `TopArchive` überschreibt `CurrentArchive`
- `PerformCheck()`: Download per `file_get_contents()` ohne Timeout/HTTP-Prüfung; bei Abbruchpfaden kein `SetCheckTimer()`
- Mapping-Funktion: `$mapping_function($ident)` ohne `function_exists()` → Fatal Error bei Tippfehler/fehlender `__autoload.php`
- `CheckFileList()`: `files` aus `dictionary.json` ungeprüft (`?? []`, Pflichtfelder)
- Dateinamen aus `dictionary.json` ungeprüft in Pfaden (`files/<filename>`) – beim Schreiben der Diff-Kopie (`chg`) auch außerhalb des Verzeichnisses möglich → `basename()`-Prüfung
- `PerformAdjustment()`: Namensvergleich per `preg_match('/' . $name . …)` ohne `preg_quote()` (Sonderzeichen); `SetObjectInfo()` ebenso
- `diffFiles()`: Pfade ohne `escapeshellarg()`, Plattform-Zuordnung weicht von `CheckFileList()` ab (Docker-Varianten), `exec('')` bei unbekannter Plattform; `execute()` ungenutzt
- `Location2ParentChain()`: leere `location` → Kategorie mit leerem Namen unter Root

Sonstiges
- Debug: Download-URL kann Zugangsdaten enthalten → `MaskSecrets()`, `GetInformationFormAction(true)`
- Code-Stil: `isset() ? :` → `??`, `@$x = json_decode(...)` → `$x = @json_decode((string) …)`

## Bewusste Entscheidungen

- `ReadAutoload()`/`WriteAutoload()` geben Fehler zusätzlich per `echo` aus (Skript-Ausgabe), Rückgabe über `&$err`
- Im Repository gelöschte Skripte werden beim Abgleich nicht gelöscht (nur als „removed“ markiert)
