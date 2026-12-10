# Symcon-Scripts (ips-prod): Vorgehen

Festgelegt mit dem Benutzer am 09.12.2026. Die Scripts werden nicht der Reihe nach einzeln durchgearbeitet; das wäre im Gesamtzusammenhang nicht zu überblicken und nicht zu testen. Stattdessen:

- **a) Prüfung aller Scripts auf syntaktische und programmatische Fehler**, einschließlich der Funktionsaufrufe (Parameter, Rückgabewerte). Danach Stück für Stück bereinigen.
- **b) Ungenutzte Funktionen und Funktionsteile finden** und mit dem Benutzer über das Entfernen entscheiden, um den Code zu vereinfachen. Begonnen am 08.12. mit HM-CC-RT-DN.
- **c) Gruppenschaltung ablösen** (✔ abgeschlossen 10.12.2026) (`DeviceRequest()`, `ExecuteDeviceRequest()`, `RunDeviceGroup()`) – **zuerst**, weil andere Punkte davon abhängen.

## Rahmen
- **Aktualität**: lebendes System – vor jeder Analyse oder Änderung spiegeln (`symcon-scripts-sync.sh`) und fremde Änderungen nennen.
- **Kategorie „Test“ (24369)**: Die Scripts darunter sind nicht produktiv und werden nicht geprüft. Welche das sind, ergibt sich erst aus dem Objektbaum (MCP ab 9.1 oder Export).
- **Homematic-Bestand**: Außer je einem **HM-LC-Dim1TPBU-FM** und **HM-LC-Sw4-Ba-PCB** gibt es nur HmIP. Jede andere Sonderbehandlung von HM-Geräten (alte Bauweise, altes Protokoll) kann entfallen.

## c) Gruppenschaltung – Stand
**ABGESCHLOSSEN (10.12.2026):** Ablaufpläne erzeugt und eingebunden, 15814 bereinigt, 47701 gelöscht; b) laut Benutzer ebenfalls bereinigt. Offen nur: **Rauchmelder-Alarm** testen, 53218 an / 31496 aus (Benutzer); SwitchtimeDetermination `CompleteModuleUpdate()` → `actions` leeren (Befund 10 in `reviews/IPSymconSwitchtimeDetermination.md`, Modul-Sitzung).

Aufrufe von `RunDeviceGroup()` (47701):
- 46313 – Rauchmelder-Auslösung: Gruppen 23621, 50641, 13501 (`on`), 28927 (`moveup`); `36906 light.on` (Netatmo) hat der Benutzer bereits entfernt
- 41273 – CO-Melder Wohnzimmer: Gruppe 28927 (`moveup`)
- 36142: nur auskommentiert
- 12125, 39545: binden DEVICEGROUP_HELPER ein, ohne ihn zu nutzen
- `ExecuteDeviceRequest()`, `ExecuteScheduledAction()`: in keinem Script aufgerufen (evtl. aus Ereignissen – mit Laufzeitdaten klären)

Idee: Ein Generator erzeugt aus einer Gruppe (Kategorie mit Links auf Geräte) und einem generischen Befehl einen Ablaufplan. Je Gerät ein Schritt „Statusvariable schalten“ (`{E616C2B2-A827-1712-4AE0-841C57B3DD74}`, Parameter `TARGET` = Instanz, `IDENT`, `ACTION` = Wert setzen `{46B65CA6-3098-4982-9A6C-B89DADBB0A96}` mit `VALUE`) – dasselbe Muster wie im vorhandenen Ablaufplan 33148.
- **Netatmo entfällt** (Benutzer, 09.12.2026): Die Netatmo-Aufrufe in `DeviceRequest()` können raus; der Generator braucht keine Netatmo-Behandlung.

### Stand 09.12.2026
- Generator in 46344 (Kategorie „Claude review“). Erzeugt je Gruppe einen Ablaufplan und **immer auch die Gegenrichtung** (Anweisung Benutzer): Leuchten/Poller `STATE` true/false, Dimmer ebenfalls über `STATE`, Rollläden `CONTROL` (1 auf, 0 stop, −1 ab).
- Der alte Dimmer in der Garderobe hat `STATE` über die Normierung bekommen (38435/28136).
- 12617 „Gruppe Poller (on)“ ist angelegt und vom Benutzer getestet: beide Poller geschaltet.
- Ablaufpläne liegen zunächst unter 15677; der Benutzer verschiebt sie. Nach dem Generator-Lauf werden sie von Hand gepflegt, die Gruppen-Kategorien entfallen.
- Danach: 46313 und 41273 auf `IPS_RunScript(<Ablaufplan>)` umstellen, dann DEVICEGROUP_HELPER, `DeviceRequest()` & Co. entfernen (→ b).

### Stand 09.12.2026, später
- Ablaufpläne mit 500 ms Pause nach jedem Schaltbefehl (Duty Cycle HM/HmIP, Muster des Benutzers in 12617), Namen „… an/aus/öffnen/schließen“:
  Gruppen: Aussenleuchten 22596/22203, Innenleuchten 43344/14497, Poller 12617/43564, Rolladen 59964 (öffnen)/31286 (schließen); kombiniert: **Alarm Rauchmelder an 53218 / aus 31496** (42 Geräte nacheinander – nicht mehrere Pläne parallel starten, wegen der Funklast).
- **46313** startet 53218, **41273** startet 59964; DEVICEGROUP_HELPER dort nicht mehr eingebunden (09.12.2026).
- Der Benutzer hat Generator und Ablaufpläne im Baum verschoben; neues Testscript 14774.
- Nächstes (→ b): DEVICEGROUP_HELPER 47701, `DeviceRequest()`, `ExecuteDeviceRequest()`, `ExecuteScheduledAction()` und die damit unbenutzten `HM_*`-Funktionen in 15814 entfernen; 12125, 39545, 36142 binden 47701 noch ein bzw. erwähnen ihn.

### Fundstellen außerhalb der Scripts (09.12.2026, settings.json gezielt durchsucht) – korrigiert
- `ExecuteDeviceRequest()` steht in 6 Instanzen von **SwitchtimeDetermination** (11237, 14355, 41017, 49323, 54512, 55598), aber nur in der **alten Eigenschaft `actions`** – Rest der Migration auf v1.4, die die Aktionen nach `time_definitions[].actions` übernommen, `actions` aber nicht geleert hat. **Wird nicht ausgeführt.** Ausgeführt werden Notice-Schaltaktionen (`NOTICE_BASE`, `SUCCEED_LOG`, `FAILURE_LOG`) auf die `STATE`-Variablen; Ziele stimmen (55598 → 34288 Poller Vorplatz – Verdacht auf Kopierfehler war falsch).
  → Vorschlag für das Modul SwitchtimeDetermination: in `Migrate()` die alte Eigenschaft `actions` leeren (in einer Sitzung im Modul klären).
- Damit unbenutzt: `ExecuteDeviceRequest()`, `ExecuteScheduledAction()`, `DeviceRequest()`, `RunDeviceGroup()`/47701 → entfernen bei b).
- 36142 (Gas-Melder Heizung) band DEVICEGROUP_HELPER noch ein, nachdem der Eintrag in 36325 entfernt war → Abbruch beim nächsten Lauf.
- Alarm-Test (53218/31496) bereitet der Benutzer in den nächsten Tagen vor.

### SwitchtimeDetermination – Aktionen (09.12.2026)
- Konsole meldet bei einigen Instanzen „Aktion passt nicht zum Ziel“: Die Schaltzeit-Aktion ist „Schalten auf Wert mit Protokoll“ in der **Enum-Variante** ({183D3E6B…}, `profileIsEnum`), das Ziel ist aber eine bool-Variable mit Darstellung „Schalter“ (60AE6B26). Läuft trotzdem (`IPS_RunAction()` prüft die Bedingungen nicht). Korrektur durch den Benutzer in der Konsole: **bool-Variante** ({EB576D63…}) wählen.
  Betroffen: 14355 (→40980), 41017 (→55484), 49323 (→23869), 55598 (→34288), 57502 Test-Kopie (→34288), vermutlich 54512 (→41311). Rollladen-Instanzen (`CONTROL`, `HM.ShutterControl`) passen.
- Alte Eigenschaft `actions` (Rest der Migration auf v1.4): mit Script 14774 in allen 13 Instanzen geleert (`'[]'` + `IPS_ApplyChanges`), erst 57502, dann alle – 09.12.2026 11:20, geprüft: Schaltzeiten unverändert, `ExecuteDeviceRequest` kommt in settings.json nicht mehr vor. (48165 hatte dort einen verwaisten Eintrag mit actionID 0 – Soll-Rolladenhöhe Waschküche 100 % –, nie ausgeführt.)
- **Für das Modul SwitchtimeDetermination** (eigene Sitzung im Modul): in `Migrate()` die alte Eigenschaft `actions` nach der Übernahme leeren.
- 09.12.2026: Enum-Variante → bool-Variante ({EB576D63-A0CE-828D-A826-FB65D5241AD9}) per 14774 umgestellt, wo das Ziel bool ist: Wochenpläne 40928, 15521, 27445, 58564 (Ziel = Elternobjekt) und Schaltzeiten 14355, 41017, 49323, 55598, 57502 – je 2 Aktionen, geprüft in settings.json, keine Fehler im Log. Enum-Variante bleibt nur bei Rollläden (`CONTROL`), dort korrekt.
- 09.12.2026: systemweite Prüfung `bin/symcon-action-check.py` fand 13 weitere unpassende Aktionen (Enum-Varianten von „Auf Wert schalten/setzen“ auf bool-Ziele mit neuer Darstellung). Umgestellt: Ablaufpläne 45807 (Test), 10047, 55458, 57920, 36865, 51024 direkt in der Datei; Wochenpläne 25755, 33449, 38909 per 14774. Danach: 0 unpassend, 1271 passend.

### b) 15814 bereinigt (10.12.2026 07:17)
- Entfernt (15 Funktionen, −462 Zeilen, 37.727 → 19.906 Bytes): DeviceRequest, ExecuteDeviceRequest, ExecuteScheduledAction, GetScheduledActionName; HM_DimmerBrighter/Darker/SetLevel, HM_ThermoSetTemperature, HM_ShutterMove/StepUp/StepDown (nur von DeviceRequest genutzt); HM_SwitchPowerToggle/Status, HM_ThermoToggleBoost, HM_ShutterCreateExtraVariables (ungenutzt; Letzteres in 40470 vorhanden). Behalten auf Wunsch: Util_IpInNet. Diff: `15814-b.diff`.
- Offen: 47701 löscht der Benutzer in Symcon; Generator 46344 nutzt DeviceRequest nicht mehr produktiv (Test).

## a) Fehlerprüfung – Stand 10.12.2026 (✔ abgeschlossen mit phpstan Stufe 1 und 5)
- `php -l`: alle 357 Scripts fehlerfrei.
- Funktionsaufrufe (Tokenizer, gegen PHP, Kernel-Stubs, Modul-Präfixe, Script-Definitionen; Rest per `function_exists` auf ips-test 10.0) – nur 2 unbekannt:
  - **31726** (INVENTORY_HELPER): `Inventory_rssi_color()` ruft `rssi_one_color()` statt `Inventory_rssi_one_color()` auf; beide ungenutzt → **entfernt 10.12.2026**.
  - **45566** „Alarm setzen“ (Alarmierung 18621): unfertig, endet mit `GetValueFormated()` (gibt es nicht), letzter Lauf 28.09.2022, nicht referenziert → **vom Benutzer gelöscht** (samt Variablen), 10.12.2026.
- Einbindungen: alle Aufrufe von Helferfunktionen sind durch `require_once` gedeckt; alle `GetLocalConfig()`-Schlüssel existieren in 36325.
- `getChilds()` vierfach definiert (31726, 42815, 57316, 58970), kein Konflikt, da nie gemeinsam eingebunden → Kandidat für b).
- Logs 07.–10.12.: nur Laufzeitwarnungen von Geräten (45748 HmIP UNREACH, 12419 DNS des Wechselrichters), keine Codefehler.
- Werkzeuge (Scratchpad, nicht gesichert): fncheck.php, inccheck.php.

## a) Vertiefung mit phpstan – 10.12.2026
- phpstan 2.4.0, Stufe 1, 325 produktive Scripts (ohne Test-Kategorie), Kernel-Signaturen aus SymconStubs (GlobalStubs/ConstantStubs).
  Ausgeblendet: `$_IPS` (670×), `function.notFound` (Modul-Funktionen; Existenz in a) geprüft), jpgraph in 46763.
- Echte Fehler (**alle behoben 10.12.2026**, Spiegel-Commit 3e0a108):
  - 16437 (Shelly-Typ): `Shelly_Power2` hat `customPresentation` doppelt, der zweite Eintrag (Energie kWh) gewinnt → Phase C Leistung bekommt die falsche Darstellung.
  - 26218 `Event_CreateTrigger4Script()`: findet es das Ereignis schon, ist `$evnID` undefiniert (Rückgabe null + Warning); richtig `$evnID = $id`.
  - 45320 (Sicherheit): Zweig „Raum ohne Visu-Eintrag“ nutzt undefiniertes `$room`, doppelter Schlüssel `roomPos` statt `roomId`, schreibt nach `$visu[$roomID]` statt `$visu`.
  - 31726 `Inventory_UpdateDatapoint()`: undefiniertes `$dp`, `IPS_LogMessage` mit 3 Argumenten (→ ArgumentCountError); Funktion ungenutzt → entfernen.
- Kleinigkeiten (**behoben 10.12.2026**, Spiegel-Commit a979493; 46763 `$val1` ist ein Fehlalarm, gleiche Bedingung beim Setzen und Lesen):
  - 22 Scripts mit gleichem Muster (z. B. 13016): `$idV` nicht mit `[]` vorbelegt – nur ohne Links ein Problem.
  - 45320/59776: `$state_str`/`$state_col` ohne `default` im `switch`.
  - 59730:389: Meldung „nicht gefunden“ gibt `$instID`/`$addr` der letzten Schleifenrunde aus statt `$address`.
  - 46763: Variablen nur in `switch`-Zweigen gesetzt (unbekannte Option → undefiniert).
  - 24822/35884/57072: `$pair` nicht vorbelegt; 46020: `isHidden` doppelt (harmlos).
  - Zu 16437: Auf ips-prod gibt es derzeit keine Variable `Shelly_Power2`, die falsche Darstellung war also nirgends angewendet.

## a) phpstan Stufe 5 – 10.12.2026
- 83 Meldungen (ohne `$_IPS`/Modul-Funktionen), davon 2 echte Fehler, **behoben** (Spiegel-Commit 6f42f09):
  - 44369: `SetValueInteger($varID, true)` → TypeError unter strict_types; jetzt `1`.
  - 46763: Sonderfall 0/1 Datenpunkte in falscher Reihenfolge (Zugriff auf `$xdata[0]` bei leeren Daten); jetzt erst 0, dann 1, `$ydata1[0] ?? 0`.
- Rest ohne Handlungsbedarf: jpgraph-Klassen (bewusst ignoriert, s. u.), Konfigurationsschalter im Script (19453, 31726, 20796, 55553, 59523, 15814), toter Debug-Code nach `return` (12419, 13808 – ggf. b), redundante Prüfungen (30200, 50102, 11445, 45389, 52451, 59730, 19297), 36325 leere `$other_map`, 34845 usort-Fehlalarm.
- jpgraph (46763 u. a.): nur für wenige feste, lange unveränderte Grafiken, keine neuen absehbar → Meldungen dazu ignorieren (Benutzer).
