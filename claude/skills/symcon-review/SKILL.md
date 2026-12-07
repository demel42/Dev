---
name: symcon-review
description: Review eines IP-Symcon-Moduls durchführen und im privaten Repo (~/Dev/reviews/<Modul>.md) festhalten – inklusive der modulübergreifenden Prüfpunkte (Geheimnisse im Debug, WebHooks, OAuth). Verwenden, wenn der Benutzer ein Review möchte oder ein Modul gründlich prüfen lässt.
---

# Review eines Symcon-Moduls

Vorher Skill `symcon-modul-start` abarbeiten, falls noch nicht geschehen.

## Review-Datei `/home/claude/Dev/reviews/<Modul>.md`
- Liegt im **privaten** Repo `demel42/Dev`, nicht im Modul (`docs/REVIEW.md` war öffentlich und verriet offene Schwachstellen). Dateiname = Name des Modul-Repos, z. B. `IPSymconNetatmoSecurity.md`.
- Nach dem Review in `Dev` committen und pushen (eigenständig erlaubt).
- Hat das Modul noch eine `docs/REVIEW.md`: Inhalt übernehmen, Entfernen vorschlagen (siehe `todo.md`).
- Kurz gefasst, nur das Wichtigste: Zeitpunkt des letzten Reviews (mindestens das), geprüfter Stand, Befunde mit Status, bewusste Entscheidungen.
- Gibt es die Datei schon: aktualisieren und herauskürzen, was nicht mehr relevant ist.

## Feste Prüfpunkte
- **Geheimnisse im Debug**: `SendDebug()`-Ausgaben von URL, Header, Postdata, Token-Antworten, Zugangsdaten über `MaskSecrets()` leiten (setzt CommonStubs ≥ `3f10864` voraus) und `GetInformationFormAction(true)` setzen. Als Befund aufnehmen. Funktionsweise: `~/.claude/symcon/wissen.md`.
  - **Sonderfälle dem Benutzer ausdrücklich zeigen**, damit individuell entschieden werden kann: Werte ohne erkennbaren Feldnamen (Token im URL-Pfad, `user:pass` allein, Dyson `Attribute("Auth")` falls kein JSON) → `$secrets`; Cookie-Listen als Array (`[0] => name=wert`) → normal nur die Namen, vollständig nur bei aktivem „Geheimnisse anzeigen“ (Muster FiatUconnect, siehe `wissen.md`); OAuth-`code` und eigene Namen wie `pin` → `$fields`; Feldnamen, die fälschlich passen und Debug-Informationen verdecken (`auth`/`pass` als Teilwort); Ausgaben, die nur mit Klartext sinnvoll sind (z. B. Prüfung von Signatur/HMAC).
- **Geheimnisse im Log**: `LogMessage()`-Ausgaben (v. a. bei HTTP-Fehlern) ohne Key/Token/Header/Postdata/Antworten – reduziert ausgeben (z. B. URL ohne Query), **nicht** über `MaskSecrets()` (liefert bei eingeschaltetem Raw-Debug Klartext, das Log ist dauerhaft). Muster: OpenWeatherMap (`$base_url`). Stand: `~/.claude/symcon/todo.md`.
- **WebHooks** (Module mit `RegisterHook()`, ebenso der OAuth-Rückruf `ProcessOAuthData()` – auch der ist über Connect von außen erreichbar; z. B. darf ein Aufruf ohne/mit ungültigem `code` keine bestehende Anmeldung verwerfen): Authentifizierung bzw. Signatur je Hook, Pfad-Traversal bei Dateiausgabe, Ausgabe interner Daten, Eingaben, die Aktionen oder Statusänderungen auslösen, Verhalten bei deaktivierter Instanz, Größe/Format der Eingaben. Visu-Hooks dürfen nicht durch Login je Aufruf behindert werden. Ungeschützter aktiver Hook → fette Warnung oben im Formular. Details und Stand: `~/.claude/symcon/todo.md` (Abschnitt WebHooks).
- **Aufräumen in `Destroy()`**: `CleanupHook()` bei `RegisterHook()`, `CleanupOAuth()` bei `ProcessOAuthData()` (Muster in `wissen.md`).
- **OAuth-state** bei eigenem OAuth-Callback-Hook: `GetOAuthState()`/`CheckOAuthState()`/`ClearOAuthState()`.
- **Splitter mit Push-IO**: Reaktion auf IO-Fehler in `MessageSink()` (siehe `todo.md`).
- **Timer bei Neustart**: Zustand, der einen Neustart überdauern muss, in `ApplyChanges()`/`KR_READY` wiederherstellen.
- **Code-Stil** gemäß `CLAUDE.md` (Negation, `json_decode`-Muster, `??`).
- Mindestversion im README = `compatibility.version`.
- Nach dem Review: Erledigtes in `~/.claude/symcon/todo.md` austragen bzw. das Modul dort als erledigt führen.
