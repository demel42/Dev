# Review

- Letztes Review: 01.12.2026 (ips-prod)
- Geprüfter Stand: v1.19 (9d9d2cd) + offene Änderungen für 1.20 (Track-Historie, KR_READY-Fix)

## Befunde

| # | Befund | Status |
|---|--------|--------|
| 1 | `AC_ReAggregateVariable()` nach jedem `AC_AddLoggedValues()` auf `Position`: laut Doku nötig (Aggregate sonst ungültig), reaggregiert aber jedes Mal das ganze Archiv – bei aktiver Historie fast bei jedem Poll | zurückgestellt: bleibt vorerst, Benutzer informiert sich, später erneut besprechen (Optionen: entfernen / gedrosselt, z. B. 1× täglich / auf ips-test ausprobieren) |
| 2 | Live-`SetValue('Position')` (Zeitstempel = Abfragezeit) und Historie (Zeitstempel = Messzeit) landen beide im Archiv → Positionen redundant mit versetzter Zeit | bewusst so belassen, im README beschrieben |
| 3 | Stil: `!is_array(...)` (3×), `json_decode` ohne `@`, redundantes `$time <= 0` | behoben |
| 4 | `TrackHistoryLast` wird bei Tracker-Wechsel/Deaktivieren nicht zurückgesetzt | behoben (Reset in `ApplyChanges()`, Dubletten per Zeitstempel gefiltert) |
| 5 | Versions-Historie 1.20 im README ohne Inhalt | behoben |
| 6 | Modul noch im alten Format: kein `CHANGELOG.md`, `build` = 0 (69 Commits), `module-version.sh` nicht nutzbar | behoben (CHANGELOG.md, build-init) |

## Bewusste Entscheidungen

- Doppelte Zeitstempel werden vor `AC_AddLoggedValues()` herausgefiltert (sonst Fehler).
- Track-Historie nur bei aktivem Logging der Variable `Position`.
- `AC_ReAggregateVariable()` bleibt vorerst drin: ohne Neuaggregation ist das Archiv nicht vollständig wie erwartet (siehe Befund 1).
- Live-Einträge von `Position` bleiben neben der Historie im Archiv: redundant, aber inhaltlich korrekt (letzte bekannte Position zur Abrufzeit); Weglassen würde den aktuellen Wert einfrieren, nachträgliches Löschen wäre wegen asynchronem Logging fehleranfällig.

## Nachträge

- **07.12.2026, v1.21**: IO: Passwort (`platform_token` in den Postdata), Access-Token (Antwort, `params`, new/clear) und `authorization`-Header im Debug über `MaskSecrets()` (6 Stellen), `GetInformationFormAction(true)`. `LogMessage()` geprüft: API-URLs ohne Query – nichts zu tun. Fremdzeichen: Konstante `IS_DEVICEMISSING`, Übersetzungsschlüssel `__variableprofile__`, „Breitengrad“, `docs/Position2GoogelMaps.php`. CommonStubs `7eea3f4`.
- **WebHooks/OAuth**: keine.

## v1.22 (17.12.2026)
- Darstellungen (Schalter für Signalton/-licht/Live-Tracking, Dauer min/h über CommonStubs `DurationPresentation()` `2371df2`), Panel „Protokollierung und Debug“, Experten-Bereiche, Mindestversion 8.0.
- Fix: `curl_exec_timeout` wird verwendet (war fest 30 s; todo erledigt).
- Fix: ohne aktives Gateway Warnung im Sekundentakt (Timer nach ApplyChanges auf 1 s, UpdateData kehrte ohne neues Intervall zurück) → normales Intervall.
- Befund 1 (AC_ReAggregateVariable) weiterhin zurückgestellt.
- WebHook-/OAuth-Prüfung: keine WebHooks, kein OAuth.

- **18.12.2026, Nachtrag (`#n`)**: nur `Migrate()` (Voreinstellung `use_presentation` für bestehende Instanzen) und CommonStubs `2d6111f`; an WebHooks/OAuth nichts geändert, keine erneute Prüfung nötig. Auf ips-prod neu geladen, ohne Fehler.

## v1.23 (19.12.2026)
- Anlass: HTTP 429 beim Öffnen des Konfigurators (`GetIndex()` mit einem Abruf je Kombination aus Tracker und Tier).
- `GetIndex()`: Tier- und Trackerdetails in einem `/bulk`-Abruf (vom Benutzer mit dem Konfigurator getestet, Liste stimmt); JSON-Prüfung der Listen.
- IO: HTTP 429 → Pause gemäß `Retry-After` (Sekunden/HTTP-Datum, sonst 300 s, max. 3600 s) im Buffer `RateLimitedUntil`; Prüfung in `GetAccessToken()` (deckt alle Abrufe ab); Zugangstest mit eigener Meldung. Status bleibt `IS_HTTPERROR`.
- CommonStubs `c4cd0b0`; `AdjustAction()` kommt bereits aus CommonStubs (todo-Punkt für TractiveGPS damit erledigt).
- WebHook-/OAuth-Prüfung: keine WebHooks, kein OAuth.
- Befund 1 (AC_ReAggregateVariable) weiterhin zurückgestellt.
