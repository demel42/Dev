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

## Bewusste Entscheidungen

- **Cert Warden ist maßgeblich.** Der WebServer erhält genau das, was Cert Warden liefert. Kommen keine Intermediates, wird `CertificateAuthority` geleert.
- **Strenge Prüfung, im Zweifel abbrechen.** PEM-Format und Reihenfolge der Kette werden streng geprüft. Schlägt eine Prüfung fehl, behält der WebServer sein bisheriges Zertifikat.
- **Nicht umgesetzt**, weil bei Cert Warden/Let's Encrypt unnötig: Gültigkeit der Intermediates, Prüfung gegen den Truststore, Schutz vor Rückschritt auf ein älteres Zertifikat, Hostname-Prüfung (Wildcard).
