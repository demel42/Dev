# Review

- **Letztes Review**: 30.11.2026
- **Geprüfter Stand**: `2766187` (v1.27b1) + Änderungen für v1.28 (Thread-Sender, KR_READY), CommonStubs `4f74add`
- **Umfang**: `IntegrityCheck/module.php` (Schwerpunkt Thread-Überwachung, Start/Timer, Property-Auswertung), `library.json`, README/CHANGELOG

## Befunde

| # | Stelle | Befund | Schwere | Status |
|---|--------|--------|---------|--------|
| 1 | `MessageSink()` | Timer bei `KR_READY` liefen auch bei deaktivierter bzw. ungültig konfigurierter Instanz. | gering | behoben: nur bei `IS_ACTIVE` |
| 2 | `PerformCheck()`, `MonitorThreads()` | `IPS_GetName()` für ScriptID/SenderID/Sender nur nach Bereichsprüfung; bei gelöschtem Objekt Fehler mitten in der Schleife. | mittel | behoben: `ObjectName4Thread()` prüft `IPS_ObjectExists()` |
| 3 | `MonitorThreads()` | `Sender` ist i. d. R. ein Text (z. B. „TimerEvent“); `IsValidID()` mit Text bzw. `IPS_GetName()` mit String unter `strict_types` → TypeError möglich. | gering | behoben: nur numerischer Sender wird als Objekt behandelt |
| 4 | `ApplyChanges()`, `PerformCheck()`, `MonitorThreads()` | Nach `json_decode()` wurde der Roh-String statt des Ergebnisses geprüft; bei ungültigem JSON `foreach` über `null`. | gering | behoben: `is_array()` |
| 5 | `CompleteModuleUpdate()` (< 1.16) | `array_unshift()` auf ungeprüftes `json_decode()`-Ergebnis. | gering | behoben: Default `[]` |
| 6 | Thread-Schleifen | Debug-Ausgaben mit `print_r` jedes Threads (u. a. jede Minute). | Hinweis | entfernt bzw. wieder auskommentiert |
| 7 | `PerformCheck()`/`MonitorThreads()` | Dauer-Berechnung und Thread-Auswertung sind doppelt implementiert. | Hinweis | offen, kein Handlungsbedarf |
| 8 | ganzes Modul | Einige `!`-Negationen (`!is_file`, `!in_array`, `!IPS_ObjectExists`) entgegen Stilregel. | Hinweis | offen, Altbestand |

## Geprüft, ohne Befund

- CommonStubs `4f74add`: `GetArrayElem()` liefert bei Nicht-Array jetzt den Default. Für das Modul nur eine Verbesserung.
- Formatierung (`php-cs-fixer`): sauber.

## Bewusste Entscheidungen

- **`ObjectName4Thread()` lokal**: kleiner Helfer `Name(ID)` mit Existenzprüfung; Kandidat für CommonStubs.

- **18.12.2026, v1.29**: Formular (Panel „Protokollierung und Debug“ bzw. Experten-Bereich mit Modul-Informationen), Mindestversion 8.0, CommonStubs `2d6111f`, `use_presentation` + `Migrate()` (Standardprofile). keine WebHooks/OAuth. Getestet auf ips-test (Laden, Formular, Migrate an bestehender Instanz, Darstellungen).

- **19.12.2026, Umstellung auf IPSModuleStrict (Major-Release)**: Signaturen/Rückgabetypen, Mindestversion 8.2, CommonStubs `3547a24`; PHPStan Level 5 ohne Befunde zu Rückgabe-/Argumenttypen; auf ips-test (neue Instanz, Formular, ApplyChanges) und ips-prod (Neuladen, Betrieb, Funktionstest durch den Benutzer) geprüft. WebHooks/OAuth: keine.
