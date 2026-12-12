# Offene modulübergreifende Aufgaben

Beim Anfassen eines betroffenen Moduls darauf hinweisen und die Umsetzung vorschlagen (im Rahmen der normalen Versions-/Commit-Regeln). Erledigtes austragen – nur offene Module auflisten, keine Erledigt-Listen sammeln. Technische Muster stehen in `wissen.md`.

## OAuth-state-Prüfung bei eigenem OAuth-Callback-Hook
- NetatmoAircare: erledigt (v1.19).
- Details: Memory `oauth-state-check-rollout` im Projekt IPSymconNetatmoWeather.

## Sicherheitsprüfung der WebHooks – Durchgang über alle Module nur auf Anstoß des Benutzers
Unabhängig davon: Bei jeder Änderung an einem Modul seit dem letzten Review dessen WebHooks und OAuth-Rückruf vor „fertig zum Pushen“ prüfen (Skill `symcon-commit`).
WebHooks sind über die Connect-Adresse (`https://<id>.ipmagic.de/hook/...`) aus dem Internet erreichbar – aus Sicht des Benutzers das größte Sicherheitsrisiko der Module. Alle Module mit `RegisterHook()` prüfen („demnächst“, nicht nebenbei). Prüfpunkte: Skill `symcon-review`.
- Rahmen: Viele Hooks ruft die Visu auf (HTML, Kamerabilder/-videos) – kein Login je Aufruf; stattdessen ungültige/unnötige Pfade abweisen, keine sensiblen Daten ausgeben, Token/Signatur dort, wo der Aufrufer ein Dienst ist.
- Bekannter Stand: NetatmoWeather-IO `/event` prüft HMAC, `/oauth` den `state`; NetatmoSecurity-IO `/oauth` prüft `state`, `/event` die HMAC-Signatur; Kamera-Hook Dateiausgabe mit `realpath`-Prüfung, ungültige Aufrufe abgewiesen (v1.55); Device-/Status-Hooks (z. B. NetatmoWeather Device) liefern ohne Authentifizierung aus. Icinga2 erledigt (s. dort `docs/REVIEW.md`). Luftdaten (LuftdatenLocal) erledigt (v1.25.1: optional Basic Auth, Warnung, POST, Größe). MediolaServer erledigt (Absenderprüfung per IP; Connect-Aufrufe kommen als `127.0.0.1` an).
- Details: Memory `webhook-security-review` im Projekt IPSymconNetatmoWeather.
- **Warnung bei ungeschütztem Hook oben im Formular**: Hook aktiv (bei optionalem Hook: eingeschaltet; unabhängig davon, ob die Instanz aktiv ist) und ohne Absicherung → fett direkt unter der Titelzeile (erstes Element nach `GetCommonFormElements()`). Muster: Icinga2 v1.18.1, Markdown v1.10.1. Bei den übrigen Hook-Modulen (OAuth-, Push-, Visu-Hooks, ohne Benutzer/Passwort) im Rahmen der Prüfung entscheiden, was „ungeschützt“ heißt. Ggf. als CommonStubs-Helfer vorschlagen.

## Notice – Einschränkungen der Aktionen „Schalten auf Wert mit Protokoll“ (noch nachdenken)
Die Aktionen sind nach Zieltyp getrennt (Enum, bool, Zahl, Prozent, String); die Konsole bietet nur die passende an. Wechselt ein Ziel von Variablenprofil auf Darstellung (z. B. `~Switch` → „Schalter“), passt eine bisher gültige Aktion nicht mehr („Aktion passt nicht zum Ziel“), läuft aber weiter (`IPS_RunAction()` prüft nicht). Am 09.12.2026 im Scripts-Bestand von ips-prod 9 Stellen umgestellt (Enum → bool). Zu überlegen: Einschränkungen so wie die Symcon-Aktionen um `presentation` ergänzen bzw. so fassen, dass der Wechsel auf Darstellungen sie nicht ungültig macht. Prüfwerkzeug systemweit: `~/Dev/bin/symcon-action-check.py`.

## Einreichen im Module Store – später, auf Anstoß des Benutzers
Spätestens bei der Vorbereitung zum Einreichen eines Moduls die aktuell gültigen Regeln von Symcon berücksichtigen (Auftrag des Benutzers, 07.12.2026). Regeln: https://www.symcon.de/de/llms/developer/sdk-tools/sdk-php/store.md (Abschnitt „Review“ samt verlinkten Best Practices); jeden Punkt einzeln mit Datei/Zeile prüfen. Auffällig vorab: Namen dürfen nicht „Symcon“, „IPSymcon“, „IPS“ o. Ä. enthalten (Ausnahme nur mit Genehmigung von Symcon); „IP-Symcon“ in Texten durch „Symcon“ ersetzen.
- Vorschlag: eigener Skill (z. B. `symcon-store`) für Vorprüfung und Einreichen – mit dem Benutzer klären, wenn das Thema ansteht.

## TractiveGPS-IO: Property `curl_exec_timeout` wirkungslos
`do_HttpRequest()` liest `curl_exec_timeout`, setzt aber fest `CURLOPT_TIMEOUT, 30` (`TractiveGpsIO/module.php`, gefunden 12.12.2026). Auf `$curl_exec_timeout` umstellen wie in NetatmoWeather-IO/AutomowerConnect.

## Erst ganz zum Schluss – vorher nicht vorschlagen
- **Schreibrechte für alle (`o+w`) in den Modulordnern** (ips-prod, untergeordnet – privater Rechner): Verzeichnisse stehen fast durchweg auf `777`, viele Dateien auf `666` (auch in `.git`); ebenso `/var/lib/symcon` selbst (`scripts`, `media`, `db`, `modules`; auch `settings.json` und `php.ini` auf `666`, Scripts zu fast allen `666` – Symcon läuft als root) – vermutlich von der Symcon-Installation. Vorher klären, ob Symcon Schreibrechte für andere braucht; dann einheitlich für alle Module bereinigen (Dateien `o-w`, Verzeichnisse `o-w`, ACL für `claude` erhalten – kein `chmod 644`). OpenWeatherMap: Dateien außerhalb `.git` schon bereinigt (05.12.2026).
- **Deprecated PHP-Funktionen (Symcon 9)**: alle Module durchsuchen (https://www.symcon.de/de/service/dokumentation/komponenten/dienst/php/). Mindestversion (`compatibility.version`) beachten; ist der Ersatz dort nicht verfügbar, mit dem Benutzer über das Anheben diskutieren. Erledigt: Dyson.
- **Umstellung `IPSModule` → `IPSModuleStrict`**: mit dem Benutzer diskutieren (Typisierung der überschriebenen Methoden, Auswirkung auf CommonStubs und alle Module, Mindestversion); Doku: https://www.symcon.de/de/service/dokumentation/entwicklerbereich/sdk-tools/sdk-php/module/

## Darstellungen (PRESENTATION) statt Variablenprofilen – in Klärung mit dem Benutzer (seit 12.12.2026)
Betrifft alle Module mit Variablenprofilen, besonders mit eigenen (v. a. Integer-Auswahllisten). Anforderungen zur Funktionalität folgen vom Benutzer; vorher nichts umsetzen.
- Ausgangslage (Benutzer): Module sollen keine Vorlagen (TEMPLATE) anlegen → kein zentraler Ersatz eigener Profile durch Vorlagen. Profile laufen über die Darstellung „Legacy Profil“ weiter. Die zentrale Definition eines Profils ist für den Benutzer wichtig: einheitliche Darstellung, einfache Korrektur/Erweiterung (z. B. neue Werte einer Auswahlliste, kommt häufig vor). Bei Darstellungen stehen Optionen je Variable → Änderungen müssen in den bestehenden Variablen nachgeführt werden.
- Vorgabe (Benutzer): Wahl Profil/Darstellung per Property. Neue Instanz ab passender Symcon-Version: Darstellung (true). Bestehende Instanz bzw. zu alte Symcon-Version: bleibt Profil, Option in der Konfiguration dann nicht bedienbar/sichtbar.
- Doku-Fakten (geprüft 12.12.2026, https://www.symcon.de/de/llms/developer/sdk-tools/sdk-php/presentations.md, …/module/maintainvariable.md, …/module/registervariableinteger.md, https://www.symcon.de/de/llms/functions/management-variables.md):
  - Darstellungen ab Symcon 8.0 (`IPS_SetVariableCustomPresentation` 8.0, `IPS_GetVariablePresentation` 8.1). Davor nur Profilname als String.
  - `MaintainVariable($Ident, $Name, $Typ, $ProfilOderDarstellung, $Position, $Beibehalten)`; Darstellung als Array: `PRESENTATION` (GUID, Konstanten `VARIABLE_PRESENTATION_*`), optional `TEMPLATE`, Parameter auf gleicher Ebene (`SUFFIX`, `MIN`, `MAX`, `ICON` …), Listen als JSON-String (`OPTIONS`, `INTERVALS`, `CUSTOM_GRADIENT`).
  - Legacy: `['PRESENTATION' => VARIABLE_PRESENTATION_LEGACY /* {4153A8D4-5C33-C65F-C1F3-7B61AAF99B1C} */, 'PROFILE' => '~Temperature']`.
  - `IPS_GetVariable`: `VariablePresentation` (System/Modul) vs. `VariableCustomPresentation` (Benutzer), analog `VariableProfile`/`VariableCustomProfile`.
  - Benutzer (12.12.2026): Änderungen des Benutzers landen immer in `VariableCustomPresentation`, an `VariablePresentation` kommt er nicht → das Modul darf `VariablePresentation` jederzeit überschreiben, keine Schutzlogik nötig. Folge wie heute beim eigenen Profil: Hat der Benutzer eine eigene Darstellung gesetzt, sieht er Korrekturen/Erweiterungen des Moduls nicht.
  - **Getestet auf ips-test, Symcon 10.0 (12.12.2026, Testmodul `ZZPresentationTest`, Instanz 31062 unter Kategorie „Test“, bleibt für weitere Tests stehen, ebenso Profile `PTest.A`/`PTest.B`):** `MaintainVariable()` führt bei bestehender Variable alles nach: Profil → Profil, Profil → Darstellung, geänderte `OPTIONS` (2 → 3 Werte), zusätzliches `ICON`, Darstellung → Profil. Ein Profilname wird als `['PRESENTATION' => LEGACY, 'PROFILE' => …]` gespeichert, `VariableProfile` bleibt gefüllt.
    - `''` setzt die Darstellung auf leer (`[]`); wirksam ist dann die Standard-Wertanzeige (bei bool mit Aus/An-Optionen).
    - Unpassender Parameter (Wertanzeige + `OPTIONS` bei Integer): Warnung „Parameter OPTIONS is not defined for this presentation“, Rückgabe `false`, alte Darstellung bleibt unverändert. Bei bool hat die Wertanzeige dagegen `OPTIONS` → zulässige Parameter hängen auch vom Variablentyp ab.
    - Schalter-Darstellung ohne Aktion: `MaintainVariable()` meldet nichts (Meckern nur in der Konsole). `MaintainAction()` ändert die Darstellung nicht.
    - `VariableCustomPresentation` des Benutzers bleibt unberührt und hat Vorrang.
    - Typwechsel: Variable wird gelöscht und neu angelegt (neue ID).
    - `IPS_GetVariablePresentation()` liefert die wirksame Darstellung mit allen Defaults – nützlich zum Vergleichen.
- Vorlagen: Anlegen liefert eine neue GUID, eine feste GUID ist nicht möglich. Der Benutzer hat das in der Community und mit dem Entwickler Niels besprochen: aufgenommen, aber nicht geplant. → Vom Ist-Zustand ausgehen, keine Lösung über Vorlagen.
- Mindestversion (Benutzer): Darstellungen gibt es seit 8.0, dort aber anfällig und unvollständig → für die Umstellung **9.0** ansetzen.
- Versionsabhängigkeit (Benutzer): Bis 9.1 wurden Optionen, die nicht zur Darstellung passen, stillschweigend ignoriert. **Ab 9.2 ist jede unpassende Option ein Fehler.** Die Funktionalität muss also damit rechnen, dass sich Darstellungen und ihre zulässigen Parameter im Detail je Symcon-Version unterscheiden: nur passende Parameter übergeben, ggf. versionsabhängig.
- Stand Module: keines nutzt bisher Darstellungen; `compatibility.version` meist 6.0/6.2 → Umschaltung nur zur Laufzeit per Versionsprüfung.
- **Entwurf des Benutzers (12.12.2026)**:
  - Heute: `InstallVarProfiles()` (aus `Create()`) legt Profile per `CreateVarProfile()` an, `ApplyChanges()` weist sie per `MaintainVariable()` zu. Sonderfälle: OpenSprinkler (Profile je Instanz, beim Datenabruf laufend aktualisiert, z. B. `VarProf_Programs()`), VeSync (Profil je Gerätetyp, `VeSync.WorkMode0123*`).
  - Drei Fälle: (a) eigenes Profil, (b) Standardprofil (`~…`), (c) ohne Profil.
  - Aktion ja/nein ist entscheidend: Bei Legacy egal (z. B. `~Switch`), bei Darstellungen ohne Aktion „Wertanzeige“, mit Aktion z. B. „Schalter“/„Aufzählung“ (laut Benutzer nicht dokumentiert; Beispiel unter Kategorie 33113). Bei Variablen, die per `MaintainAction()` eine Standardaktion bekommen, geht wohl die „höherwertige“ Darstellung auch ohne Aktion (Konsole meckert, funktioniert) – noch verifizieren.
  - Modul: `ModuleVarProfile(string $ident)` liefert die Definition (`varType, suffix, min, max, stepSize, digits, icon, associations`); `InstallVarProfiles()` ruft sie je Profil auf und dann `CreateVarProfile()`.
  - CommonStubs: `MapVariableprofileToPresentation()` (Datentyp + Profildefinition → Darstellungs-Array) und `CommonMaintainVariable()` (Parameter wie `MaintainVariable()` + „Modul setzt evtl. Aktion“). Diese ruft optional die modulspezifische `ModuleMaintainVariable(Name/Ident, Legacy-Profil, withAction)` auf (prüft das Property, liefert Profil oder Darstellung oder „nichts Spezifisches“); sonst Standardumsetzung der Legacy-Profile; dann `MaintainVariable()`. Ein Profilname als String ergibt automatisch die Darstellung „Legacy Profil“.
- **Entscheidung (Benutzer, 12.12.2026):** Das Property hat vorerst den Default `false` (Profil), auch bei neuen Instanzen. Die Unterscheidung alte/neue Instanz kommt später.
  - Für später: nicht über `Migrate()`, sondern über den eigenen Update-Mechanismus (`CheckModuleUpdate()`/`CompleteModuleUpdate()`, s. `wissen.md`). Offener Fall: Instanz unter 8.x angelegt, dann Update auf 9.
