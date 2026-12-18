# Review

- Letztes Review: 01.12.2026
- Geprüfter Stand: v1.7 (9e0f36a v1.7) + Änderungen im offenen CHANGELOG-Eintrag

## Befunde

| # | Stelle | Befund | Status |
|---|--------|--------|--------|
| 1 | `CheckModuleUpdate()` | Schwelle `1.13` (aus Pulsecounter übernommen) statt `1.3` → nach jedem Update „Update abschließen“ nötig | behoben |
| 2 | `ReceiveData()` | Nachricht ungeprüft dekodiert; bei unbekanntem `Type` undefiniertes `$ndata`; Daten auch bei inaktiver Instanz verarbeitet | behoben |
| 3 | `ProcessData()` | fehlende `zeitpunkt`/`sec_seit_reset`/`WLAN_Signal_dBm` setzten 0 bzw. `''`; `vars` mit Default `''` (foreach auf String) | behoben |
| 4 | Formular | Button „IMPORT“ rief `ProcessData('')` auf und setzte nur „Letzte Aktualisierung“ | entfernt |

## Bewusste Entscheidungen

- Idents `PurchasePower`/`DeliveryPower` (kWh) und `PurchaseEnergy`/`DeliveryEnergy` (kW) sind semantisch vertauscht benannt; bleiben aus Kompatibilitätsgründen (Archiv, Skripte)

## Organisatorisches

- Versions-Historie aus README nach `CHANGELOG.md` verschoben
- GitHub-Action (Style-Check) entfernt, CommonStubs auf `463fbb9`
- Build per `build-init` auf 14 gesetzt (13 Commits + 1)

## Nachträge

- **07.12.2026, v1.8.1**: Fremdzeichen: Übersetzungsschlüssel `__variableprofile__`, README (`_Typ_`). CommonStubs `463fbb9` → `7eea3f4`; keine Geheimnisse im Debug, daher kein `GetInformationFormAction(true)`.
- **WebHooks/OAuth**: keine (Empfang über Server-Socket).

- **18.12.2026, v1.9: Darstellungen (`ModuleVarProfile()`: Wifi, sec, kWh, kW, Switch), Profile nur ohne Darstellungen, `Migrate()`, Mindestversion 8.0, CommonStubs `2d6111f`; README-Properties korrigiert (enthielten die von Pulsecounter).** Test auf ips-test (Instanzen mit Profil und mit Darstellungen, alle Modul-Typen/Felder, `GetValueFormatted()`-Vergleich): gleich bis auf bekannte Abweichungen (Abschneiden statt Runden, Werte außerhalb der Texte) und veraltete Profile auf ips-test. **WebHooks/OAuth**: keine.
