# IP-Symcon – Fachwissen für die Modulentwicklung

## Objekt-IDs
- Reale Objekt-IDs nur im Bereich 10000 … 59999.
- `1` ist (seit Symcon 8) der Platzhalter für „ungültig/kein Objekt“. `0` ist ein reales Objekt (Wurzel des Objektbaums) und **nicht** als „kein Objekt“ zu verwenden (z. B. `TargetID` bei `VISU_PostNotificationEx` → `1`). Ältere Funktionen wie `WFC_PushNotification` verwenden weiterhin `0`.

## Testobjekte
- Auf allen Systemen des Benutzers gibt es eine Kategorie „Test“ direkt unter der Wurzel (ID 0). Testinstanzen und andere Testobjekte gehören dorthin; die Kategorie wird u. a. von IntegrityCheck nicht beachtet.
- ips-test: Kachel-Visualisierung „Standard“ mit der Kategorie „Test“ (35801, `Visualisierungen\Standard\Test`). Variablen, die der Benutzer in der Visu ansehen soll, dort verlinken (Links statt Kachel-Vorschau per MCP).
- **Vor dem rsync eines Moduls nach ips-test prüfen, ob es dort schon installiert ist** (`test -d …`). Dort per Modulverwaltung/Git installierte Module nicht überschreiben; sonst nach dem Test Dateien aus `HEAD` zurückschreiben (`git show HEAD:<datei> | ssh ips-test "cat > …"`, ebenso CommonStubs mit dem alten Commit) und neu laden. Anlass 18.12.2026: sieben Module (GeoDistance, GoogleMaps, Icinga2, IntegrityCheck, Markdown, SwitchtimeDetermination, Syslog) überschrieben und wiederhergestellt.

## Kernel
- Der Symcon-Kernel ist heute in C++ geschrieben (ips-prod, 9.1). Symcon stellt komplett auf Rust um, sobald die Kinderkrankheiten gelöst sind; ips-test läuft mit der Rust-Fassung als „Ninja“-Version (so nennt Symcon den eigenen Test, 10.0). Nicht Delphi/Pascal. (Benutzer, 13.12.2026)
- **Ninja = Beta-Bereich von Symcon, nur auf Einladung.** Nicht öffentlich erwähnen: nicht in README/CHANGELOG/`docs/` der Module, nicht in Texten für den öffentlichen Forumsbereich. Meldungen dazu gehören in den Beta-Bereich des Forums. (Benutzer, 13.12.2026)
- Folge: Auffälligkeiten nur auf ips-test können an der Rust-Fassung liegen – bei Meldungen an Symcon dazusagen, ob es auch auf C++ (ips-prod) auftritt. Formatierung von Profil-Zuordnungen verhält sich wie `printf`: `%d` bei Float-Profilen bleibt wörtlich stehen.

## Darstellungen und Aktion
- Regel (Benutzer, 13.12.2026): Kann eine Variable eine Aktion haben (auch wenn sie gerade abgeschaltet ist, z. B. `AdjustAction()` je nach Gerätezustand), bekommt sie eine bedienbare Darstellung (Aufzählung, Schieberegler …) – `CommonMaintainVariable(..., $withAction = true)`. Nur Variablen, die nie eine Aktion haben, bekommen _Wertanzeige_.
- Die Kachel zeigt eine bedienbare Darstellung ohne aktuelle Aktion selbst als reinen Text; die Darstellung beim Umschalten der Aktion nachzuführen ist unnötig.
- Die Konsole lässt das von Hand nicht zu (ohne Aktion nur _Wertanzeige_ wählbar), per `MaintainVariable()` geht es.
- Folge in der Konsole (C++ 9.1, 13.12.2026): Bei abgeschalteter Aktion meldet „Variable bearbeiten“ „nur für Variablen mit einer Variablenaktion verfügbar“ und beim Schieberegler zusätzlich „Der Parameter MAX hat einen falschen Typ“ (MIN/MAX/STEP_SIZE haben den Typ der Variable, ohne Aktion offenbar nicht aufgelöst). Mit Aktion fehlerfrei – nur Anzeige der Konsole, nichts zu ändern.
- **Farbe in Wertanzeige (Intervalle/Optionen)**: `ColorActive/ColorValue` = Hintergrund – als eigene Kachel die ganze Kachel, in Listen (Detailansicht) ein farbiges Feld hinter dem Text, also wie beim Profil; `ContentColor…` = Schriftfarbe. Module nutzen den Hintergrund (Entscheidung Benutzer, 14.12.2026).
- `~UnixTimestamp`/`~UnixTimestampTime`: Die Visualisierung zeigt die Uhrzeit ohne Sekunden, `GetValueFormatted()` mit – Vergleich also in der Visu, nicht nur per `GetValueFormatted()` (15.12.2026).
- `IPS_GetVariable()` liefert bei gesetzter Darstellung `VariableProfile` leer (9.1 geprüft, 15.12.2026), obwohl `settings.json` den alten Profilnamen intern noch führt – die eigenen Profile eines Moduls daher nicht über die Variablen ermitteln, sondern über die Liste des Moduls (`ModuleVarProfileNames()`).
- **Verwaistes eigenes Profil neben eigener Darstellung**: Wer eine eigene Darstellung setzt, behält intern `customProfile` (Name des alten Profils, nur in `settings.json` sichtbar) – nach dem Löschen der Modulprofile zeigt es ins Leere. `IPS_GetVariable()` liefert bei gesetzter Darstellung `VariableCustomProfile` leer. **`IPS_SetVariableCustomProfile($id, '')` löscht dabei auch die eigene Darstellung** (9.1 klassisch an 3 Variablen und 10.0 Beta getestet, 18.12.2026) → vorher `VariableCustomPresentation` sichern und danach per `IPS_SetVariableCustomPresentation()` wieder setzen; Ergebnis: `customProfile` leer, Darstellung erhalten. Profile nie ungeprüft per `IPS_GetVariableProfile()` lesen (Notice v1.18.1), sondern `CheckVarProfile4Value()` bzw. vorher `IPS_VariableProfileExists()`.
- Prüfen auf ips-prod über `/var/lib/symcon/settings.json` (Darstellung, Profil, `customPresentation`/`customProfile`, Konfiguration): die Datei wird nur zyklisch geschrieben und kann gerade geänderte Felder noch alt zeigen (15.12.2026: `customProfile` nach „Auf Standard zurücksetzen“ scheinbar noch gesetzt, per `IPS_GetVariable()` leer). Bei Zweifeln den Benutzer `IPS_GetVariable()` im Testskript ausgeben lassen.
- **Zwei Ansichten prüfen** (Benutzer, 15.12.2026): eine Variable als eigene Kachel und mehrere Variablen innerhalb einer Kachel (Liste/Detailansicht, z. B. Dummy-Instanz mit Variablen bzw. Links darunter – so erscheinen Modulinstanzen meist). Die Kachel-Vorschau per MCP (`symcon_tile_preview`) zeigt nur Einzelkacheln; die Listenansicht in der Visualisierung (ips-test: Kategorie „Test“ 35801) vom Benutzer ansehen lassen.
- **Intervalle (`INTERVALS`)** – Feldsatz hängt von der Darstellung ab (getestet 14.12.2026, 9.1 und 10.0 gleich):
  - _Wertanzeige_: `IntervalMinValue`, `IntervalMaxValue`, `ConstantActive/Value`, `ConversionFactor`, `PrefixActive/Value`, `SuffixActive/Value`, `DigitsActive/Value`, `IconActive/Value`, `ColorActive/Value`, `ContentColorActive/Value`.
  - _Schieberegler_: dieselben **ohne** die Farbfelder (`ColorActive/Value`, `ContentColorActive/Value`) – sonst lehnt `IPS_SetVariableCustomPresentation()` ab („unbekannte Unterparameter“).
  - Immer **alle** Felder des jeweiligen Satzes setzen: Fehlende Felder fallen auf Standardwerte zurück, die je Darstellung verschieden sind. Beim Schieberegler gilt `ConstantActive` = **true** (mit `ConstantValue` = ""), also leerer Text statt Zahl und Suffix; bei der Wertanzeige gilt `ConstantActive` = false (so bestätigt von Symcon, 14.12.2026; 9.1 und 10.0).
  - Standardwerte stehen in den Definitionen: maschinenlesbar per `IPS_GetPresentation(<GUID>)` → `groups[].presentationParameters.INTERVALS.parameters.<Feld>.default` (Wertanzeige) bzw. `presentationParameters.INTERVALS.parameters…` (Schieberegler), ebenso für alle Hauptparameter. Als Datei unter `/usr/share/symcon/presentations/*.json` (+ `*Form.php` fürs Konsolenformular) – von Symcon als Referenz bestätigt (Niels, 14.12.2026; Doku soll nachgezogen werden). Zeigt je Version auch, welche Parameter/Felder es gibt: Bei Fragen zu Darstellungen zuerst dort nachsehen und ips-prod/ips-test vergleichen. Stand 14.12.2026: alle 12 JSON- und 5 Form-Dateien auf 9.1 und 10.0 identisch.
  - Grenzen inklusiv, Ende immer angeben; Float lückenlos (Ende = nächster Beginn − 0.000001). `ConversionFactor` teilt den Wert.
- **Neue vs. bestehende Instanz in `Create()`**: `IPS_GetInstance()['InstanceChanged']` (Zeitpunkt der letzten Übernahme der Konfiguration) ist nur beim Anlegen 0; schon `IPS_CreateInstance()` setzt ihn sofort danach. CommonStubs `IsNewInstance()` (seit `c4cd0b0` entfernt; Vorgabe nur noch über `Migrate()`/`MigratePresentationProperty()`). **Laut paresy (18.12.2026) nicht verlässlich**: bleibt 0, solange die Konfiguration nie geschrieben wurde (auch nach Neuladen) – Symcon empfiehlt ein eigenes Attribut. Test 18.12.2026 (10.0, `IPS_CreateInstance()`): in `Create()` 0, das automatische erste `ApplyChanges()` setzt den Zeitstempel; `IPS_ApplyChanges()` ohne Änderung oder mit gleichem Wert ändert ihn nicht, ein neuer Wert schon; eine Migration in `Migrate()` ebenfalls. Eine berechnete Property-Vorgabe gilt nur, solange der Wert nicht gespeichert ist (neue Instanz bzw. Property kommt mit Update hinzu). Getestet 9.1 und 10.0 (14.12.2026).
- **Modul-Update → `ApplyChanges()`** (getestet 14.12.2026 auf 10.0, TestModule v1.6.1): Das Update über die Modulverwaltung ruft `ApplyChanges()` der Instanzen auf; per `MaintainVariable()` geänderte Darstellungen gelten damit sofort, wie früher geänderte Profile (eigene Darstellung des Benutzers hat Vorrang). Ein reines Ändern der Dateien (Commit direkt im Modulordner) löst dagegen nichts aus. 9.1 noch nicht geprüft.
- `GetValueFormatted()` schneidet bei Darstellungen Nachkommastellen ab (DIGITS 1: 3,456 → „3,4“), Profil und Kachel runden (9.1 und 10.0; an Symcon gemeldet, 14.12.2026, Korrektur zugesagt).

## Meldungen an Symcon (Fehlerberichte)
- Vorgabe des Benutzers (14.12.2026): Bis auf Weiteres keine Beiträge im Symcon-Forum vorschlagen oder vorbereiten.
- Vorgabe des Benutzers (14.12.2026): Erst melden, wenn es **nachvollziehbar getestet** ist – Anlass: Darstellungs-Meldung, „auf 9.1 ok“ musste zurückgenommen werden.
- Vorgehen: Testscript, das die Objekte selbst anlegt (unter dem Script, Ident `test_*`, `$cleanup`) und die Ergebnisse als Tabelle ausgibt (Erwartung im Kopf); auf ips-prod Script 14774 (wird per ScriptDeployment nach ips-test repliziert).
- Auf **beiden** Versionen laufen lassen (ips-prod 9.1 und ips-test 10.0), Ausgabe und Kachel-Screenshot vergleichen; Aussagen zu Versionen nur, wenn dort tatsächlich getestet.
- Gegenproben einbauen (z. B. Profil vs. Darstellung, vollständig vs. unvollständig) und prüfen, ob die Gegenprobe selbst gültig war (Rückgabewerte/Warnungen ausgeben – sonst falsches Ergebnis wie beim abgelehnten Schieberegler).
- Hat die Variable eine Aktion: Aktionsteil am Script-Anfang ohne Prüfung auf `SENDER` (Kachel sendet `WebFront`), nur `isset($_IPS['VARIABLE'])`/`VALUE`. Dem Benutzer sagen, dass die Variablen für die Kachel noch in eine Visualisierung eingebunden werden müssen.

## Nachrichten
- `IM_CHANGESTATUS` in `MessageSink()`: `$Data[0]` = **neuer** Status, `$Data[1]` = alter Status (undokumentiert; am WebSocket-IO von AutomowerConnect nachgewiesen: 102→200→104). Bei anderen Nachrichtentypen ist `$Data` anders belegt.

## Modul-Update (Migration)
- Die Module nutzen für Anpassungen bei einem Versionswechsel `CheckModuleUpdate()` und `CompleteModuleUpdate()` aus CommonStubs, nicht `Migrate()` von Symcon. Der Benutzer hat sie selbst entwickelt, lange bevor es `Migrate()` gab, damit Nutzer nicht mehr von Hand nacharbeiten müssen. `Migrate()` hält er für wenig differenziert.
- **`Migrate($JSONData)`** (getestet 10.0, 18.12.2026): wird bei **jedem** Laden der gespeicherten Konfiguration aufgerufen (Neuladen des Moduls, Symcon-Start), nicht beim Anlegen. `$JSONData` = gespeicherte Persistenz (`{"attributes":{…},"configuration":{…}}`), unabhängig von den in `Create()` registrierten Properties. Neue Property mit anderem Wert für bestehende Instanzen: nur setzen, wenn der Schlüssel in `configuration` **fehlt** – neue Instanzen haben ihn schon (Vorgabe aus `Create()`), migrierte nach dem ersten Mal auch; dann `''` zurückgeben. Falle: mit `json_decode(…, true)` wird aus leerem `{}` beim Zurückkodieren `[]` → „Migration fehlgeschlagen: Attribute fehlen“, Instanz lädt nicht. Vor `json_encode()` `attributes`/`configuration` per `(object)` casten.
- **Reihenfolge beim Laden** (getestet 10.0, 18.12.2026): `Create()` → `Migrate()` → `ApplyChanges()`. Die gespeicherte Persistenz wird erst **nach** `Create()` geladen: In `Create()` liefern `ReadPropertyX()`/`ReadAttributeX()` nur die eben registrierten Vorgaben (gespeichertes `P=ABC` → in `Create()` `XYZ`; gespeichertes `UpdateInfo` → `[]`). Eine Entscheidung „neu oder bestehend“ ist in `Create()` damit nur über `InstanceChanged` möglich, sonst in `Migrate()`. `WriteAttributeX()` ändert `InstanceChanged` nicht.
- **`UpdateInfo`** (CommonStubs `CheckUpdate()`): Vorgabe `json_encode([])` = `[]`, beim ersten `ApplyChanges()` (nach `CheckPrerequisites()`) mit der aktuellen Version beschrieben. Taugt in `Migrate()` (`attributes.UpdateInfo` fehlt/`[]` → nie gelaufen), nicht in `Create()`.
- Ablauf (CommonStubs `CheckUpdate()`/`CompleteUpdate()`): Das Attribut `UpdateInfo` hält den Stand des letzten durchgeführten Updates (Version, Build, Datum). Weicht er vom Stand der Library ab, wird `CheckModuleUpdate($oldInfo, …)` aufgerufen. Liefert es Hinweise, geht die Instanz auf `IS_UPDATEUNCOMPLETED`, und der Benutzer löst `CompleteModuleUpdate()` über die Schaltfläche „Update abschließen“ aus. Danach wird `UpdateInfo` auf den neuen Stand gesetzt. Liefert es nichts, wird `UpdateInfo` still nachgezogen. Jeder Block läuft so je Instanz genau einmal. Der Vergleich der Stände nimmt auch Build und Datum, die Blöcke selbst prüfen nur die Version.
- Muster: `CheckModuleUpdate()` liefert je Versionsstufe (`version2num($oldInfo) < version2num('x.y')`) einen übersetzten Hinweistext, `CompleteModuleUpdate()` führt den gleichnamigen Block aus. Eine neue Migration gehört **immer** als eigener Block mit der **kommenden** Version in beide Funktionen, nie nachträglich in einen alten Versionsblock. Ein alter Block erreicht nur Instanzen, die noch von dieser alten Version kommen, und es fehlt der Hinweis. Ist die Version noch nicht festgelegt, eine annehmen und dem Benutzer nennen, denn sie muss zu `library.json` passen. Der Hinweis in `CheckModuleUpdate()` erscheint nur, wenn es wirklich etwas zu tun gibt, z. B. wenn die Alt-Eigenschaft nicht leer ist. Wird eine alte Eigenschaft übernommen, die Alt-Eigenschaft danach leeren. Fehler vom 10.12.2026: In SwitchtimeDetermination landete das Leeren von `actions` zuerst im Block für Versionen vor 1.4.

## Timer
- Ab **Symcon 9.1** lehnt `IPS_SetScriptTimer()` Intervalle ≥ 86400 s ab (Warnung „Interval must be less than 86400 seconds“, Timer wird nicht gesetzt); 9.0 nahm sie an. Berechnete Intervalle auf höchstens 86399 begrenzen, für Längeres ein zyklisches Ereignis. Für Modul-Timer (`SetTimerInterval()`, bei uns nur über `MaintainTimer()`) gilt die Grenze **nicht**: auf ips-test (Symcon 10.0) mit ServerInfo getestet, 120.000.000 ms (33 h) und 2.400.000.000 ms (> 2^31, ~28 Tage) angenommen, NextRun korrekt, keine Warnung (16.12.2026, Scripts 11445/29040).
- `IPS_SetScriptTimer()` ist ein zyklisches Ereignis (Datumstyp „täglich“, Startzeit = Zeitpunkt des Aufrufs, Fenster bis Tagesende): Das Intervall beginnt **jeden Tag neu bei der Startzeit**, ein Lauf nach Mitternacht findet nicht statt (z. B. 11:26:59 + 45182 s → kein Lauf um 00:00:01, nächster Lauf am Folgetag 11:26:59). Laut Doku ab 3600 s ungenau. Für einen Zeitpunkt in der Zukunft (z. B. kurz nach Mitternacht) ein eigenes Ereignis „einmalig“ mit `IPS_SetEventCyclicDateFrom`/`TimeFrom` setzen (Script 11445, 17.12.2026). Per `IPS_CreateEvent()` angelegte Ereignisse brauchen ab 6.0 eine Aktion, sonst bei jedem Lauf die Warnung „Ereignis #… hat keine Aktion definiert, wird jedoch aus Kompatibilitätsgründen das Skript starten!“: `IPS_SetEventAction($eventID, '{7938A5A2-0981-5FE0-BE6C-8AA610D654EB}', [])` (= übergeordnetes Script ausführen; prüfbar über `IPS_GetEvent()['EventActionID']`).
- Symcon-Timer (`RegisterTimer`/`MaintainTimer`) gehen bei einem Neustart verloren. Was weiterlaufen muss (Ablauf einer Stummschaltung, laufende Sequenz), aus gespeichertem Zustand (Attribut, Variable) in `ApplyChanges()` bzw. bei `KR_READY` wiederherstellen oder verwerfen (Beispiel: NetatmoSecurity Detector `RestoreMuteRelease`).

## Semaphoren
- Benutzer (07.12.2026): Parallele Zugriffe (Timer, `RequestAction`, `IPS_RunScriptText`, WebHook laufen in eigenen Threads) gern per `IPS_SemaphoreEnter()`/`IPS_SemaphoreLeave()` absichern, Freigabe per `try`/`finally`.
- Name: `__CLASS__`, bzw. `__CLASS__ . '_' . $InstanceID`, wenn die Instanz mehrfach vorkommen kann oder dürfte (z. B. ein IO je Konto). Als `private $SemaphoreID;` in `__construct()` setzen (früher `private static` – nicht mehr verwenden). Ein zweiter Semaphor in derselben Instanz bekommt eigenen Member und Namenszusatz (z. B. `$TokenSemaphoreID`, `_token`), damit sich lange und kurze Sperren nicht gegenseitig blockieren.
- Timeout: fest als `private static $semaphoreTM`; hängt er von Einstellungen ab, `private function GetSemaphoreTM()`, z. B. aus `curl_exec_timeout`/`_attempts`/`_delay` (Muster: TractiveGPS-IO, SyrConnect).
- Beispiel: Erneuerung des Access-Token (NetatmoWeather/Security/Aircare-IO, `GetApiAccessToken()`): Beim Start erneuerten Timer und `AddWebhook` den Token parallel, Netatmo verwarf den zuerst geholten → 403.

## Buffer vs. Attribute
- Buffer (`SetBuffer`/`GetBuffer`): nur im Speicher, weg bei Neustart/Reload. Nur für Flüchtiges/Caches (z. B. Feiertags-Cache in SwitchtimeDetermination, `UnmaskSecretsUntil`, `moduleActivity`).
- Attributes: überstehen Neustarts, häufige Änderungen unkritisch (`settings.json` wird ohnehin zyklisch geschrieben); aber nicht zu groß werden lassen.
- Properties brauchen immer ein `ApplyChanges()`.

## Formular und Übersetzungen
- Kein `form.json`: `GetConfigurationForm()` aus `libs/CommonStubs/common.php`, Module implementieren `GetFormElements()` und `GetFormActions()`.
- `translation.json` überlagert `locale.json`; `libs/translation.json` (global) ergänzt immer die lokale im Modulordner; Zusammenführung durch `Translate()` in CommonStubs.
- **Format `translation.json`**: Einrückung mit Tabs; überlange Zeilen nach dem `:` umbrechen, Übersetzung eine Stufe weiter eingerückt:
  ```
  			"Long english text ...":
  				"Langer deutscher Text ...",
  ```

## Modul-Aktivität
- `$this->AddModuleActivity($text[, $maxLen])` (CommonStubs) schreibt in den Buffer `moduleActivity`; Anzeige über `$formActions[] = $this->GetModuleActivityFormAction();` als **letzte** Aktion in `GetFormActions()` (Beispiele: Certwarden, Notice).
- Bewusst begrenzt (≈ 8000 Bytes) und nicht persistent. Texte kompakt, technisch, Englisch: Ereignisse und interne Entscheidungen (z. B. wer etwas ausgelöst hat), keine Messwert-Details. Keine eigene Speicherung erfinden.
- Sinnvoll bei Modulen mit nicht offensichtlichem Ablauf (Push/Abruf, Regeln).

## Geheimnisse im Debug
- CommonStubs `MaskSecrets($str, $secrets = [], $fields = [])` (ab `3f10864`) ersetzt bekannte Werte (auch url-/json-kodiert) sowie Felder, deren Name `token`, `secret`, `pass`, `pwd`, `api-key`/`apikey`, `access-key`, `auth`, `cookie`, `csrf`, `appid` oder `signature` enthält (weitere exakt über `$fields`, z. B. `pin`, `code`), durch `***`.
- Erkennt JSON (auch Zahlen und JSON in JSON), urlencoded/Query/Freitext `name=wert`, Header (nur Namen mit `-`, `Authorization`, `Cookie`; Schema wie `Bearer` bleibt), `print_r()` und XML; Arrays werden wie bei `LimitOutput()` per `print_r()` umgewandelt.
- **Raw-Debug pro Instanz** (CommonStubs ab `6f68857`): `GetInformationFormAction(true)` blendet im Panel „Information“ Status, Dauer (1–72 h) und „Geheimnisse im Debug anzeigen“/„wieder ausblenden“ ein (Ident `UnmaskSecrets` in `CommonRequestAction()`, `SetUnmaskSecrets(int $hours)`). Zustand nur im Buffer `UnmaskSecretsUntil` (Ablauf ohne Timer, Neustart setzt zurück – gewollt); Ein-/Ausschalten und Ablauf im Debug (`*** … ***`), Ein-/Ausschalten zusätzlich im Log.
- Beim Umstellen eines Moduls auf `MaskSecrets()` immer auch `GetInformationFormAction(true)` setzen (nicht im Zweig `IS_UPDATEUNCOMPLETED`). **Neu (Prototyp 16.12.2026, nach CommonStubs-Commit):** stattdessen `GetLoggingDebugFormElements(true)` in den Elementen (Panel „Protokollierung und Debug“), siehe `todo.md`.
- Grundsatz (Benutzer, 05.12.2026): Im normalen Debug reicht, dass man sieht, was passiert (URL, Reaktion, grob die Daten). Spezielles, das sich schlecht maskieren lässt (z. B. Cookie-Liste als Array), im Normalfall nur verkürzt ausgeben (Cookie-Namen) und vollständig nur, wenn „Geheimnisse im Debug anzeigen“ aktiv ist: `if ($this->GetUnmaskSecretsUntil() > 0) { … }`. Muster: FiatUconnect `Login()`.
- Private Schlüssel (PEM) erkennt `MaskSecrets()` nicht: im Normalfall nur Länge ausgeben (Muster: Certwarden v1.4). Sind viele Daten-Ausgaben betroffen (z. B. komplette Geräte-Konfiguration mit Tokens/Keys), eine lokale `MaskDebug()` mit den modulspezifischen Werten/Feldern (Muster: OpenSprinkler v1.12).
- **Auch Konfigurator und Geräte prüfen** (Benutzer, 18.12.2026): Was der IO/Splitter weiterreicht und Kind-Instanzen im Debug ausgeben (`data=`, `ret=`, `VehicleData=` …), auf Geheimnisse (Tokens, Keys, Passwörter) prüfen. Reine Nutzdaten (Messwerte, Position, VIN, Seriennummer) gelten als normaler Debug-Inhalt, auch wenn sie sensibel sein können – nicht maskieren.
- **Keine Geheimnisse in `LogMessage()`** (v. a. bei HTTP-Fehlern: URL mit Key/Token in der Query, Header, Postdata, Antworten). **Nicht** über `MaskSecrets()` lösen – das gibt bei eingeschaltetem Raw-Debug Klartext zurück, und das Log ist dauerhaft. Stattdessen reduziert ausgeben, z. B. URL ohne Query (Muster: OpenWeatherMap/MieleAtHome, `$base_url` in `do_HttpRequest()`); Details gehören in den Debug. Durchgang über alle Module abgeschlossen 07.12.2026.

## Debug-Fenster: Zeilenumbrüche
Ein Zeilenumbruch in einer `SendDebug()`-Meldung wird im Debug-Fenster der Konsole nicht umgebrochen, sondern als `<LF>` angezeigt (auch mit „Erweitern“; geprüft 16.12.2026, Symcon 10.0). Mehrzeilige Angaben daher als getrennte Meldungen ausgeben (Benutzer: „unleserlich“).

## WebHooks
- In `ProcessHookData()` ist `$_SERVER['REMOTE_ADDR']` bei Aufrufen über die Connect-Adresse `127.0.0.1` (getestet 04.12.2026, MediolaServer). Eine Absenderprüfung per IP schützt daher nur, wenn der erlaubte Absender keine Loopback-Adresse ist.
- `$_SERVER['REQUEST_URI']` enthält dort keine Query; `$_GET` ist trotzdem gefüllt.
- Hook-Name immer als Property `hook` (Standard z. B. `/hook/<Modul>` bzw. `'/hook/' . __CLASS__`), damit er per Script (`IPS_SetProperty()` + `IPS_ApplyChanges()`) änderbar bleibt; ins Formular nur, wo man ihn bewusst selbst vergibt (z. B. NetatmoSecurityCamera, Markdown, Luftdaten), bei Splitter/IO nicht. Belegung durch eine andere Instanz per `HookIsUsed()` in der Konfigurationsprüfung melden (Benutzer, 17.12.2026; Muster: NetatmoWeatherIO, MieleAtHome v2.16 mit Abmelden des vorherigen Hooks über das Attribut `RegisteredHook`).

## Aufräumen beim Löschen der Instanz
Module mit `RegisterHook()` rufen `CleanupHook()`, Module mit Symcon-OAuth (`ProcessOAuthData()`) `CleanupOAuth()` auf – nur beim endgültigen Löschen. Muster (`IPSymconNetatmoSecurity/NetatmoSecurityIO/module.php`):
```php
public function Destroy()
{
    if (IPS_InstanceExists($this->InstanceID) == false) {
        $this->CleanupHook();
        $this->CleanupOAuth();
    }
    parent::Destroy();
}
```
Achtung (getestet 17.12.2026): unter Symcon 9.1 liefert `IPS_InstanceExists()` in `Destroy()` beim Löschen `false` (Konsole und `IPS_DeleteInstance()`), unter der 10.0 Beta `true` (Konsole und Skript) – dort greift das Aufräumen nicht (todo).

## OAuth-state
Bei eigenem OAuth-Callback-Hook: CommonStubs `GetOAuthState()`, `CheckOAuthState()`, `ClearOAuthState()` (ab `b9a87e5`); Muster in NetatmoWeather v1.53, NetatmoSecurity v1.54.2. Reines Symcon-OAuth gilt als unkritisch.

## Splitter mit Push-IO (WebSocket/SSE)
Muster: AutomowerConnect v3.14, `ParentCheck()` im Splitter. Der Splitter gibt den Token per `GetConfigurationForParent()` als Header an den IO (IO-Werte fest vorgegeben, im IO schreibgeschützt – bleibt so). Bei IO-Fehler (`$Data[0] >= IS_EBASE`) nach ~5 s prüfen: Token abgelaufen/läuft bald ab → sofort erneuern; Token gültig → IO einige Minuten für eigenen Reconnect lassen, dann erneuern/neu aufsetzen mit wachsendem Abstand; Entscheidungen per `AddModuleActivity()`. Bei MieleAtHome (SSE) zusätzlich `RestartParent()`, da `UpdateConfigurationForParent()` den IO dort nicht neu startet.

## Lokale http-URLs in https-Seiten
- Wird eine Hook-Seite per https aufgerufen (Connect `*.ipmagic.de`, Reverse-Proxy), blockiert der Browser nachgeladene `http://`-Inhalte (Mixed Content), z. B. lokale Kamera-Streams. Dann die öffentliche https-URL liefern (Muster: NetatmoSecurity Camera v1.55, `ProcessHookData`). Links, die ein Modul per `GetConnectUrl()` baut, führen auch im LAN über Connect – `X-Forwarded-For` ist dann die eigene externe IP.

## Modulverwaltung von Symcon und Git
- Aktualisiert die Modulverwaltung (Modul-Control) ein per Git installiertes Modul, setzt sie Branch-Ref, Index und Dateien, legt aber die Commit-Objekte nicht ab (und schreibt keinen Reflog-Eintrag). Danach meldet `git log`/`status` „bad object HEAD“. Behebung: `git -c safe.directory='*' fetch origin` – holt die Objekte, sonst ändert sich nichts (beobachtet auf ips-test, ScriptDeployment v1.8.1, 12.12.2026).

## Formular: Listen in ExpansionPanel
- Spalten-`onClick` einer `List` in einem `ExpansionPanel` der Aktionen funktioniert, wenn die Liste in einem `ColumnLayout` innerhalb des Panels steht (Muster: CommonStubs `GetReferencesFormAction()`, ScriptDeployment v1.8.1 `GetSourceFormAction()`, vom Benutzer getestet 07.12.2026). In v1.8 stand die Liste direkt in den `items` des Panels – dort kam der Klick nicht an (Ursache nicht sicher geklärt).
- Muster: Inhalt beim Aufklappen per Panel-`onClick` laden (`values` leer, `rowCount` 1, dann per `UpdateFormField` bis zu einer Grenze wachsen lassen); Aktions-Buttons erst bei markierter Zeile per `UpdateFormField(…, 'visible', …)` einblenden; Spalten-`onClick` mit `json_encode($Liste)`. Nicht mehr nötig: Auswahl per `Select` im Popup.

## Fremdzeichen (Homoglyphen)
- Benutzer (07.12.2026): Zeichen aus anderen Alphabeten, die wie lateinische Buchstaben aussehen (kyrillisch, ostasiatisch, Bruchziffern, Buchstaben mit Diakritika wie „Ṯ“), sind nicht gewollt; bewusst nur z. B. griechische Zeichen in Formeln. Durchgang über alle Module abgeschlossen 07.12.2026.
- Prüfen bei Änderungen: `grep -n -P '[\x{0370}-\x{052F}\x{1E00}-\x{1EFF}\x{2150}-\x{218F}\x{3000}-\x{312F}\x{00AD}]' $(git -c safe.directory='*' ls-files '*.md' '*.php' '*.json')` – gewollt sind u. a. `Ø`, `Σ`, `→`, `™`, `●`, Emojis.
- Bezeichner (Konstanten) und Übersetzungsschlüssel überall einheitlich ändern; betrifft eine Übersetzung ein bestehendes Variablenprofil, per `CompleteModuleUpdate()` nachziehen (Muster: KebaConnect v1.21.1, SyrConnect v1.3.1).
- Prüfen nach dem fix-perms-Script: `git status`/`fetch` als `claude` schreibt `.git/index` (auch der Submodule) neu → gehört danach wieder `claude`. Für die Kontrolle `git --no-optional-locks status` verwenden; harmlos, wird beim nächsten fix-perms wieder `root`.
- **PHPStan (seit 19.12.2026, ips-prod):** `~/.local/bin/phpstan-module.sh <modulverzeichnis> [level]` (Quelle `Dev/bin`; `phpstan.phar` 2.4.0 und `symcon/SymconStubs` unter `~/.local/share/phpstan`, CommonStubs wird wie per `eval` in den Namespace eingebettet). Auf eine **Kopie ohne `.git`** im Scratchpad anwenden. Für `IPSModuleStrict` mindestens **Level 5** vor jedem Commit: findet Rückgabetypen, die nicht passen (`return -1` in `ReceiveData(): string` – NetatmoWeather v2.0), und falsche Argumenttypen für Funktionen der Basisklasse (`RegisterPropertyInteger('x', '5')`). `variable.undefined` sind meist Fehlalarme des Kontrollflusses (vorhandener Code), nur ansehen. Auf ips-test darf ich `phpstan.phar` bei Bedarf genauso installieren (Freigabe des Benutzers, 19.12.2026). Hinweis: Die PHP-CLI auf ips-prod ist 8.3, Symcon selbst nutzt 8.5 (eingebaut, ohne eigenes Binary) – `php -l` findet 8.5-spezifische Probleme (Deprecations) nicht.
