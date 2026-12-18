# Review

- **Letztes Review**: 03.12.2026
- **Geprüfter Stand**: v1.20, Commit `38436df` (+ offene Änderung KR_READY/`module_disable`)
- **Umfang**: `KeConnectP30udp/module.php`, `libs/local.php`, Übersetzungen, Actions, README, Modul-Metadaten

## Befunde

| # | Schwere | Befund | Status |
|---|---------|--------|--------|
| 1 | hoch | `SetSurplusPower()`: scheitert die Umschaltung 3→1 Phase, bleibt `$n_phases` = 3, der Strom wird aber trotzdem ×3 genommen (`$current *= $n_phases`) → auf 3 Phasen mit dem dreifachen Überschussstrom. Zusätzlich doppeltes `&& $phase_dynamic` im 1→3-Zweig. | behoben: bei abgelehnter Umschaltung 3→1 bleibt der bisherige Ladestrom unverändert (keine Unterbrechung, vgl. Entscheidungen); 1→3 abgelehnt → weiter auf 1 Phase, begrenzt auf das Maximum |
| 2 | mittel | `SetMaxChargingCurrent()`: Wert > `MaxSupportedCurrent` wurde zu 0 (Laden gestoppt), bei unbekanntem Maximum (0) jeder Wert. | behoben (Begrenzung auf Maximum) |
| 3 | mittel | `ExecuteCmd()`: bei gleichem Befehl immer volle 5 s (`t_COM_pause`) bzw. 2 s nach `ena 0` gewartet, unabhängig vom Abstand; Wartezeit außerhalb der Semaphore. | behoben (Restzeit, innerhalb Semaphore) |
| 4 | mittel | Deaktivierte/ungültige Instanz: `ReceiveData()` verarbeitete Broadcasts und setzte `StandbyUpdate` auf 1 s, das dann ohne Zurücksetzen abbrach (Timer sekündlich); KR_READY startete Timer. | behoben |
| 5 | mittel | `IsCommandResponse()`: JSON-Broadcast ohne `ID` galt bei offenem Nicht-report-Befehl als Antwort (nur bei Unicast-Port = Broadcast-Port). | behoben |
| 6 | niedrig | `DecodeReport()` report 1: Prüfung auf Ident `'Backend'` statt `'ComBackend'` → Variable „Kommunikations-Backend“ wurde nie gesetzt. | behoben |
| 7 | niedrig | `LogMessage` bei beiden Fehlercodes mit undefiniertem `$error`. | behoben |
| 8 | niedrig | `ChargingUpdate()`: `ExecuteCmd('report 3', 'report 100')` – zweites Argument wird ignoriert, es wird nur report 3 abgerufen. | behoben (Argument entfernt; report 100 wird beim Laden nicht benötigt, Beginn/Ende lösen per Broadcast ein `StandbyUpdate` aus) |
| 9 | niedrig | `DecodeTstamp()` nutzte die optionale Variable `LastBoot`. | behoben (Buffer `LastBoot`) |
| 10 | niedrig | Fehlendes `timeQ` (undef. Index, `setdatetime` bei jedem Update), `preg_match` auf int-Default, `socket_last_error(false)`, `setenergy` mit Nachkommastellen. | behoben |
| 11 | Stil | `json_decode` ungeprüft (`use_fields`, Broadcast, Reports, `CmdData`), `isset ? :`, doppelte Property-Abfragen, tote `version >= 1.9`-Zweige, String-Defaults bei Integer-Properties, `$values` nicht initialisiert. | behoben |
| 12 | niedrig | Formular: zwei Felder `TAG`; Actions mit kopierter Restzeile `$noticeBases`. | behoben |
| 13 | kosmetisch | Fehlende/fehlerhafte Übersetzungen, doppelter Schlüssel in `translation.json`. | behoben |
| 14 | Doku | README: Mindestversion 6.0 statt 6.2, falscher Wert für Überschussladen (2 statt 100), `SetSurplusPower` und mehrere Properties fehlten, Funktionsumfang leer. | behoben |
| 15 | Struktur | Kein `CHANGELOG.md`, `build` = 0 (167 Commits), GitHub-Action vorhanden, CommonStubs auf `6c96e44`. | behoben (CommonStubs `7eea3f4`, Build 168) |

## Bewusste Entscheidungen

- Abgelehnte Phasenumschaltung 3→1 (Benutzer, 03.12.2026): Ladestrom unverändert lassen statt auf 0 – kurzzeitig etwas Netzbezug ist akzeptabel, eine Unterbrechung nicht (BMW meldet bei jeder Unterbrechung eine defekte Wallbox). Phasenumschaltung ist beim Benutzer bisher nicht im Einsatz, Test im Sommer geplant.
- `SurplusPower` wird in `SetSurplusPower()` immer gleich am Anfang übernommen (Benutzer, 03.12.2026): der Wert ist eine Vorgabe von außen, keine Folge der Steuerung; Ergebnis der Steuerung steht in `MaxChargingCurrent`/`MainsConnectionPhases`.

- `SetMaxChargingCurrent()` ignoriert das Ergebnis von `checkAction()` (auskommentiertes `return`), weil die Überschuss-Steuerung die Funktion auch in der Betriebsart „Überschussladen“ aufruft; in der Visu ist die Aktion dann gesperrt.
- Keine Zugangsdaten im Modul → `MaskSecrets()` nicht nötig; kein WebHook/OAuth.
- Aktualisierungsintervall beim Laden < 5 s wird durch die Pause der Wallbox (gleicher Befehl ≥ 5 s) faktisch auf ~5 s gestreckt.

## Nachträge

- **07.12.2026, v1.21.1**: Übersetzung „aus“ mit kyrillischem s (U+0455) korrigiert; bestehendes Profil `KebaConnect.OperationMode` per `CheckModuleUpdate()`/`CompleteModuleUpdate()` (nur Bezeichnung, Icon/Farbe bleiben).
- **WebHooks/OAuth**: keine.

- **15.12.2026, v1.22**: Darstellungen statt Variablenprofilen (Property `use_presentation`); 18 Profile als Definition; Profile nur ohne Darstellungen in `ApplyChanges()`; Darstellung wird nach `MaintainAction()` zur Laufzeit nachgeführt (EnableCharging, MaxChargingCurrent, ChargingEnergyLimit, UnlockPlug, MainsConnectionMode); SurplusPower mit Aktion als Werteingabe; Fehlercode: Hex-Platzhalter `%05x` nicht als Darstellung abbildbar (auch Symcons „in Darstellung konvertieren“ liefert Unsinn) → bekannte Codes als Text, sonst „Fehler <Zahl>“ dezimal (`ErrorCodeMapping()` gemeinsam mit `ErrorCode2Text()`). ips-prod: Wallbox umgestellt, 17 Profile gelöscht; `KebaConnect.Power` bleibt (4 eigene Variablen „Energieverteilung“); Altprofile AvailPower/EnableCharging/MainsConnection/MainsConnection3p unbenutzt, nicht in der Modulliste (Benutzer kann sie von Hand löschen). **WebHooks/OAuth**: keine.

- **18.12.2026, v1.23**: Build per `build-init` korrigiert (Commit „typo“ ohne Build → 172). Panel „Protokollierung und Debug“ (`log_no_parent`), Modul-Informationen im Experten-Bereich, `Migrate()`, Mindestversion 8.0, CommonStubs `2d6111f`; `CompleteModuleUpdate()` legt Profile nur ohne Darstellungen an. Beim Neuladen auf ips-prod war ein Modul-Update abzuschließen (Ursache unklar, nicht durch diese Änderung). **WebHooks/OAuth**: keine.
