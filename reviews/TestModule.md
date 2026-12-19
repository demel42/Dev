# Review TestModule

Kein vollständiges Review; nur Prüfungen beim Anfassen.

## Stand v1.4 (12.12.2026)
- Keine WebHooks, kein OAuth-Rückruf (`RegisterHook()`/`ProcessHookData()`/`ProcessOAuthData()` nicht vorhanden). (v1.6.1, v1.6.2 – 14.12.2026: unverändert)
- Zweck: Rumpfmodul ohne Funktion, dient als Testträger (z. B. Darstellungen statt Variablenprofilen, s. `claude/symcon/todo.md`).

- **19.12.2026, Umstellung auf IPSModuleStrict (Major-Release)**: Signaturen/Rückgabetypen, Mindestversion 8.2, CommonStubs `3547a24`; PHPStan Level 5 ohne Befunde zu Rückgabe-/Argumenttypen; auf ips-test (neue Instanz, Formular, ApplyChanges) und ips-prod (Neuladen, Betrieb, Funktionstest durch den Benutzer) geprüft. WebHooks/OAuth: keine.
