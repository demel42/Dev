# Review

- Letztes Review: 01.12.2026
- Geprüfter Stand: v2.20 (fb148d3) + Änderungen für 2.21

## Behoben (2.21)

- `MessageSink()`: Timer bei KR_READY nur noch, wenn `GetStatus() == IS_ACTIVE` (vorher auch bei deaktivierter bzw. ungültig konfigurierter Instanz).
- `CheckMessages()`: `memory_limit` wird korrekt umgerechnet (K/M/G); bei `-1` (unbegrenzt) wird kein Snapshot mehr als „zu groß“ verworfen.
- `CheckMessages()`: undefinierte Variable `$r` in der Debug-Ausgabe bei nicht dekodierbarem Snapshot; Prüfung jetzt über `is_array()`.
- `Message()`: Fehlermeldungen nennen den übergebenen Wert von Severity/Facility statt des Defaults; Socket wird auch bei einem Sendefehler geschlossen.
- `Message()`, Format BSD: erzeugte einen IETF-Header (`<pri>1 <ISO-Zeit> host program - - -: msg`); jetzt RFC3164 (`<pri>Mmm dd hh:mm:ss host program: msg`), mit rsyslog getestet (01.12.2026).

## Bewusste Entscheidungen

- `Message()` meldet Fehler weiterhin per `echo` und Rückgabe `-1` (Rückmeldung an den Aufrufer der öffentlichen Funktion).

- **18.12.2026, v2.22**: Formular (Panel „Protokollierung und Debug“ bzw. Experten-Bereich mit Modul-Informationen), Mindestversion 8.0, CommonStubs `2d6111f`, `use_presentation` + `Migrate()` (Standardprofile). keine WebHooks/OAuth. Getestet auf ips-test (Laden, Formular).

- **19.12.2026, Umstellung auf IPSModuleStrict (Major-Release)**: Signaturen/Rückgabetypen, Mindestversion 8.2, CommonStubs `3547a24`; PHPStan Level 5 ohne Befunde zu Rückgabe-/Argumenttypen; auf ips-test (neue Instanz, Formular, ApplyChanges) und ips-prod (Neuladen, Betrieb, Funktionstest durch den Benutzer) geprüft. WebHooks/OAuth: keine.
