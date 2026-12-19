# Review

- Letztes Review: 04.12.2026 (Claude)
- Geprüfter Stand: v1.10 (`origin/main`, 38 Commits) + lokaler Fix `MessageSink()` (KR_READY bei deaktivierter Instanz), CommonStubs `7eea3f4`

## Befunde

| # | Befund | Schwere | Status |
| - | ------ | ------- | ------ |
| 1 | `ExecuteAction()`: bekommt es die Semaphore nicht (z. B. weil `CheckConditions()` gerade das Feiertags-Script ausführt), kehrt es ohne neuen Timer zurück; der nächste Aufruf liegt außerhalb der Toleranz von 5 s → Aktionen fallen stillschweigend aus | mittel | behoben 1.10.1 (Retry nach 1 s, Toleranz 60 s, keine Doppelausführung über `executed`) |
| 2 | Aktionen (`IPS_RunAction`) und Feiertags-Script (`IPS_RunScriptWaitEx`, bis zu 3× je Bereich, Beispiel-Script mit HTTP-Abruf) laufen innerhalb der Semaphore (5 s) → blockieren andere Läufe, gleichzeitige Neuberechnungen werden verworfen | mittel | behoben 1.10.1 (Aktionen nach `IPS_SemaphoreLeave()`, Feiertags-Ergebnis je Tag im Buffer `HolidayCache`; `CheckConditions()` wiederholt nach 1 s) |
| 3 | Bereich ohne Referenzvariable, der Wochenplan hat an dem Tag (und am Folgetag) keinen Abschnitt für die Aktion → Schaltzeit wird 00:00 Uhr | mittel | behoben 1.10.1 |
| 4 | Bereich mit Referenzvariable, der Wochenplan hat an dem Tag keinen Abschnitt für die Aktion → keine Begrenzung, es wird zur Referenzzeit geschaltet | – | bleibt so (Entscheidung des Benutzers 04.12.2026) |
| 5 | `CheckConditions()`: `IPS_GetEvent()` ohne Prüfung, ob der Wochenplan noch existiert | niedrig | behoben 1.10.1 |
| 6 | `ExecuteAction()`: Aktion ohne Inhalt (Spalte `add` = `false`) → `json_decode()` ungeprüft, Fehler bei `IPS_RunAction()` | niedrig | behoben 1.10.1 |
| 7 | Gelöschte Referenzvariable wird stillschweigend wie „keine Referenz“ behandelt (feste Zeit aus dem Wochenplan) | niedrig | behoben 1.10.1 |
| 8 | Stil: `json_decode()` ungeprüft (`state`, `time_definitions`), `!in_array`, `isset() ? :` | Stil | behoben 1.10.1 |
| 9 | README: „Zeitversatz in Sekunden“ – es gibt inzwischen die Spalte „Einheit“; Tippfehler | Doku | behoben 1.10.1 |
| 10 | `CompleteModuleUpdate()`, Block < 1.4: Die Aktionen werden aus der alten Eigenschaft `actions` nach `time_definitions[].actions` übernommen, `actions` bleibt aber gefüllt (Altlast; auf ips-prod am 09.12.2026 per Script in allen 13 Instanzen geleert). Vorschlag: nach der Übernahme `IPS_SetProperty($this->InstanceID, 'actions', json_encode([]))`. | niedrig | behoben 10.12.2026 (Nachtrag v1.10.1: eigener Block `< 1.10.1` in `CheckModuleUpdate()`/`CompleteModuleUpdate()`, Hinweis nur bei gefüllter `actions`) |

## Hinweise (bleiben so, Entscheidung des Benutzers 04.12.2026)

- Nach einem Neustart berechnet `CheckConditions()` bei `KR_READY` alle Timer neu (Timer gehen verloren, das ist hier also abgedeckt). Schaltzeiten, die in die Ausfallzeit fielen, werden nicht nachgeholt.
- Beim Deaktivieren der Instanz bleiben die synchronisierten zyklischen Ereignisse aktiv und lösen zum zuletzt gesetzten Zeitpunkt noch einmal aus.

## Bewusste Entscheidungen

- Keine Geheimnisse im Debug (keine Zugangsdaten, keine Netzwerkzugriffe im Modul) → `MaskSecrets()` / `GetInformationFormAction(true)` nicht nötig.

## WebHooks
- Keine WebHooks und kein OAuth (geprüft 10.12.2026, v1.10.1).

- **18.12.2026, v1.11**: Formular (Panel „Protokollierung und Debug“ bzw. Experten-Bereich mit Modul-Informationen), Mindestversion 8.0, CommonStubs `2d6111f`, `use_presentation` + `Migrate()` (Standardprofile). keine WebHooks/OAuth. Getestet auf ips-test (Laden, Formular).

- **19.12.2026, Umstellung auf IPSModuleStrict (Major-Release)**: Signaturen/Rückgabetypen, Mindestversion 8.2, CommonStubs `3547a24`; PHPStan Level 5 ohne Befunde zu Rückgabe-/Argumenttypen; auf ips-test (neue Instanz, Formular, ApplyChanges) und ips-prod (Neuladen, Betrieb, Funktionstest durch den Benutzer) geprüft. WebHooks/OAuth: keine.
