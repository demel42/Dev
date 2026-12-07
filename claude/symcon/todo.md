# Offene modulübergreifende Aufgaben

Beim Anfassen eines betroffenen Moduls darauf hinweisen und die Umsetzung vorschlagen (im Rahmen der normalen Versions-/Commit-Regeln). Erledigtes austragen – nur offene Module auflisten, keine Erledigt-Listen sammeln. Technische Muster stehen in `wissen.md`.

## GitHub-Action `.github/workflows/style.yml` entfernen
Beschluss 30.11.2026: Der Style-Check per GitHub-Action bringt nichts (Formatierung läuft lokal nach jeder PHP-Änderung, der Workflow fand nie etwas und wich vom lokalen Aufruf ab). Umsetzung: `git rm -r .github`, im CHANGELOG unter „interne Änderungen“: „GitHub-Action (Style-Check) entfernt“. CommonStubs ist bereinigt (`463fbb9`).
Noch vorhanden in (Stand 05.12.2026) – jeweils beim nächsten Anfassen des Moduls miterledigen, kein eigener Durchgang:
- Bereits bearbeitet, werden demnächst wieder angefasst: Icinga2, Luftdaten, MediolaServer, MieleAtHome, OpenWeatherMap, Solarwatt, Speedtest, StatusIndicatorMonitor, SyrConnect.

## Fremdzeichen (Homoglyphen) in Texten und Code entfernen
Benutzer (07.12.2026): Zeichen aus anderen Alphabeten, die wie lateinische Buchstaben aussehen, sind nicht gewollt (bewusst nur z. B. griechische Zeichen in Formeln). Alle Fundstellen korrigieren (Freigabe des Benutzers, 07.12.2026) – beim Abarbeiten des jeweiligen Moduls, übrige Module danach. Gefunden per Scan aller Module (`*.md`, `*.php`, `*.json`, ohne Submodule) – ersetzen, Rest-Scan danach je Modul; Bezeichner im Code und Übersetzungsschlüssel überall einheitlich ändern. CHANGELOG: „Fix: Schreibfehler in der Dokumentation“ bzw. „interne Änderungen“. Erledigt: Certwarden (v1.4).
- AutomowerConnect: `docs/GetRawData2GoogelMaps.php`, `docs/Position2GoogelMaps.php` („Ќoordinaten“)
- FiatUconnect: `actions/resetUpdateInterval.json` („Standardwært“)
- Icinga2: README (3×: „єs“, „Eѕ“, „æingeschränkt“)
- KebaConnect: `libs/translation.json` („auѕ“, sichtbar im Formular)
- MediolaServer: `module.php` Z. 1427 („varіable“)
- NetatmoAircare, NetatmoSecurity, NetatmoWeather, TractiveGPS: Konstante `…MISSІNG` (kyrillisches І) in `libs/local.php` (NetatmoWeather auch `NetatmoWeatherDevice/module.php`); README NetatmoSecurity (2×), NetatmoWeather; NetatmoSecurity `docs/processStreamURL.php`
- Notice: README („dしese“)
- NUTClient, Speedtest, OpenWeatherMap (`OpenWeatherStation/README.md`): README je 1×
- OpenSprinkler: CHANGELOG („Versіon“), README („☆1883“), `module.php` Z. 3776 („ŗain delay“ im Debug)
- PanasonicComfortCloud: CHANGELOG (4× „APІ“)
- PowrPilot, TractiveGPS: `libs/translation.json` Schlüssel `__variableprofile。_`; PowrPilot, Pulsecounter: README („Ṯyp“); TractiveGPS auch `TractiveGpsDevice/translation.json` („Breіtengrad“), `docs/Position2GoogelMaps.php`
- Solarwatt: README (weiches Trennzeichen U+00AD)
- SyrConnect: `libs/local.php` Z. 102 (`ºC` mit Ordinalzeichen statt `°`, sichtbar im Profil)
- WaremaWMS: CHANGELOG („mehㄦere“), `WaremaWMSIO/module.php` Z. 713 („1..2⅘4“ im Kommentar)
- Unauffällig/gewollt: `Ø Wind` (OpenWeatherMap), `Σ` (KebaConnect), `→`, `™`, `●`, Emojis, geschützte Leerzeichen.

## Geheimnisse im Debug ausblenden (`MaskSecrets()`)
Jeweils prüfen, ob wirklich Geheimnisse ausgegeben werden; Sonderfälle dem Benutzer zeigen (Skill `symcon-review`). Setzt CommonStubs ≥ `3f10864` voraus.
- Bereits reviewt, nacharbeiten (grobe Zählung der Stellen): Notice (≈ 20), Sipgate (≈ 18), TractiveGPS, OpenSprinkler, MySQL, NUTClient, ServerInfo.
- Ohne Treffer (nichts zu tun): HomematicUtilities, IntegrityCheck, PowrPilot, Pulsecounter, Syslog, Weatherman, Wiffi, Solarwatt.

## Geheimnisse in `LogMessage()` vermeiden
Log-Meldungen (v. a. bei HTTP-Fehlern) dürfen keine Geheimnisse enthalten (URL mit Key/Token in der Query, Header, Postdata, Antworten). **Nicht** über `MaskSecrets()` lösen – das gibt bei eingeschaltetem Raw-Debug Klartext zurück, und das Log ist dauerhaft. Stattdessen reduziert ausgeben, z. B. URL ohne Query (Muster: OpenWeatherMap, `$base_url` in `do_HttpRequest()`); Details gehören in den Debug. Bei nächster Gelegenheit im jeweiligen Modul nachziehen.
- Kandidaten (Grep auf `LogMessage(` mit `$url`/`$header`/`$postdata`/`$cdata`/`$token` …, noch nicht im Einzelnen geprüft): GoogleMaps, Icinga2, Luftdaten (LuftdatenPublic), MediolaServer, MieleAtHome (Splitter), Sipgate, TractiveGPS (IO).

## OAuth-state-Prüfung bei eigenem OAuth-Callback-Hook
- NetatmoAircare: erledigt (v1.19).
- Details: Memory `oauth-state-check-rollout` im Projekt IPSymconNetatmoWeather.

## Sicherheitsprüfung der WebHooks – Durchgang über alle Module nur auf Anstoß des Benutzers
Unabhängig davon: Bei jeder Änderung an einem Modul seit dem letzten Review dessen WebHooks und OAuth-Rückruf vor „fertig zum Pushen“ prüfen (Skill `symcon-commit`).
WebHooks sind über die Connect-Adresse (`https://<id>.ipmagic.de/hook/...`) aus dem Internet erreichbar – aus Sicht des Benutzers das größte Sicherheitsrisiko der Module. Alle Module mit `RegisterHook()` prüfen („demnächst“, nicht nebenbei). Prüfpunkte: Skill `symcon-review`.
- Rahmen: Viele Hooks ruft die Visu auf (HTML, Kamerabilder/-videos) – kein Login je Aufruf; stattdessen ungültige/unnötige Pfade abweisen, keine sensiblen Daten ausgeben, Token/Signatur dort, wo der Aufrufer ein Dienst ist.
- Bekannter Stand: NetatmoWeather-IO `/event` prüft HMAC, `/oauth` den `state`; NetatmoSecurity-IO `/oauth` prüft `state`, `/event` die HMAC-Signatur; Kamera-Hook Dateiausgabe mit `realpath`-Prüfung, ungültige Aufrufe abgewiesen (v1.55); Device-/Status-Hooks (z. B. NetatmoWeather Device) liefern ohne Authentifizierung aus. Icinga2 erledigt (s. dort `docs/REVIEW.md`). MediolaServer erledigt (Absenderprüfung per IP; Connect-Aufrufe kommen als `127.0.0.1` an).
- Details: Memory `webhook-security-review` im Projekt IPSymconNetatmoWeather.
- **Warnung bei ungeschütztem Hook oben im Formular**: Hook aktiv (bei optionalem Hook: eingeschaltet; unabhängig davon, ob die Instanz aktiv ist) und ohne Absicherung → fett direkt unter der Titelzeile (erstes Element nach `GetCommonFormElements()`). Muster: Icinga2 v1.18.1, Markdown v1.10.1. Bei den übrigen Hook-Modulen (OAuth-, Push-, Visu-Hooks, ohne Benutzer/Passwort) im Rahmen der Prüfung entscheiden, was „ungeschützt“ heißt. Ggf. als CommonStubs-Helfer vorschlagen.

## Einreichen im Module Store – später, auf Anstoß des Benutzers
Spätestens bei der Vorbereitung zum Einreichen eines Moduls die aktuell gültigen Regeln von Symcon berücksichtigen (Auftrag des Benutzers, 07.12.2026). Regeln: https://www.symcon.de/de/llms/developer/sdk-tools/sdk-php/store.md (Abschnitt „Review“ samt verlinkten Best Practices); jeden Punkt einzeln mit Datei/Zeile prüfen. Auffällig vorab: Namen dürfen nicht „Symcon“, „IPSymcon“, „IPS“ o. Ä. enthalten (Ausnahme nur mit Genehmigung von Symcon); „IP-Symcon“ in Texten durch „Symcon“ ersetzen.
- Vorschlag: eigener Skill (z. B. `symcon-store`) für Vorprüfung und Einreichen – mit dem Benutzer klären, wenn das Thema ansteht.

## Erst ganz zum Schluss – vorher nicht vorschlagen
- **Schreibrechte für alle (`o+w`) in den Modulordnern** (ips-prod, untergeordnet – privater Rechner): Verzeichnisse stehen fast durchweg auf `777`, viele Dateien auf `666` (auch in `.git`); ebenso `/var/lib/symcon` selbst (`scripts`, `media`, `db`, `modules`) – vermutlich von der Symcon-Installation. Vorher klären, ob Symcon Schreibrechte für andere braucht; dann einheitlich für alle Module bereinigen (Dateien `o-w`, Verzeichnisse `o-w`, ACL für `claude` erhalten – kein `chmod 644`). OpenWeatherMap: Dateien außerhalb `.git` schon bereinigt (05.12.2026).
- **Deprecated PHP-Funktionen (Symcon 9)**: alle Module durchsuchen (https://www.symcon.de/de/service/dokumentation/komponenten/dienst/php/). Mindestversion (`compatibility.version`) beachten; ist der Ersatz dort nicht verfügbar, mit dem Benutzer über das Anheben diskutieren. Erledigt: Dyson.
- **Umstellung `IPSModule` → `IPSModuleStrict`**: mit dem Benutzer diskutieren (Typisierung der überschriebenen Methoden, Auswirkung auf CommonStubs und alle Module, Mindestversion); Doku: https://www.symcon.de/de/service/dokumentation/entwicklerbereich/sdk-tools/sdk-php/module/
