# Review

- Letztes Review: 29.11.2026
- Geprüfter Stand: v1.13 (8ab7db0) + uncommitted Änderungen für 1.14

## Behoben (1.14)

- `doCommunication()`: `fgets()` === false → `TypeError`; unvollständige `LIST`-Antwort wird jetzt als Fehler gewertet; nach `fwrite()`-Fehler kein doppeltes `fclose()` mehr (Rückgabe jetzt „Erfolg“ statt „Timeout“).
- `MessageSink()`: Timer bei KR_READY nur noch, wenn `CheckStatus() != STATUS_INVALID`.
- `ApplyChanges()`: Bei `IS_NOSERVICE` wird der Timer gesetzt (Wiederaufnahme), kein `return false` mehr.
- `Execute{Set,Cmd,Login,Logout}()`: `false` von `performQuery()` wird abgefangen.
- `performQuery()`: Status bei Verbindungsfehler wird gesetzt (Vergleich mit `DP_ups_status` war immer falsch); Passwort nicht mehr im Debug.
- `UpdateData()`: Convert-Script überschreibt den Variablentyp der vordefinierten Datenpunkte nicht mehr; Prüfung einheitlich über `IPS_ScriptExists()`.
- `UpdateData()`, add_fields: Wert wird einmal mit dem richtigen Ident (`DP_…`) und der konfigurierten Typumwandlung gesetzt; `$vartype` stammt immer aus dem Feld.
- Convert-Script: Aufruf zentral in `ConvertValue()`; nur leere Ausgabe = „keine Umrechnung“ (`"0"` wird übernommen).
- Boolean-Datenpunkte über `filter_var(…, FILTER_VALIDATE_BOOLEAN)` (`yes/on/true/1` → true, sonst false).
- Properties `use_fields`/`add_fields` werden über `GetListProperty()` geprüft dekodiert.

## Nachträge

- **07.12.2026, v1.15**: Passwort im Debug (Login, NUT-Kommando `PASSWORD`) statt fest `***` über `MaskSecrets()`/`GetUnmaskSecretsUntil()`, `GetInformationFormAction(true)`. Kein `LogMessage()`. Fremdzeichen in der README. CommonStubs `7eea3f4`.
- **WebHooks/OAuth**: keine.

## Bewusste Entscheidungen

- `ExecuteLogin()`/`ExecuteLogout()`: `LOGIN` gilt nur für die Verbindung eines Aufrufs (jeder PHP-Durchlauf öffnet/schließt die TCP-Verbindung). Für `SET`/`INSTCMD` nicht nötig (USERNAME/PASSWORD je Verbindung); dauerhafte Anmeldung wie `upsmon` bräuchte einen Client Socket als Parent – nicht vorgesehen (Entscheidung 07.12.2026). Im README beschrieben (v1.15).
- `GetListProperty()` und `ConvertValue()` bleiben lokal im Modul, keine Verlagerung nach `CommonStubs` (Entscheidung 29.11.2026).

## v1.16 (17.12.2026)
- Darstellungen (Status mit Text/Farbe, Laufzeit als Dauer s/min/h), Panel „Protokollierung und Debug“ (Passwort-Unmaskierung), Experten-Bereich, Mindestversion 8.0, CommonStubs `f5f9bd2`. Profile identisch (Testskript), doppeltes NUTC.sec entfallen.
- WebHook-/OAuth-Prüfung: keine WebHooks, kein OAuth.
- Getestet: ips-test (Kopie ZZNutTest, Profil/Darstellung), ips-prod Instanz 21403.
- Idee: Dauer-Darstellung (s/min/h) ggf. als Funktion in CommonStubs (DurationPresentation) – nur vorschlagen, wenn ein weiteres Modul Sekunden-Werte hat.

## v1.16#1 (17.12.2026)
- Laufzeit als Dauer per CommonStubs `DurationPresentation()` (Ausgabe unverändert), CommonStubs `2371df2`.
- WebHook-/OAuth-Prüfung: keine WebHooks, kein OAuth.

- **18.12.2026, Nachtrag (`#n`)**: nur `Migrate()` (Voreinstellung `use_presentation` für bestehende Instanzen) und CommonStubs `2d6111f`; an WebHooks/OAuth nichts geändert, keine erneute Prüfung nötig. Auf ips-prod neu geladen, ohne Fehler.
