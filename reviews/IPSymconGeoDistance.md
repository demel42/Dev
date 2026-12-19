# Review

- **Letztes Review**: 02.12.2026
- **Geprüfter Stand**: `e9b5001` (v1.3) + Fixes für die nächste Version, CommonStubs `7eea3f4` (aktualisiert von `6c96e44`)
- **Umfang**: `GeoDistance/module.php`, `libs/local.php`, Übersetzungen, `library.json`, README

## Befunde

| # | Stelle | Befund | Schwere | Status |
|---|--------|--------|---------|--------|
| 1 | `Calc()` | Argument von `acos()` durch Rundung > 1 bei (nahezu) identischen Punkten → `NAN` (≈ 4 % zufälliger identischer Punkte). | mittel | behoben (Begrenzung auf -1 … 1) |
| 2 | `Calc()` | Koordinaten als String → TypeError in `deg2rad()` (`strict_types`). | gering | behoben: `is_numeric()` + `(float)`, sonst `false` |
| 3 | `Calc()` | Unvollständiges _home_loc_ fiel stillschweigend auf die Location-Instanz zurück. | gering | behoben: nur `null` → Location, sonst `false` |
| 4 | README/Repo | Badge 6.0 statt 7.0, `$InstanzID` als `string`, Historie im README, `build` = 0. | Hinweis | behoben: README, `CHANGELOG.md`, `build-init` → 14 |
| 5 | Repo | `.github/workflows/style.yml` noch vorhanden (in GoogleMaps und CommonStubs entfernt). | Hinweis | behoben (`.github/` entfernt) |

## Bewusste Entscheidungen

- Formel (Kosinussatz, Erdradius ≈ 6370,7 km) bleibt unverändert, damit die Ergebnisse gleich bleiben; Genauigkeit für den Zweck ausreichend.
- `Calc()` ohne Rückgabetyp (Signatur unverändert, kein Reload nötig).

## Geprüft, ohne Befund

- `php -l`, JSON, `php-cs-fixer`: sauber. Kein WebHook, kein OAuth, keine Geheimnisse im Debug → modulübergreifende TODOs nicht betroffen.

- **18.12.2026, v1.5**: Formular (Panel „Protokollierung und Debug“ bzw. Experten-Bereich mit Modul-Informationen), Mindestversion 8.0, CommonStubs `2d6111f`. keine WebHooks/OAuth. Getestet auf ips-test (Laden, Formular).

- **19.12.2026, Umstellung auf IPSModuleStrict (Major-Release)**: Signaturen/Rückgabetypen, Mindestversion 8.2, CommonStubs `3547a24`; PHPStan Level 5 ohne Befunde zu Rückgabe-/Argumenttypen; auf ips-test (neue Instanz, Formular, ApplyChanges) und ips-prod (Neuladen, Betrieb, Funktionstest durch den Benutzer) geprüft. WebHooks/OAuth: keine.
