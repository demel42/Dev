# Symcon-Scripts (ips-prod): systemspezifische Angaben außerhalb der zentralen Konfiguration

Regel (Benutzer, 08.12.2026): Systemspezifische Angaben (IP-Adressen, Hosts, URLs der eigenen Installation, Benutzer, Passwörter, Tokens …) gehören in die zentrale Konfiguration **36325** (`GetLocalConfig()`), nicht in die einzelnen Scripts. Gilt für produktiv genutzte Scripts; Scripts zum Ausprobieren dürfen solche Details enthalten. Welche der Fundstellen Probier-Scripts sind, ist noch offen (Name/Auslöser erst mit MCP auf ips-prod sichtbar).

Scripts unter „Test“ (24369) sind durchgestrichen – nicht relevant (09.12.2026).

Stand 08.12.2026, gesucht im Spiegel `~/Dev/symcon-scripts/ips-prod` (Werte bewusst nicht aufgeführt).

| Script | Zeile | Art | Bemerkung |
|---|---|---|---|
| 13808 | 39 | IP + Passwort in URL (`?pw=`) | im Code verwendet (`CURLOPT_URL`) |
| 13808 | 13–22 | IP + Passwort in URL | `curl`-Beispiele im Kommentar, gleicher Wert |
| 13808 | 76 | `$server`/`$port` | Herkunft beim Review prüfen |
| ~~12498~~ (Test) | 28, 29 | Passwort, Host | Zeile 44 zusätzlich `password = "…"` im Text (Kommentar/Heredoc prüfen) |
| ~~55215~~ (Test) | 37, 38 | Benutzer, Passwort | URL aus `$ip`/`$port` (Zeile 62), Herkunft prüfen |
| ~~38215~~ (Test) | 97 | Token | Zeile 59 zusätzlich `token = "…"` im Text |
| 12419 | 12 | Host | |
| 22396 | 5 | URL (eigene Installation) | |
| 30489 | 5 | URL (eigene Installation) | |
| ~~15772~~ (Test) | 37 | `8.8.8.8` | öffentliches Ping-Ziel – kein Systemwert, ggf. trotzdem zentral |

Noch nicht betrachtet: fest eingetragene **Objekt-IDs** (siehe Spalte „IDs“ im Katalog) – ob sie ebenfalls zentral gehören, mit dem Benutzer klären.

## Hinweise für die Umsetzung
- 36325 wird per `__autoload.php` in **jedes** Script geladen: ein Syntax- oder Laufzeitfehler dort legt alle Scripts lahm → nur in sich abgeschlossen ändern, vorher `php -l`.
- `$other_map` in `GetLocalConfig()` ist für solche Werte vorgesehen (zurzeit leer). Bei fehlendem Ident: `false` + Log-Eintrag – Aufrufer müssen `false` prüfen.
- Zugangsdaten in Debug-/Log-Ausgaben maskieren.
