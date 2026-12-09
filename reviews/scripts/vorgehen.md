# Symcon-Scripts (ips-prod): Vorgehen

Festgelegt mit dem Benutzer am 09.12.2026. Die Scripts werden nicht der Reihe nach einzeln durchgearbeitet; das wäre im Gesamtzusammenhang nicht zu überblicken und nicht zu testen. Stattdessen:

- **a) Prüfung aller Scripts auf syntaktische und programmatische Fehler**, einschließlich der Funktionsaufrufe (Parameter, Rückgabewerte). Danach Stück für Stück bereinigen.
- **b) Ungenutzte Funktionen und Funktionsteile finden** und mit dem Benutzer über das Entfernen entscheiden, um den Code zu vereinfachen. Begonnen am 08.12. mit HM-CC-RT-DN.
- **c) Gruppenschaltung ablösen** (`DeviceRequest()`, `ExecuteDeviceRequest()`, `RunDeviceGroup()`) – **zuerst**, weil andere Punkte davon abhängen.

## Rahmen
- **Aktualität**: lebendes System – vor jeder Analyse oder Änderung spiegeln (`symcon-scripts-sync.sh`) und fremde Änderungen nennen.
- **Kategorie „Test“ (24369)**: Die Scripts darunter sind nicht produktiv und werden nicht geprüft. Welche das sind, ergibt sich erst aus dem Objektbaum (MCP ab 9.1 oder Export).
- **Homematic-Bestand**: Außer je einem **HM-LC-Dim1TPBU-FM** und **HM-LC-Sw4-Ba-PCB** gibt es nur HmIP. Jede andere Sonderbehandlung von HM-Geräten (alte Bauweise, altes Protokoll) kann entfallen.

## c) Gruppenschaltung – Stand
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
