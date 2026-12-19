# Review

## Letztes Review

- 28.11.2026 (abgeschlossen 29.11.2026)
- Stand: v1.2 (`42e974a`) + Änderung an `UpdateCertificate()` → v1.3 (Build 12)
- Thema: `CertificateAuthority` der WebServer-Instanz mit den Intermediates füllen, Prüfung des heruntergeladenen Zertifikats

## Befunde

| Befund | Status |
|---|---|
| `Certificate` nur noch mit dem Leaf statt der Fullchain | erledigt: Fullchain bleibt (nach Klärung mit Symcon), `CertificateAuthority` erhält zusätzlich die Intermediates |
| Loser Vergleich `!=` bei der Änderungserkennung | behoben: `(string) … !==` |
| `!`-Negation und doppelter Kommentar | behoben |

## Nachträge

- **07.12.2026, v1.4** (`76d88d0`): Header `X-API-KEY` über `MaskSecrets()`; Antwort mit privatem Schlüssel im Debug nur als Länge, vollständig nur bei „Geheimnisse im Debug anzeigen“; `GetInformationFormAction(true)`. Kein `LogMessage()` im Modul. Fremdzeichen in der README ersetzt. CommonStubs `7eea3f4`.
- **WebHooks/OAuth**: keine WebHooks, kein OAuth-Rückruf.

## Bewusste Entscheidungen

- **Cert Warden ist maßgeblich.** Der WebServer erhält genau das, was Cert Warden liefert. Kommen keine Intermediates, wird `CertificateAuthority` geleert.
- **Strenge Prüfung, im Zweifel abbrechen.** PEM-Format und Reihenfolge der Kette werden streng geprüft. Schlägt eine Prüfung fehl, behält der WebServer sein bisheriges Zertifikat.
- **Nicht umgesetzt**, weil bei Cert Warden/Let's Encrypt unnötig: Gültigkeit der Intermediates, Prüfung gegen den Truststore, Schutz vor Rückschritt auf ein älteres Zertifikat, Hostname-Prüfung (Wildcard).
- **WebHooks/OAuth (v1.5, `288eab9`, 17.12.2026: Darstellungen, Panel, Mindestversion 8.0)**: keine WebHooks, kein OAuth-Rückruf.

- **18.12.2026, Nachtrag (`#n`)**: nur `Migrate()` (Voreinstellung `use_presentation` für bestehende Instanzen) und CommonStubs `2d6111f`; an WebHooks/OAuth nichts geändert, keine erneute Prüfung nötig. Auf ips-prod neu geladen, ohne Fehler.

- **19.12.2026, Umstellung auf IPSModuleStrict (Major-Release)**: Signaturen/Rückgabetypen, Mindestversion 8.2, CommonStubs `3547a24`; PHPStan Level 5 ohne Befunde zu Rückgabe-/Argumenttypen; auf ips-test (neue Instanz, Formular, ApplyChanges) und ips-prod (Neuladen, Betrieb, Funktionstest durch den Benutzer) geprüft. WebHooks/OAuth: keine.
