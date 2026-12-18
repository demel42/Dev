# Review

## Letztes Review

- 04.12.2026
- Stand: v2.22 (`ac5184d`) → nächste Version (Build 206), CommonStubs `7eea3f4`

## Befunde

| Befund | Status |
|---|---|
| Beispiel-Debugausgabe in `DysonConfig/module.php` (Kommentar) enthielt echte `localBrokerCredentials` zweier Geräte (mit dem öffentlich bekannten Schlüssel entschlüsselbar → lokales MQTT-Passwort); seit 03.07.2026 im öffentlichen Repo | entfernt; bleibt in der Git-Historie (nur im lokalen Netz nutzbar) |
| `ManualReloadConfig()`/`getDevice()` werteten `Serial`/`LocalCredentials` der alten API aus → „Konfiguration neu laden“ schlug immer fehl | behoben (`serialNumber`, `connectedConfiguration.mqtt.localBrokerCredentials`) |
| `getDeviceList()` setzte zusätzlich `CURLOPT_USERPWD` mit dem Auth-JSON | entfernt |
| Passwort, Token, OTP-Code, lokales MQTT-Passwort im Klartext im Debug | `MaskDebug()` → `MaskSecrets()`, `GetInformationFormAction(true)` |
| `DecodeFaults()`: `$i[]` statt `$ign[]`, fehlende Felder → Warnung | behoben |
| `json_decode()` ungeprüft (Cloud, MQTT-Payload, Formular) | behoben |
| `strftime()` (deprecated) mit Ortszeit und `Z` | `gmdate()` |
| `IS_PRODUCTMISSІNG` mit kyrillischem „І“ | ASCII |
| `MessageSink()`: `IPS_KERNELSTARTED` statt `IPS_KERNELMESSAGE` | behoben |
| `RegisterPropertyInteger(..., '1')`, `$formActions` uninitialisiert, `!`-Negationen, `isset ? :` | behoben |
| Geräte-Instanz: Cloud-Fehler/Anmeldestatus (z. B. „Anmeldung nicht bestätigt“ nach automatischem Schritt 1 bei „Konfiguration neu laden“) setzten den Instanzstatus → `ReceiveData()` verwarf alle MQTT-Daten (aufgefallen 04.12.2026 an 55904) | behoben: `SetCloudStatus()` lässt den Status der Geräte-Instanz unverändert, `RepairCloudStatus()` heilt alte Zustände; kein automatischer Schritt 1 in der Geräte-Instanz |
| TLS: `CURLOPT_SSL_VERIFYPEER/VERIFYHOST = false`; mitgeliefertes DigiCert-Bundle passt nicht mehr (Server: Google Trust Services) | Prüfung an (CA-Bundle von Symcon, `curl.cainfo`), abschaltbar per Property `ssl_verify`; im Betrieb testen. `libs/certs/` entfernt |
| Land „Österreich“ hatte den Wert `AU` (ISO: `AT`) | behoben; Umstellung bestehender Instanzen per `CheckModuleUpdate()`/`CompleteModuleUpdate()` (nur bei `AU`); ips-prod nutzt `DE` |

## Nachträge

- **07.12.2026, v2.23.1**: GitHub-Action (Style-Check) entfernt. `LogMessage()` geprüft: nur feste URL ohne Query bzw. keine Daten – nichts zu tun.
- **WebHooks/OAuth**: keine WebHooks, kein OAuth-Rückruf. (erneut geprüft für v2.24, 13.12.2026: unverändert)

## Bewusste Entscheidungen

- **Automatischer Anmeldeschritt 1** (nur Konfigurator): Fehlt der Token, startet `getDeviceList()` beim Öffnen des Konfigurators selbst Schritt 1 (Mail mit Code), höchstens alle 5 Minuten; danach Status „Anmeldung nicht bestätigt“ bis Schritt 2. Bleibt so, ist jetzt in den Modul-Aktivitäten sichtbar.
- **Kein Token-Ablauf**: Ein abgelehnter Token (401) bleibt gespeichert; neue Anmeldung nur manuell. Betrifft nur Konfigurator und „Konfiguration neu laden“, der Gerätebetrieb läuft lokal über MQTT.
- **`ssl_verify` nicht im Formular** (Wunsch des Benutzers): Die Prüfung war früher aus einem nicht mehr bekannten Grund abgeschaltet; die Property erlaubt das schnelle Zurückschalten per `IPS_SetProperty()`. Fehlschläge (curl 58/60/77) landen mit Hinweis auf die Property im Log und in den Modul-Aktivitäten.
- `GetConfigurationForParent()` liefert die Konfiguration des MQTT-Clients unverändert zurück (Ausnahme zu den Review-Richtlinien, s. Kommentar in `ManualReloadConfig()`).

- **15.12.2026, v2.24.1**: Standardprofile über `CommonMaintainVariable()` (CommonStubs `a6483dc`, `StandardProfile2Presentation()`); Schalter „Zustand“ mit eigener Darstellung in `ModuleMaintainVariable()`. WebHooks/OAuth: unverändert (nur Variablenpflege und `libs/local.php` angefasst).

- **15.12.2026, v2.24.2**: Variablenprofile nur noch ohne Darstellungen anlegen (`ApplyChanges()`, `ModuleVarProfileNames()`), IO/Konfigurator ohne `InstallVarProfiles()`; CommonStubs `4d5210d` (`DeleteVarProfiles()`). WebHooks/OAuth: unverändert. Löschfunktion auf ips-prod ohne Folgewarnungen.

## v2.25 (17.12.2026)
- Panel „Protokollierung und Debug“ (Gerät: Meldung bei inaktivem Gateway + Unmaskieren; Konfigurator: Unmaskieren), Experten-Bereiche mit Modul-Informationen, Profil-Anlage in CompleteModuleUpdate nur ohne Darstellungen, Mindestversion 8.0, CommonStubs `2371df2` (u. a. AdjustAction wechselt die Darstellung).
- WebHook-/OAuth-Prüfung: keine WebHooks, kein OAuth.
- Nachtrag (amend): dBm ohne rote Schrift über CommonStubs `7d761d1`.

- **18.12.2026, Nachtrag (`#n`)**: nur `Migrate()` (Voreinstellung `use_presentation` für bestehende Instanzen) und CommonStubs `2d6111f`; an WebHooks/OAuth nichts geändert, keine erneute Prüfung nötig. Auf ips-prod neu geladen, ohne Fehler.

- **18.12.2026, v2.26**: Umstellungsweg vom früheren externen MQTT-Client entfernt (`ConvertSplitter()`, `IsInternalMQTTClient()`), CommonStubs `c4cd0b0`. Keine WebHooks/OAuth. Auf ips-test geprüft (Laden, Formular).
