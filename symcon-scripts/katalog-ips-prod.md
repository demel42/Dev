# Katalog Symcon-Scripts (statisch)

Erzeugt am 09.12.2026 09:52 aus `symcon-scripts/ips-prod` mit `bin/symcon-scripts-catalog.php` – nur aus den Dateien; Namen, Baum-Pfad, Ereignisse und Ausführungszeiten fehlen noch (erst mit MCP-Zugang auf ips-prod).

- Scripts: 359, Zeilen gesamt: 22083
- Einstieg: `__autoload.php` → Basisfunktionen 36325 (`GetLocalConfig()`)
- Scripts mit eigenen Funktionen: 31
- Unter Kategorie „Test“ (nicht produktiv, nicht prüfen): 33 (Spalte „Test“ = T; Liste: `test-ips-prod.txt`)
- Per Inhalt ScriptDeployment-Paketen zugeordnet: 204 (basics 187, inventory 10, security 4); übrige = lokale Scripts (Ereignis-/Aktions-, Probier-Scripts …) oder vom Paket abweichend

## Helfer (aus `GetLocalConfig`)

| Ident | ID | existiert | Zeilen | Funktionen | eingebunden von |
|---|---|---|---|---|---|
| GLOBAL_HELPER | 15814 | ja | 1054 | 44 | 142 |
| INSTANCE_REVISE_HELPER | 34845 | ja | 238 | 4 | 1 |
| HM_INSTANCE_REVISE_HELPER | 59730 | ja | 392 | 6 | 2 |
| VARIABLE_HELPER | 51711 | ja | 30 | 1 | 3 |
| VARIABLEPROFILE_HELPER | 19170 | ja | 136 | 3 | 5 |
| EVENT_HELPER | 26218 | ja | 112 | 2 | 0 |
| INVENTORY_HELPER | 31726 | ja | 908 | 13 | 8 |
| SECURITY_HELPER | 45320 | ja | 441 | 9 | 9 |
| IMAP_HELPER | 35032 | ja | 45 | 2 | 1 |
| JPGRAPH_HELPER | 46763 | ja | 217 | 1 | 2 |

## Funktionen der Bibliotheks-Scripts

Verwendung = Anzahl anderer Scripts, die die Funktion aufrufen (ohne das definierende Script). „0“ heißt nur: statisch nicht gefunden (z. B. Aufruf per String).

### 12498

`execute` (0)

### 14662

`cmp` (0)

### 15772

`getAveragePingMs` (0)

### 15814 – GLOBAL_HELPER

`bool2str` (17), `seconds2duration` (3), `Util_IpInNet` (0), `Util_Gerate2Typ` (4), `HM_GetInstanceForChannel` (1), `HM_PrintTarget` (0), `HM_PauseWrites` (0), `HM_SwitchPowerOn` (6), `HM_SwitchPowerOff` (6), `HM_SwitchPowerToggle` (0), `HM_SwitchPowerStatus` (0), `HM_SwitchPowerPulse` (4), `HM_Dimmer_InstID4Level` (0), `HM_DimmerOn` (1), `HM_DimmerOff` (1), `HM_DimmerBrighter` (0), `HM_DimmerDarker` (0), `HM_DimmerSetLevel` (0), `HM_ThermoMode2Str` (0), `HM_ThermoSetMode` (0), `HM_ThermoGetMode` (0), `HM_ThermoSetTemperature` (0), `HM_ThermoAdjustMode` (1), `HM_ThermoToggleBoost` (0), `HM_ThermoSetControlMode` (1), `HM_ThermoSetWindowState` (1), `HM_ShutterMoveUp` (1), `HM_ShutterMoveDown` (1), `HM_ShutterStop` (1), `HM_ShutterMove` (0), `HM_ShutterStepUp` (0), `HM_ShutterStepDown` (0), `HM_ShutterSyncLevel` (1), `HM_ShutterCreateExtraVariables` (0), `HM_ShutterGetMinimumLevel` (1), `HM_DecodeQr` (1), `DeviceRequest` (1), `GetScheduledActionName` (0), `GetNoticeBase` (14), `ExecuteDeviceRequest` (0), `ExecuteScheduledAction` (0), `CreateVariable` (2), `IsGUID` (0), `SearchPresentationTemplate` (1)

### 18175 – Anlegen von: Heizplan (basics)

`Make_Heizplan` (0)

### 19170 – VARIABLEPROFILE_HELPER – Hilfsfunktionen für Variablenprofile (basics)

`VariableProfile_Extract` (0), `VariableProfile_Create` (0), `VariableProfile_Extend` (0)

### 26109 – Anlegen von: Shelly PowerCycle (basics)

`Make_ShellyPowerCycle` (0)

### 26218 – EVENT_HELPER – Hilfsfunktionen für Ereignisse (basics)

`Event_CreateTrigger4Script` (0), `Event_CreateCyclic4Script` (0)

### 27055 – HomeMatic - fehlende Einträge in Geräte-Typen (basics)

`HM_Check4TypeLinks` (0)

### 27207 – Anlegen von: Schaltplan (basics)

`Make_Schaltplan` (0)

### 30749 – Anlegen von: Bewegungsplan (basics)

`Make_Bewegungsplan` (0)

### 31726 – INVENTORY_HELPER – Hilfsfunktionen für Inventory (inventory)

`Inventory_Cmp` (0), `getChilds` (3), `Inventory_Check` (3), `Inventory_AdjustEvents4SmokeDetector` (1), `Inventory_Print` (0), `Inventory_AdjustEvents` (1), `Inventory_AdjustArchive` (0), `Inventory_Calculate` (1), `Inventory_rssi_one_color` (0), `Inventory_rssi_color` (0), `Inventory_BuildHtmlBox` (0), `Inventory_UpdateRSSI` (1), `Inventory_UpdateDatapoint` (0)

Mehrfach definiert: `getChilds` auch in 42815, 57316, 58970

### 34845 – INSTANCE_REVISE_HELPER – Hilfsfunktionen zur Überarbeitung von Instanzen (basics)

`Instance_cmp` (0), `Instance_ExtractNormalize` (0), `Instance_Normalize` (0), `Instance_NormalizeByModuleID` (0)

### 35032 – IMAP_HELPER – Hilfsfunktionen für IMAP (basics)

`Imap_Request` (0), `Imap_DeleteMessage` (1)

### 35722

`GenerateGUID` (0)

### 35884 – Liste der Children eines Parent (basics)

`GetChildren4Instance` (0)

### 36325 – Basisfunktionen

`GetLocalConfig` (166)

### 36566

`generateTOTP` (0)

### 40470 – Anlegen von: Rolladenhöhe begrenzen (basics)

`Make_ShutterMinimumLevel` (0)

### 42815 – Check Link-Defects (basics)

`getChilds` (3), `check4LinkDefects` (0)

Mehrfach definiert: `getChilds` auch in 31726, 57316, 58970

### 45320 – SECURITY_HELPER – Hilfsfunktionen für Security (security)

`Security_Cmp` (0), `Security_CmpWithGrp` (0), `Security_CheckObject` (1), `Security_CheckGroup` (2), `Security_Print` (0), `Security_AdjustEvents` (0), `Security_AdjustEvents4AllGroups` (1), `Security_Calculate4Script` (4), `Security_BuildHtmlBox` (0)

### 46344

`MakeStep` (0), `BuildStep` (0)

### 46763 – JPGRAPH_HELPER

`GraphBuild` (2)

### 47701

`RunDeviceGroup` (0)

### 49521 – Installierte Modul-Libraries (basics)

`buildInstanceIdsByLibraryReport` (0), `formatInstanceSummary` (0), `getStoreLibraryGuidSet` (0), `printTable` (0)

### 51711 – VARIABLE_HELPER – Hilfsfunktionen für Variablen (basics)

`Variable_Create` (4)

### 54902

`DecodeDuration` (0), `DecodeDurationt` (0), `FormatDuration` (0)

### 55553 – Instanz-Details anzeigen (basics)

`InstanceInfo` (0)

### 57316 – Check Link-References (basics)

`getChilds` (3), `check4LinkReferences` (0)

Mehrfach definiert: `getChilds` auch in 31726, 42815, 58970

### 58970 – Check Link-Duplicates (basics)

`getChilds` (3), `check4LinkDuplicates` (0)

Mehrfach definiert: `getChilds` auch in 31726, 42815, 57316

### 59730 – HM_INSTANCE_REVISE_HELPER – Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen (basics)

`HM_cmp` (0), `HM_ExtractNormalize` (0), `HM_Normalize` (0), `HM_Normalize4Type` (0), `HM_Show4Type` (0), `HM_SetPresentation` (0)

## Script-Aufrufe (`IPS_RunScript*`)

- 20860 ← 21568
- 59964 (**keine Datei**) ← 41273
- 27959 ← 41487
- 53218 (**keine Datei**) ← 46313

## Alle Scripts

Spalten: Helfer = eingebundene `*_HELPER`; Konfig = weitere `GetLocalConfig`-Idents; `$_IPS` = verwendete Schlüssel (Hinweis auf Auslöser); IDs = Zahlen 10000–59999 im Code (vermutlich Objekt-IDs); Sem = `IPS_SemaphoreEnter`; Ausg = `echo`/`print_r`/`var_dump`.

| ID | Test | Paket | Name / Ort | Zeilen | Hinweis | Helfer | Konfig | `$_IPS` | Fkt | IDs | Sem | Ausg |
|---|---|---|---|---|---|---|---|---|---|---|---|---|
| 10143 |  | basics | HmIP-STHO · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 64 | HmIP-STHO |  |  |  | 0 | – |  | x |
| 10208 |  | basics | Local.JaNein · System-Hilfsfunktionen für Variablenprofile | 33 |  |  |  |  | 0 | – |  | x |
| 10264 |  | basics | Local.Valve · System-Hilfsfunktionen für Variablenprofile | 33 |  |  |  |  | 0 | – |  | x |
| 10477 |  |  |  | 118 | allgemeine Angaben zur Karte | GLOBAL | Archive Control |  | 0 | 16892, 36266, 42971, 48799, 49175 |  | x |
| 10943 |  | basics | HM-WDS40-TH-1-2 · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 36 | HM-WDS40-TH-1-2 |  |  |  | 0 | – |  | x |
| 11062 |  | basics | Local.VentilationReason · System-Hilfsfunktionen für Variablenprofile | 45 |  |  |  |  | 0 | – |  | x |
| 11238 |  |  |  | 7 |  | SECURITY |  |  | 0 | – |  | x |
| 11249 |  | basics | Local.GaragentorStatus · System-Hilfsfunktionen für Variablenprofile | 45 |  |  |  |  | 0 | – |  | x |
| 11313 |  | basics | Local.Rauchmelder-Kontakt · System-Hilfsfunktionen für Variablenprofile | 33 |  |  |  |  | 0 | – |  | x |
| 11375 |  |  |  | 13 |  | GLOBAL |  | VALUE | 0 | 31359 |  |  |
| 11405 |  | basics | HmIP-SWD · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 60 | HmIP-SWD |  |  |  | 0 | – |  | x |
| 11445 |  |  |  | 48 |  | GLOBAL |  | SENDER | 0 | 23149, 38065 |  |  |
| 11808 |  | basics | Shelly PM Mini Gen3 · System-Hilfsfunktionen zur Überarbeitung von Instanzen | 47 | Shelly PM Mini Gen3 |  |  |  | 0 | – |  | x |
| 11958 |  | basics | HM.SetSaturation · Aktions-Scripte | 24 |  | GLOBAL |  | SENDER, VARIABLE, VALUE | 0 | – |  |  |
| 12125 |  |  |  | 26 |  | GLOBAL |  |  | 0 | 33973 |  | x |
| 12171 |  | basics | HmIP-BRC2 · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 68 | HmIP-BRC2 |  |  |  | 0 | – |  | x |
| 12419 |  |  |  | 66 | Host ist erreichbar aber Socket ist nicht aktiv | GLOBAL, VARIABLEPROFILE |  | SENDER | 0 | 10432 |  | x |
| 12498 | T |  |  | 159 | Zeile für Zeile durchgehen |  |  |  | 1 | – |  | x |
| 12673 |  |  |  | 126 | Author:    Christopher Wansing |  |  |  | 0 | – |  | x |
| 12926 |  |  |  | 8 |  | GLOBAL |  | VARIABLE | 0 | – |  |  |
| 13016 |  |  |  | 53 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | SENDER | 0 | – |  |  |
| 13630 |  | basics | HM.RGBW_HUE · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 13808 |  |  |  | 129 | $endpoint = '/certwarden/api/v1/download/certifica… |  |  |  | 0 | 29668, 33169 |  | x |
| 13844 |  | basics | Local.Temperatur · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 13887 |  |  |  | 64 |  | GLOBAL |  | SENDER, VARIABLE, VALUE | 0 | 14042, 16960, 34271, 43771, 44626 |  |  |
| 14060 |  | basics | Local.AnAus · System-Hilfsfunktionen für Variablenprofile | 33 |  |  |  |  | 0 | – |  | x |
| 14169 |  | basics | HmIP-STHD · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 103 | HmIP-STHD |  |  |  | 0 | – |  | x |
| 14248 |  |  |  | 6 |  |  |  |  | 0 | 19041, 46241 |  |  |
| 14493 |  | basics | HmIP-ESI · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 111 | HmIP-ESI |  |  |  | 0 | – |  | x |
| 14610 |  | basics | HmIP-FSM · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 106 | HmIP-FSM |  |  |  | 0 | – |  | x |
| 14662 | T |  |  | 71 |  | GLOBAL |  |  | 1 | – |  | x |
| 14774 | T |  |  | 3 | Start writing your code here |  |  |  | 0 | – |  |  |
| 15174 |  | basics | HmIP-eTRV-E · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 122 | HmIP-eTRV-E |  |  |  | 0 | – |  | x |
| 15698 |  | basics | Local.ppm · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 15772 | T |  |  | 44 | Hostnamen oder IP-Adresse sicher validieren |  |  |  | 1 | – |  | x |
| 15814 |  |  |  | 1054 | ********* allgemeine Hilfsfunktionen ********* |  | Geräte-Typen, Aktions-Scripte, NoticeBase |  | 44 | – |  |  |
| 15961 |  | basics | HmIP-DBB · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 47 | HmIP-DSBB |  |  |  | 0 | – |  | x |
| 16078 |  |  |  | 114 | allgemeine Angaben zur Karte | GLOBAL | Archive Control |  | 0 | 16892, 21048, 47090, 48799, 51449, 53620 |  | x |
| 16331 |  | security | Status ermitteln · Sicherheit\Gruppen\kritische (mehrdeutig) | 7 |  | SECURITY |  |  | 0 | – |  |  |
| 16424 | T |  |  | 21 |  | GLOBAL |  |  | 0 | 29462, 38247, 54451 |  |  |
| 16437 |  | basics | Shelly 3EM · System-Hilfsfunktionen zur Überarbeitung von Instanzen | 150 |  |  |  |  | 0 | – |  | x |
| 16675 |  |  |  | 28 | IPS_LogMessage($scriptName, $scriptInfo . ': _IPS=… | GLOBAL |  | VALUE | 0 | 32776, 47854 |  |  |
| 17072 |  | basics | Liste der Funktionen · System-Scripte | 27 | Exportiert alle IP-Symcon Funktionen mit einer Par… |  |  |  | 0 | – |  | x |
| 17091 |  | basics | Local.WindDirection · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 17185 |  |  |  | 6 |  |  |  |  | 0 | 32267, 39514 |  |  |
| 17273 |  | basics | HM.ShutterControl · System-Hilfsfunktionen für Variablenprofile | 39 |  |  |  |  | 0 | – |  | x |
| 17412 |  |  |  | 30 |  | GLOBAL |  |  | 0 | 21942, 32370, 43172, 43721 |  |  |
| 17569 |  | basics | HM.Door · System-Hilfsfunktionen für Variablenprofile | 33 |  |  |  |  | 0 | – |  | x |
| 17790 |  | basics | HM-LC-Sw1-FM · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 42 | HM-LC-Sw1-FM |  |  |  | 0 | – |  | x |
| 18175 |  | basics | Anlegen von: Heizplan · System-Scripte | 44 | Make_Heizplan(<varID von "Soll-Temperatur">); | GLOBAL | Aktions-Scripte |  | 1 | – |  |  |
| 18193 |  | basics | HmIP-SCI · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 59 | HmIP-SCI |  |  |  | 0 | – |  | x |
| 18204 |  | basics | Aeotec Water Sensor 7 Pro · System-Hilfsfunktionen zur Überarbeitung von Instanzen | 61 | Aeotec Leckage-Melder (Water Sensor 7 Pro) |  |  |  | 0 | – |  | x |
| 18249 |  | basics | HM.Window · System-Hilfsfunktionen für Variablenprofile | 39 |  |  |  |  | 0 | – |  | x |
| 18576 |  | basics | HM.RGBW_Saturation · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 18878 |  | basics | HM-CC-RT-DN · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 95 | HM-CC-RT-DN |  |  |  | 0 | – |  | x |
| 18894 |  | basics | Local.Percent · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 19170 |  | basics | Hilfsfunktionen für Variablenprofile · System-Scripte | 136 | Ersetzt "array (" durch "[" und ")" durch "]" | GLOBAL | VARIABLEPROFILE_HELPER |  | 3 | – |  | x |
| 19297 |  |  |  | 239 |  | GLOBAL | Archive Control |  | 0 | 15576, 17961, 20759, 22373, 24428, 28352 … (12) |  | x |
| 19313 |  | basics | HmIP-PCBS-BAT · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 66 | HmIP-PCBS-BAT |  |  |  | 0 | – |  | x |
| 19453 |  |  |  | 368 | Einrichtung: |  |  |  | 0 | 52073 |  |  |
| 19501 |  | basics | HmIP-eTRV-2 · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 122 | HmIP-eTRV-2 |  |  |  | 0 | – |  | x |
| 19782 |  | basics | HmIP-SMO · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 65 | HmIP-SMO |  |  |  | 0 | – |  | x |
| 19897 |  |  |  | 44 | Instance_ExtractNormalize('Shelly Pro3EM', 31949, … | INSTANCE_REVISE |  |  | 0 | – |  |  |
| 20137 |  | basics | HM.SetRadiatorControlMode · Aktions-Scripte | 30 | 'PARTY_MODE_SUBMIT' fehlt noch |  |  | VARIABLE, VALUE | 0 | – |  | x |
| 20350 |  | basics | HmIP-DSD-PCB · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 52 | HmIP-DSD-PCB |  |  |  | 0 | – |  | x |
| 20602 |  | basics | HM.EnergyMeterCounterStatus · System-Hilfsfunktionen für Variablenprofile | 45 |  |  |  |  | 0 | – |  | x |
| 20796 |  |  |  | 30 |  |  |  |  | 0 | 36325, 47095 |  | x |
| 20803 |  |  |  | 53 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | SENDER | 0 | – |  |  |
| 20860 |  |  |  | 36 | Konfiguration | GLOBAL |  |  | 0 | – |  | x |
| 20929 |  | basics | Tasmota Shelly 2.5 · System-Hilfsfunktionen zur Überarbeitung von Instanzen | 197 | Tasmota Shelly 2.5 |  |  |  | 0 | – |  | x |
| 21071 | T |  |  | 10 |  |  |  | VARIABLE, VALUE | 0 | – |  | x |
| 21122 |  | basics | HmIP-WTH-2 · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 118 | HmIP-WTH-2 |  |  |  | 0 | – |  | x |
| 21168 |  | basics | Local.Percent_F · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 21490 |  |  |  | 22 |  | GLOBAL |  | SENDER, VARIABLE | 0 | 17108, 28555, 31810 |  |  |
| 21568 |  |  |  | 14 |  | GLOBAL |  |  | 0 | 20860, 39328 |  |  |
| 22255 |  |  |  | 27 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  |  | 0 | 37401, 46157, 49253 |  |  |
| 22396 |  |  |  | 8 |  |  |  |  | 0 | 12609 |  |  |
| 22402 |  | basics | Local.Power_Consumption · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 22449 |  |  |  | 53 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | SENDER | 0 | – |  |  |
| 22672 |  | basics | HmIP-MOD-RC8 · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 160 | HmIP-MOD-RC8 |  |  |  | 0 | – |  | x |
| 22999 |  | basics | HM.SmokeDetectorChamberStatus · System-Hilfsfunktionen für Variablenprofile | 33 |  |  |  |  | 0 | – |  | x |
| 23232 |  | basics | HM.SmokeDetectorAlarmStatus · System-Hilfsfunktionen für Variablenprofile | 45 |  |  |  |  | 0 | – |  | x |
| 23371 |  | security | Status ermitteln · Sicherheit\Gruppen\kritische (mehrdeutig) | 7 |  | SECURITY |  |  | 0 | – |  |  |
| 23475 |  |  |  | 41 |  | GLOBAL |  |  | 0 | 15934, 28803, 35756, 38416, 49850 |  |  |
| 23651 |  | basics | HM-WDS10-TH-O · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 37 | HM-WDS10-TH-O |  |  |  | 0 | – |  | x |
| 23749 |  | basics | HM.SetValueBoolean · Aktions-Scripte | 13 |  |  |  | VARIABLE, VALUE | 0 | – |  | x |
| 23775 | T |  |  | 10 |  | GLOBAL |  |  | 0 | 47095 |  |  |
| 23838 |  |  |  | 27 |  | GLOBAL |  |  | 0 | 30520, 37574, 40210 |  |  |
| 23893 |  | basics | HM-SEC-RHS · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 41 | HM-SEC-RHS |  |  |  | 0 | – |  | x |
| 24294 |  | basics | Shelly Plus2PM · System-Hilfsfunktionen zur Überarbeitung von Instanzen | 80 | Shelly Plus2PM |  |  |  | 0 | – |  | x |
| 24447 | T |  |  | 39 |  | GLOBAL | Archive Control |  | 0 | 26528, 32237 |  | x |
| 24822 |  | basics | Liste der Bibliotheken · System-Scripte | 12 |  |  |  |  | 0 | – |  | x |
| 24961 |  | basics | Local.SwitchPowerCycle · System-Hilfsfunktionen für Variablenprofile | 32 |  |  |  |  | 0 | – |  | x |
| 25013 |  |  |  | 26 |  | GLOBAL |  | SENDER, VARIABLE | 0 | 14382, 15775, 19320, 22964, 29930, 51252 |  |  |
| 25047 |  | inventory | Rauchmelder-Status melden · Geräte-Status | 31 |  | INVENTORY | NOTICE_RULE_WARNING | VARIABLE | 0 | – |  |  |
| 25335 |  | basics | Shelly Plug S Gen3 · System-Hilfsfunktionen zur Überarbeitung von Instanzen | 79 |  |  |  |  | 0 | 27576, 33241 |  | x |
| 25377 |  | basics | HmIP-SLO · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 73 | HmIP-SLO |  |  |  | 0 | – |  | x |
| 25383 |  |  |  | 25 |  | GLOBAL |  |  | 0 | 10147, 14852, 15283, 59815 |  |  |
| 25461 |  | basics | TasmotaBT · System-Hilfsfunktionen zur Überarbeitung von Instanzen | 74 | TasmotaBT |  |  |  | 0 | – |  | x |
| 25515 |  |  |  | 53 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | SENDER | 0 | – |  |  |
| 25674 |  | inventory | Status ermitteln · Geräte-Status | 7 |  | INVENTORY |  |  | 0 | – |  |  |
| 25692 |  | inventory | Events anlegen/löschen · Geräte-Status | 9 |  | INVENTORY |  |  | 0 | – |  |  |
| 25928 |  | basics | HmIP-MOD-OC8 · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 170 | HmIP-MOD-OC8 |  |  |  | 0 | – |  | x |
| 26033 | T |  |  | 17 | MediolaServer_SetValueBoolean(21557, '0A', true); | GLOBAL, VARIABLEPROFILE, HM_INSTANCE_REVISE |  |  | 0 | 21557 |  |  |
| 26109 |  | basics | Anlegen von: Shelly PowerCycle · System-Scripte | 32 | Make_ShellyPowerCycle(<instID von "Shelly">); | GLOBAL | Aktions-Scripte |  | 1 | – |  |  |
| 26204 |  | basics | HM-SEN-MDIR-O-2 · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 45 | HM-SEN-MDIR-O-2 |  |  |  | 0 | – |  | x |
| 26218 |  | basics | Hilfsfunktionen für Ereignisse · System-Scripte | 112 |  | GLOBAL |  |  | 2 | – |  |  |
| 26234 |  | basics | HM.SmokeDetectorLevel · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 26344 |  | basics | HM-LC-Sw2-FM · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 52 | HM-LC-Sw2-FM |  |  |  | 0 | – |  | x |
| 26620 |  |  |  | 25 |  | GLOBAL |  |  | 0 | 15495, 51618, 55080 |  |  |
| 26690 | T |  |  | 27 |  | GLOBAL |  |  | 0 | 18148, 18345, 38247 |  |  |
| 27055 |  | basics | HomeMatic - fehlende Einträge in Geräte-Typen · System-Scripte | 33 |  | GLOBAL | Geräte-Typen |  | 1 | – |  | x |
| 27141 |  | basics | HmIP-SWDM · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 56 | HmIP-SWDM |  |  |  | 0 | – |  | x |
| 27207 |  | basics | Anlegen von: Schaltplan · System-Scripte | 36 | Make_Schaltplan(<varID von "Zustand">); | GLOBAL | Aktions-Scripte |  | 1 | – |  |  |
| 27208 |  | basics | RPI-RF-MOD · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 25 | RPI-RF-MOD |  |  |  | 0 | – |  | x |
| 27405 |  | basics | Local.RaumTemperatur · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 27569 | T |  |  | 15 |  | GLOBAL, VARIABLEPROFILE |  |  | 0 | – |  | x |
| 27576 |  | basics | IPS.SetValue · Aktions-Scripte | 6 | Documentation: https://www.symcon.de/en/service/do… |  |  | VARIABLE, VALUE | 0 | – |  |  |
| 27885 |  |  |  | 13 |  | GLOBAL |  | VALUE | 0 | 20949 |  |  |
| 27949 | T |  |  | 23 | IPS_LogMessage($scriptName, $scriptInfo . ': _IPS=… |  |  |  | 0 | – |  |  |
| 27959 |  |  |  | 113 |  | GLOBAL |  | SENDER | 0 | 12192, 15283, 17985, 23096, 27550, 33388 … (8) |  |  |
| 28010 |  | basics | HmIP-FROLL · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 99 | HmIP-FROLL |  |  |  | 0 | – |  | x |
| 28136 |  |  |  | 375 | HM_ExtractNormalize('HmIP-XXXX', 'xxxxxxxxxxxxxx',… | HM_INSTANCE_REVISE |  |  | 0 | – |  |  |
| 28472 |  |  |  | 27 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  |  | 0 | 43019, 46838, 51394 |  |  |
| 28751 |  | basics | HmIP-BROLL · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 101 | HmIP-BROLL |  |  |  | 0 | – |  | x |
| 28885 |  | basics | MiFlora · System-Hilfsfunktionen zur Überarbeitung von Instanzen | 112 | MiFlora |  |  |  | 0 | – |  | x |
| 28899 |  |  |  | 8 |  | GLOBAL |  | VARIABLE | 0 | – |  |  |
| 29040 |  |  |  | 40 |  | GLOBAL |  | SENDER | 0 | 15495, 40543, 51618, 53918 |  |  |
| 29058 |  |  |  | 53 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | SENDER | 0 | – |  |  |
| 29203 |  | basics | HM.SetShutterControl · Aktions-Scripte | 21 |  | GLOBAL |  | VARIABLE, VALUE | 0 | – |  |  |
| 29401 |  | basics | HmIP-SWDO · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 56 | HmIP-SWDO |  |  |  | 0 | – |  | x |
| 29650 |  |  |  | 71 | $modules[] = 'IPSymconAdGuardHome'; | GLOBAL | Module Control |  | 0 | – |  | x |
| 29732 |  | basics | Local.Brightness · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 29901 |  | inventory | Rauchmelder-Auslösung melden · Geräte-Status | 34 |  | INVENTORY | Geräte-Status, NOTICE_RULE_ALERT | VARIABLE | 0 | – |  |  |
| 30024 |  |  |  | 53 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | SENDER | 0 | – |  |  |
| 30167 |  | basics | Local.Wifi_F · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 30181 | T |  |  | 28 | SetValueInteger(18345, 0); | GLOBAL |  |  | 0 | 18148, 20783, 43798 |  |  |
| 30200 |  |  |  | 226 | Geschirrspüler - G 7373 SCVi AutoDos E => 0.9 | GLOBAL | Geräte-Typen |  | 0 | – |  | x |
| 30489 |  |  |  | 8 |  |  |  |  | 0 | 18165 |  |  |
| 30559 |  | basics | Local.NiederschlagText · System-Hilfsfunktionen für Variablenprofile | 75 |  |  |  |  | 0 | – |  | x |
| 30655 |  |  |  | 53 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | SENDER | 0 | – |  |  |
| 30749 |  | basics | Anlegen von: Bewegungsplan · System-Scripte | 45 | Make_Bewegungsplan(<varID von "Soll-Rolladenhöhe")… | GLOBAL | Aktions-Scripte |  | 1 | – |  |  |
| 30815 |  |  |  | 19 |  | GLOBAL |  |  | 0 | 44125, 44626 |  |  |
| 30829 |  | basics | Local.Kontakt · System-Hilfsfunktionen für Variablenprofile | 33 |  |  |  |  | 0 | – |  | x |
| 30957 | T |  |  | 5 |  |  |  |  | 0 | – |  |  |
| 30977 |  |  |  | 33 | Astro-Daten aktualisieren |  |  |  | 0 | 10161, 17104, 20996, 25314, 30335, 34777 … (14) |  |  |
| 31412 |  | basics | Tasmota Gosund EP2 · System-Hilfsfunktionen zur Überarbeitung von Instanzen | 145 | Tasmota Gosund EP2 |  |  |  | 0 | – |  | x |
| 31631 | T |  |  | 13 |  |  |  |  | 0 | – |  | x |
| 31726 |  | inventory | Hilfsfunktionen für Inventory · Geräte-Status | 908 | continue; | GLOBAL, VARIABLE | Räume, Drinnen, Draussen, Geräte-Status, Geräte-Typen, Archive Control |  | 13 | – |  | x |
| 31977 |  | basics | HmIP-WRCD · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 79 | HmIP-WRCD |  |  |  | 0 | – |  | x |
| 32013 |  | basics | HM.SetSmokeDetectorCommand · Aktions-Scripte | 6 |  |  |  | VARIABLE, VALUE | 0 | – |  |  |
| 32115 |  |  |  | 32 |  | GLOBAL | Archive Control |  | 0 | 21506, 46063, 58466 |  |  |
| 32230 |  | inventory | Ventilstatus melden · Geräte-Status | 38 |  | INVENTORY | NOTICE_RULE_SYSADM | VARIABLE, OLDVALUE | 0 | – |  |  |
| 32335 |  | basics | HM.ShutterStatus.Reversed · System-Hilfsfunktionen für Variablenprofile | 57 |  |  |  |  | 0 | – |  | x |
| 32337 |  | basics | Liste der Darstellungen und Templates · System-Scripte | 30 |  |  |  |  | 0 | – |  | x |
| 32784 |  |  |  | 53 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | SENDER | 0 | – |  |  |
| 32788 |  |  |  | 13 |  | GLOBAL |  | VALUE | 0 | 27622 |  |  |
| 32978 |  |  |  | 44 |  | GLOBAL |  |  | 0 | 15931, 21835, 33973, 38030, 39983, 41285 … (11) |  |  |
| 33097 |  | basics | HmIP-SWSD-2 · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 73 | HmIP-SWSD-2 |  |  |  | 0 | – |  | x |
| 33204 |  |  |  | 44 |  | GLOBAL |  |  | 0 | 26083, 29360, 30139, 33973, 36075, 39908 … (11) |  |  |
| 33241 |  | basics | Shelly.PowerCycle · Aktions-Scripte | 24 | IPS_LogMessage($scriptName, $scriptInfo . ': _IPS=… | GLOBAL |  | VARIABLE, VALUE | 0 | – |  |  |
| 33471 |  | basics | HM.ShutterPosition.Reversed · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 33584 |  | basics | HM.RadiatorValveState · System-Hilfsfunktionen für Variablenprofile | 75 |  |  |  |  | 0 | – |  | x |
| 33644 |  | basics | HmIP-PCBS · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 72 | HmIP-PCBS |  |  |  | 0 | – |  | x |
| 33852 |  | basics | Local.Counter · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 33925 |  | inventory | Batteriestatus melden · Geräte-Status | 32 |  | INVENTORY | NOTICE_RULE_SYSADM | VARIABLE, OLDVALUE | 0 | – |  |  |
| 34652 |  | basics | Local.RaumFeuchte · System-Hilfsfunktionen für Variablenprofile | 81 |  |  |  |  | 0 | – |  | x |
| 34694 |  |  |  | 91 |  | JPGRAPH |  |  | 0 | 46063, 49817 |  | x |
| 34845 |  | basics | Hilfsfunktionen zur Überarbeitung von Instanzen · System-Scripte | 238 | Ersetzt "array (" durch "[" und ")" durch "]" | GLOBAL | Archive Control, INSTANCE_REVISE_HELPER, Aktions-Scripte |  | 4 | – |  | x |
| 34875 |  |  |  | 19 |  |  |  |  | 0 | 19951 |  |  |
| 35032 |  | basics | Hilfsfunktionen für IMAP · System-Scripte | 45 |  |  |  |  | 2 | – |  | x |
| 35329 |  | basics | Local.SecurityState · System-Hilfsfunktionen für Variablenprofile | 39 |  |  |  |  | 0 | – |  | x |
| 35401 |  |  |  | 32 |  | GLOBAL | Archive Control |  | 0 | 17102, 35835, 49817 |  |  |
| 35722 | T |  |  | 24 |  | GLOBAL, VARIABLEPROFILE |  |  | 1 | – |  | x |
| 35728 |  | basics | HM.EnergyMeterOperationMode · System-Hilfsfunktionen für Variablenprofile | 81 |  |  |  |  | 0 | – |  | x |
| 35884 |  | basics | Liste der Children eines Parent · System-Scripte | 20 |  |  |  |  | 1 | 52555 |  | x |
| 36142 | T |  |  | 25 | RunDeviceGroup(28927, 'moveup'); | GLOBAL | DEVICEGROUP_HELPER | SENDER, VARIABLE, VALUE | 0 | 24332, 54532 |  |  |
| 36241 |  |  |  | 29 | 19.01.2022, 17:02:40 \| Status ermitteln(36241) \| S… | GLOBAL |  |  | 0 | 13713, 57255, 59895 |  |  |
| 36325 |  |  |  | 90 |  |  | Visualisierungen, Sicherheit |  | 1 | 15814, 15934, 19170, 26218, 31726, 33748 … (13) |  |  |
| 36566 | T |  |  | 50 | RFC4648 Base32 alphabet |  |  |  | 1 | – |  | x |
| 36582 |  | basics | HM-LC-Sw1-Ba-PCB · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 42 | HM-LC-Sw1-Ba-PCB |  |  |  | 0 | – |  | x |
| 36624 |  | inventory | Rauchmelder-Auslösung quittieren · Geräte-Status | 23 |  | GLOBAL, VARIABLE | Geräte-Status, NOTICE_RULE_ALERT |  | 0 | – |  |  |
| 36784 | T |  |  | 8 | echo print_r($r, true).PHP_EOL; |  |  |  | 0 | 36019 |  | x |
| 36833 |  | basics | HmIP-SRH · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 55 | HmIP-SRH |  |  |  | 0 | – |  | x |
| 37066 |  | basics | HM.SetShutterPosition · Aktions-Scripte | 13 |  | GLOBAL |  | VARIABLE, VALUE | 0 | – |  |  |
| 37123 |  | basics | Local.LightningSensor · System-Hilfsfunktionen für Variablenprofile | 39 |  |  |  |  | 0 | – |  | x |
| 37290 |  |  |  | 53 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | SENDER | 0 | – |  |  |
| 37595 |  |  |  | 28 | IPS_LogMessage($scriptName, $scriptInfo . ': _IPS=… | GLOBAL |  | VALUE | 0 | 27436, 41465 |  |  |
| 37623 |  |  |  | 49 | IPS_LogMessage($scriptName, $scriptInfo . ': _IPS=… | GLOBAL |  | VARIABLE, VALUE | 0 | 15775, 22964, 27436, 32776, 41465, 47854 |  |  |
| 37795 |  |  |  | 32 |  | GLOBAL | Archive Control |  | 0 | 10211, 29360, 31532 |  |  |
| 37957 |  | basics | HmIP-SPI · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 67 | HmIP-SPI |  |  |  | 0 | – |  | x |
| 38215 | T |  |  | 124 | $s = hash('sha256', $buf); |  |  |  | 0 | – |  | x |
| 38435 |  |  |  | 65 | HM-LC-Dim1TPBU-FM |  |  |  | 0 | – |  | x |
| 38713 |  | basics | HmIP-FSI16 · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 62 | HmIP-FSI16 |  |  |  | 0 | – |  | x |
| 38775 |  |  |  | 53 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | SENDER | 0 | – |  |  |
| 38891 |  | basics | Local.CameraMonitoring · System-Hilfsfunktionen für Variablenprofile | 39 |  |  |  |  | 0 | – |  | x |
| 39051 |  |  |  | 90 |  | GLOBAL | Energieverbrauch |  | 0 | – |  | x |
| 39375 |  |  |  | 53 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | SENDER | 0 | – |  |  |
| 39545 |  |  |  | 54 |  | GLOBAL |  | SENDER, VARIABLE, VALUE, OLDVALUE | 0 | 11331, 12610, 17057, 20217, 42898, 45426 … (7) |  |  |
| 39778 |  | basics | HmIP-FSI6 · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 68 | HmIP-FSI6 |  |  |  | 0 | – |  | x |
| 39901 |  |  |  | 13 |  | GLOBAL |  | VALUE | 0 | 40263 |  |  |
| 40328 |  |  |  | 180 | Einrichtung: |  |  |  | 0 | 15415, 53916 |  |  |
| 40470 |  | basics | Anlegen von: Rolladenhöhe begrenzen · System-Scripte | 27 | Make_ShutterMinimumLevel(<instID von "Rolladen">); | GLOBAL | Aktions-Scripte |  | 1 | – |  |  |
| 40484 |  | basics | Local.MarkiseAktion · System-Hilfsfunktionen für Variablenprofile | 39 |  |  |  |  | 0 | – |  | x |
| 40518 |  | basics | Local.Presence · System-Hilfsfunktionen für Variablenprofile | 39 |  |  |  |  | 0 | – |  | x |
| 40613 |  | basics | Local.GaragentorAktion · System-Hilfsfunktionen für Variablenprofile | 33 |  |  |  |  | 0 | – |  | x |
| 40778 |  |  |  | 14 |  | GLOBAL |  |  | 0 | – |  | x |
| 40936 | T |  |  | 21 | SHY_callRPCFunction(51937, 'Switch.Set, ["id" => 0… |  |  |  | 0 | 51937 |  | x |
| 41079 |  |  |  | 28 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  |  | 0 | 23327, 39888, 40231, 54369 |  |  |
| 41265 |  | basics | HM.SetValueInteger · Aktions-Scripte | 13 |  |  |  | VARIABLE, VALUE | 0 | – |  | x |
| 41273 |  |  |  | 24 |  | GLOBAL |  | SENDER, VARIABLE, VALUE | 0 | 24332, 54532, 59964 |  |  |
| 41276 |  |  |  | 53 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | SENDER | 0 | – |  |  |
| 41487 |  |  |  | 38 |  | GLOBAL |  | SENDER, VARIABLE | 0 | 23096, 25840, 27959, 44833, 46925, 49577 |  |  |
| 41752 |  |  |  | 32 |  |  |  | VARIABLE, VALUE | 0 | 54238 |  |  |
| 41834 |  |  |  | 29 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | VARIABLE, VALUE | 0 | 43019, 46838, 51394 |  |  |
| 41919 |  |  |  | 30 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | VARIABLE, VALUE | 0 | 20249, 43019, 46838, 51394 |  |  |
| 42058 |  |  |  | 60 |  | GLOBAL, IMAP |  |  | 0 | 17633, 25592, 39213, 39628 |  | x |
| 42475 |  |  |  | 53 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | SENDER | 0 | – |  |  |
| 42488 | T |  |  | 58 | SetValueInteger(18345, time()); | GLOBAL |  | SENDER | 0 | 18148, 20783, 43356, 43798, 48479 |  | x |
| 42581 |  |  |  | 33 |  | GLOBAL |  | VARIABLE, VALUE | 0 | 14467, 39514, 46241, 57040 |  |  |
| 42659 |  |  |  | 28 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  |  | 0 | 34077, 35064, 48360, 55128 |  |  |
| 42675 |  | basics | HmIP-FDT · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 80 | HmIP-FDT |  |  |  | 0 | – |  | x |
| 42732 |  |  |  | 26 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | VARIABLE, VALUE | 0 | 37401, 46157, 49253 |  |  |
| 42773 |  |  |  | 94 |  | GLOBAL, SECURITY |  |  | 0 | 16960, 43771, 47438, 50864, 54417, 56303 |  |  |
| 42815 |  | basics | Check Link-Defects · System-Scripte | 42 |  |  | Geräte-Typen |  | 2 | – |  | x |
| 42820 | T |  |  | 19 |  |  |  |  | 0 | – |  |  |
| 42896 |  | basics | HmIP-SWDO-2 · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 56 | HmIP-SWDO-2 |  |  |  | 0 | – |  | x |
| 43336 |  | basics | HM.HeatingWindowState · System-Hilfsfunktionen für Variablenprofile | 33 |  |  |  |  | 0 | – |  | x |
| 43528 |  | basics | HM.ShutterActivity · System-Hilfsfunktionen für Variablenprofile | 45 |  |  |  |  | 0 | – |  | x |
| 44273 |  |  |  | 32 |  | GLOBAL | Archive Control |  | 0 | 20307, 30139, 32307 |  |  |
| 44361 |  | basics | HM.HeatingValveLevel · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 44369 |  | basics | Shelly.PowerSwitch · Aktions-Scripte | 39 | IPS_LogMessage($scriptName, $scriptInfo . ': _IPS=… | GLOBAL |  | VARIABLE, VALUE | 0 | – |  |  |
| 44419 |  | basics | HmIP-BDT · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 83 | HmIP-BDT |  |  |  | 0 | – |  | x |
| 44755 |  | inventory | RSSSI aktualisieren · Geräte-Status | 8 |  | INVENTORY |  |  | 0 | – |  |  |
| 44766 |  |  |  | 48 | IPS_LogMessage($scriptName, $scriptInfo . ': _IPS=… |  |  |  | 0 | 21090, 46653 |  |  |
| 44781 |  | security | Status ermitteln · Sicherheit\Gruppen\kritische (mehrdeutig) | 7 |  | SECURITY |  |  | 0 | – |  |  |
| 44785 |  | basics | HmIP-PS · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 62 | HmIP-PS |  |  |  | 0 | – |  | x |
| 44981 |  | basics | HM-SEC-SC-2 · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 43 | HM-SEC-SC-2 |  |  |  | 0 | – |  | x |
| 45050 |  | basics | Local.Wifi · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 45186 |  | basics | HmIP-HAP · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 37 | HmIP-HAP |  |  |  | 0 | – |  | x |
| 45320 |  | security | Hilfsfunktionen für Security · Sicherheit | 441 |  | GLOBAL, VARIABLE | Räume, Drinnen, Draussen, Sicherheit-Gruppen |  | 9 | – |  | x |
| 45389 |  |  |  | 33 |  | GLOBAL |  |  | 0 | 14042, 15775, 18476, 42907 |  |  |
| 45395 |  | basics | Local.iPhone-Ort · System-Hilfsfunktionen für Variablenprofile | 33 |  |  |  |  | 0 | – |  | x |
| 45521 | T |  |  | 23 |  | GLOBAL |  |  | 0 | 18345, 54451 |  |  |
| 45566 |  |  |  | 49 |  |  |  |  | 0 | 20024, 20243, 34960, 42910 |  |  |
| 45748 |  | basics | HM.SetDimmerLevel · Aktions-Scripte | 19 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | VARIABLE, VALUE | 0 | – |  |  |
| 46020 |  | basics | HmIP-RGBW_RGBW · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 129 | HmIP-RGBW_RGBW (Modus, gibt noch RGB, TuneableWhit… |  |  |  | 0 | – |  | x |
| 46166 |  |  |  | 19 |  | GLOBAL |  |  | 0 | 14042, 58605 |  |  |
| 46195 |  | basics | HmIP-WRC2 · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 68 | HmIP-WRC2 |  |  |  | 0 | – |  | x |
| 46313 |  |  |  | 17 |  | GLOBAL |  |  | 0 | 20243, 24332, 53218 |  |  |
| 46344 | T |  |  | 246 | Einmaliger Generator: erzeugt aus den Gruppen der … | GLOBAL |  |  | 2 | 13501, 15677, 23621, 28927, 50641 |  | x |
| 46635 |  |  |  | 53 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | SENDER | 0 | – |  |  |
| 46716 |  | security | Events anlegen/löschen · Sicherheit | 7 |  | SECURITY |  |  | 0 | – |  |  |
| 46763 |  |  |  | 217 | X-Achse ist der Zeitstempel | GLOBAL | Archive Control |  | 1 | – |  |  |
| 46812 |  | basics | Local.AussenTemperatur · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 46820 |  | basics | HM.SmokeDetectorOperationTime · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 47029 |  | basics | Local.Lux · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 47189 |  |  |  | 27 |  | GLOBAL |  | VARIABLE, VALUE | 0 | 34077, 35064, 48360, 55128 |  | x |
| 47200 |  |  |  | 48 | Tag klassifizieren | GLOBAL |  |  | 0 | 17140, 39326, 39328 |  |  |
| 47385 |  |  |  | 91 |  | JPGRAPH |  |  | 0 | 29360, 30139 |  | x |
| 47692 | T |  |  | 11 |  | GLOBAL |  |  | 0 | 38247 |  |  |
| 47701 | T |  |  | 29 |  | GLOBAL |  |  | 1 | – |  |  |
| 47824 |  |  |  | 53 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | SENDER | 0 | – |  |  |
| 47847 |  |  |  | 31 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | VARIABLE, VALUE | 0 | 23327, 39888, 40231, 40808, 54369 |  |  |
| 47897 |  | basics | ELV-SH-CTH · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 49 | ELV-SH-CTH |  |  |  | 0 | – |  | x |
| 48030 |  | basics | HM.RGBW_ColorTemperature · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | 10200 |  | x |
| 48103 |  | basics | HM.SetDimmerOnOff · Aktions-Scripte | 16 |  | GLOBAL |  | VARIABLE, VALUE | 0 | – |  |  |
| 48302 |  | basics | HM-LC-Sw4-Ba-PCB · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 95 | HM-LC-Sw4-Ba-PCB |  |  |  | 0 | – |  | x |
| 48389 |  | basics | Local.Sekunden · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 48758 |  | basics | Local.Meldung_1 · System-Hilfsfunktionen für Variablenprofile | 57 |  |  |  |  | 0 | – |  | x |
| 48826 |  |  |  | 54 |  | GLOBAL |  |  | 0 | 12688, 46653, 47438 |  |  |
| 48917 |  |  |  | 16 |  |  |  |  | 0 | – |  |  |
| 49136 | T |  |  | 84 |  | SECURITY |  | SENDER | 0 | 24514, 24995, 25806, 25854, 34432, 34708 … (7) |  |  |
| 49169 |  | basics | Tasmota NOUS A1T · System-Hilfsfunktionen zur Überarbeitung von Instanzen | 145 | Tasmota NOUS A1T |  |  |  | 0 | – |  | x |
| 49313 |  | basics | Shelly Pro3EM · System-Hilfsfunktionen zur Überarbeitung von Instanzen | 245 |  |  |  |  | 0 | – |  | x |
| 49370 |  | basics | HM.SetDimmerState · Aktions-Scripte | 16 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | VARIABLE, VALUE | 0 | – |  |  |
| 49489 |  |  |  | 34 | https://www.dwd.de/DE/service/lexikon/begriffe/N/N… | GLOBAL |  |  | 0 | 18675, 19356, 25854 |  |  |
| 49521 |  | basics | Installierte Modul-Libraries · System-Scripte | 176 | Installierte Libraries + Quelle (Store/ModuleContr… |  |  |  | 4 | – |  | x |
| 49747 |  | basics | HmIP-STH · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 102 | HmIP-STH |  |  |  | 0 | – |  | x |
| 49770 |  | basics | HM.Contact · System-Hilfsfunktionen für Variablenprofile | 33 |  |  |  |  | 0 | – |  | x |
| 49942 |  | basics | Local.RegenmengeText · System-Hilfsfunktionen für Variablenprofile | 57 |  |  |  |  | 0 | – |  | x |
| 50102 |  |  |  | 105 |  | GLOBAL |  |  | 0 | – |  | x |
| 50333 |  | basics | Local.Minuten · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 50665 |  |  |  | 53 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | SENDER | 0 | – |  |  |
| 50687 |  | basics | Tasmota AISIRER AWP07L · System-Hilfsfunktionen zur Überarbeitung von Instanzen | 145 | Tasmota AISIRER AWP07L |  |  |  | 0 | – |  | x |
| 50932 |  |  |  | 24 |  | GLOBAL |  |  | 0 | 34747, 49405 |  |  |
| 50973 |  | basics | HmIP-WRC6 · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 136 | HmIP-WRC6 |  |  |  | 0 | – |  | x |
| 51037 |  | basics | Local.Minuten_5 · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 51111 |  | basics | HmIP-BWTH · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 112 | HmIP-BWTH |  |  |  | 0 | – |  | x |
| 51134 |  | basics | Local.GasCounter · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 51218 |  | basics | HmIP-BSM · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 135 | HmIP-BSM |  |  |  | 0 | – |  | x |
| 51432 |  |  |  | 53 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | SENDER | 0 | – |  |  |
| 51579 |  |  |  | 30 |  | GLOBAL |  | VALUE | 0 | 25265 |  |  |
| 51651 |  |  |  | 127 | echo print_r($jdata, true) . PHP_EOL; | GLOBAL |  |  | 0 | – |  | x |
| 51662 |  | basics | HM.AlReceipt · System-Hilfsfunktionen für Variablenprofile | 27 |  |  |  |  | 0 | – |  | x |
| 51711 |  | basics | Hilfsfunktionen für Variablen · System-Scripte | 30 |  | GLOBAL |  |  | 1 | – |  |  |
| 51890 |  | basics | Fibaro FGCD-001 · System-Hilfsfunktionen zur Überarbeitung von Instanzen | 81 | Fibaro CO-Melder (FGCD-001) |  |  |  | 0 | – |  | x |
| 51895 | T |  |  | 66 |  | GLOBAL |  | SENDER | 0 | 18148, 18345, 20783, 30382, 43798, 46940 … (7) |  |  |
| 52243 |  | basics | HomeMatic - QR dekodieren · System-Scripte | 14 |  | GLOBAL |  |  | 0 | – |  | x |
| 52265 |  | basics | HM.HeatingControlMode · System-Hilfsfunktionen für Variablenprofile | 33 |  |  |  |  | 0 | – |  | x |
| 52376 |  |  |  | 53 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | SENDER | 0 | – |  |  |
| 52451 |  |  |  | 33 |  | GLOBAL |  |  | 0 | 22964, 23526, 44626, 56597 |  |  |
| 52673 |  | basics | Local.Markise · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 52711 |  | basics | Local.HeizstrahlerAktion · System-Hilfsfunktionen für Variablenprofile | 45 |  |  |  |  | 0 | – |  | x |
| 52714 |  | basics | Local.MarkiseAktivity · System-Hilfsfunktionen für Variablenprofile | 33 |  |  |  |  | 0 | – |  | x |
| 52747 |  |  |  | 53 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | SENDER | 0 | – |  |  |
| 52760 |  |  |  | 53 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | SENDER | 0 | – |  |  |
| 52812 |  |  |  | 62 |  | GLOBAL |  |  | 0 | 33748 |  | x |
| 52977 |  |  |  | 39 |  | GLOBAL |  | SENDER | 0 | 10311, 29221, 51499 |  |  |
| 53066 |  | basics | HM-SEC-SCO · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 50 | HM-SEC-SCO |  |  |  | 0 | – |  | x |
| 53119 |  | basics | Local.Alarm · System-Hilfsfunktionen für Variablenprofile | 57 |  |  |  |  | 0 | – |  | x |
| 53165 |  |  |  | 13 |  |  |  | SENDER, VARIABLE, VALUE | 0 | 46653 |  |  |
| 53175 |  | basics | HmIP-PSM-2 · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 106 | HmIP-PSM-2 |  |  |  | 0 | – |  | x |
| 53307 |  |  |  | 36 |  | GLOBAL |  |  | 0 | – |  | x |
| 53535 |  | basics | HmIP-BS2 · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 83 | HmIP-BS2 |  |  |  | 0 | – |  | x |
| 53599 |  | basics | Local.Energy_AnnualConsumption · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 53823 |  | basics | Local.Klingel · System-Hilfsfunktionen für Variablenprofile | 33 |  |  |  |  | 0 | – |  | x |
| 53979 | T |  |  | 9 | https://www.jrustonapps.com/apps/my-lightning-trac… |  |  |  | 0 | – |  |  |
| 54261 |  | basics | HM.SmokeDetectorTestResult · System-Hilfsfunktionen für Variablenprofile | 51 |  |  |  |  | 0 | – |  | x |
| 54333 |  | basics | Local.SkylightWindow · System-Hilfsfunktionen für Variablenprofile | 39 |  |  |  |  | 0 | – |  | x |
| 54662 |  |  |  | 17 |  | GLOBAL |  |  | 0 | 21048, 47090, 50148, 51449 |  |  |
| 54871 | T |  |  | 10 |  | GLOBAL |  |  | 0 | – |  |  |
| 54902 | T |  |  | 214 | echo "p=$p".PHP_EOL; | GLOBAL |  |  | 3 | – |  | x |
| 55070 |  | basics | HM.SetHeatingControlMode · Aktions-Scripte | 8 |  | GLOBAL |  | VARIABLE, VALUE | 0 | – |  |  |
| 55125 |  |  |  | 30 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | VARIABLE, VALUE | 0 | 23327, 39888, 40231, 54369 |  |  |
| 55215 | T |  |  | 96 | $r = ZC_QueryService(24076, 'Magic 2 WiFi next', '… |  |  |  | 0 | 24076 |  | x |
| 55239 |  |  |  | 53 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | SENDER | 0 | – |  |  |
| 55267 |  | basics | HmIP-SWSD · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 63 | HmIP-SWSD |  |  |  | 0 | – |  | x |
| 55319 |  | basics | Detail von ConnectControl anzeigen · System-Scripte | 9 |  | GLOBAL | Connect Control |  | 0 | – |  | x |
| 55369 |  | basics | Variablenprofile anlegen · System-Scripte | 78 | VariableProfile_Extract('HM.Window', true); | VARIABLEPROFILE |  |  | 0 | – |  |  |
| 55440 |  | basics | Local.Meldung_x · System-Hilfsfunktionen für Variablenprofile | 69 |  |  |  |  | 0 | – |  | x |
| 55553 |  | basics | Instanz-Details anzeigen · System-Scripte | 104 | echo 'obj='.print_r($obj,true) . PHP_EOL; | GLOBAL | Store Control, Module Control |  | 1 | – |  |  |
| 55659 |  | basics | Debug aktivieren · System-Scripte | 6 | IPS_EnableDebugFile(xxxxx); |  |  |  | 0 | – |  |  |
| 55772 |  | basics | HM.SmokeDetectorCommand · System-Hilfsfunktionen für Variablenprofile | 57 |  |  |  |  | 0 | – |  | x |
| 55957 |  | basics | Shelly ProEM · System-Hilfsfunktionen zur Überarbeitung von Instanzen | 122 | Shelly ProEM |  |  |  | 0 | – |  | x |
| 56561 |  |  |  | 22 |  |  |  |  | 0 | – |  | x |
| 56574 |  |  |  | 53 | IPS_LogMessage($scriptName, '_IPS=' . print_r($_IP… | GLOBAL |  | SENDER | 0 | – |  |  |
| 56651 |  | basics | HmIP-FCI6 · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 166 | HmIP-FCI6 |  |  |  | 0 | – |  | x |
| 56878 |  |  |  | 51 | echo 'from='.date('d.m.Y H.i.s', $from) . ', until… | GLOBAL | Archive Control |  | 0 | 38091, 40347, 41343 |  |  |
| 57058 |  | basics | HmIP-SMI55-2 · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 67 | HmIP-SMI55-2 |  |  |  | 0 | – |  | x |
| 57072 |  | basics | Liste der Module · System-Scripte | 12 |  |  |  |  | 0 | – |  | x |
| 57316 |  | basics | Check Link-References · System-Scripte | 48 |  |  |  |  | 2 | – |  | x |
| 57355 |  | basics | HM.RGBW_Level · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 57386 |  | basics | HmIP-FSM16 · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 106 | HmIP-FSM16 |  |  |  | 0 | – |  | x |
| 57461 |  | inventory | Test für Inventory · Geräte-Status | 25 |  | INVENTORY |  |  | 0 | – |  | x |
| 57531 |  | basics | HmIP-PSM · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 106 | HmIP-PSM |  |  |  | 0 | – |  | x |
| 57617 |  | basics | HmIP-WTH-1 · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 118 | HmIP-WTH-1 |  |  |  | 0 | – |  | x |
| 58039 |  |  |  | 40 |  | GLOBAL |  | SENDER | 0 | 21935, 24580, 50455, 51876 |  |  |
| 58281 |  | basics | HM.SetHeatingWindowState · Aktions-Scripte | 8 |  | GLOBAL |  | VARIABLE, VALUE | 0 | – |  |  |
| 58576 |  | basics | Local.SwitchMultiState · System-Hilfsfunktionen für Variablenprofile | 38 |  |  |  |  | 0 | – |  | x |
| 58850 |  | basics | HM-LC-Sw2PBU-FM · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 65 | HM-LC-Sw2PBU-FM |  |  |  | 0 | – |  | x |
| 58970 |  | basics | Check Link-Duplicates · System-Scripte | 47 |  |  | Geräte-Typen |  | 2 | – |  | x |
| 59108 |  | basics | Local.Float0 · System-Hilfsfunktionen für Variablenprofile | 21 |  |  |  |  | 0 | – |  | x |
| 59150 |  | security | Status ermitteln · Sicherheit\Gruppen\kritische (mehrdeutig) | 7 |  | SECURITY |  |  | 0 | – |  |  |
| 59523 |  |  |  | 46 |  | GLOBAL |  | EVENT | 0 | 24099, 25592, 28774, 39213, 39628, 57174 |  |  |
| 59618 |  | basics | HmIP-BROLL-2 · System-Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen | 101 | HmIP-BROLL-2 |  |  |  | 0 | – |  | x |
| 59718 |  |  |  | 27 |  | GLOBAL |  | SENDER, VARIABLE | 0 | 10745, 17906, 31182, 44192, 52231 |  |  |
| 59730 |  | basics | Hilfsfunktionen zur Überarbeitung von HomeMatic-Instanzen · System-Scripte | 392 | Ersetzt "array (" durch "[" und ")" durch "]" | GLOBAL | Archive Control, HM_INSTANCE_REVISE_HELPER, Aktions-Scripte, Util Control, Geräte-Typen |  | 6 | – |  | x |
| 59776 |  | security | WebHook für Security · Sicherheit | 90 |  | SECURITY |  |  | 0 | – |  | x |
