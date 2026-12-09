# Symcon-Scripts (Spiegel)

Kopie der Symcon-Scripts (`/var/lib/symcon/scripts/*.ips.php` und Ablaufpläne `*.ips.json`, nur oberste Ebene, dazu `__autoload.php`) je Rechner unter `<hostname>/`.
Die Scripts selbst sind nicht versioniert; dieser Spiegel ist die Historie.

- Aktualisieren: `~/Dev/bin/symcon-scripts-sync.sh ["Commit-Message"]` – kopiert und committet (kein Push).
- **Zu Beginn jeder Sitzung, vor jeder Analyse und vor jeder Änderung** spiegeln – die Scripts ändern sich laufend (lebendes System), damit der Vorher-Stand festgehalten ist; danach erneut spiegeln.
- **Ändern eines Scripts**: Benutzer schließt es vorher im Editor der Konsole (ein offener Editor überschreibt die Datei beim Ausführen/Speichern mit dem alten Stand; kein Reload, nur Schließen und neu Öffnen). Kopie im Scratchpad bearbeiten, `php -l`, `cat kopie > datei` (Verzeichnis für `claude` nur `r-x`, Dateien `rw-`). Symcon übernimmt die Änderung sofort.
- Testscript: 14774 (46344 = Generator der Ablaufpläne für die Gruppenschaltung).
- Enthält Zugangsdaten im Klartext → nur in diesem privaten Repo.
- Nicht gespiegelt: Unterverzeichnisse (`jpgraph/`, `deleted/`), `__generated.inc.php`.
- Katalog (statisch, nur aus den Dateien): `php ~/Dev/bin/symcon-scripts-catalog.php ~/Dev/symcon-scripts/<hostname> /space/symcon/script-deployment > ~/Dev/symcon-scripts/katalog-<hostname>.md` – Paket/Name/Ort aus ScriptDeployment (per Inhalt zugeordnet), Helfer, Funktionen samt Verwendung, Script-Aufrufe, IDs je Script. Name, Baum-Pfad, Ereignisse folgen mit MCP-Zugang (ips-prod ab Symcon 9.1).
- Test-Scripts (Kategorie 24369, nicht prüfen): `~/Dev/bin/symcon-scripts-testlist.py > ~/Dev/symcon-scripts/test-<hostname>.txt` (liest nur die Baumstruktur aus `settings.json`); der Katalog kennzeichnet sie (Spalte „Test“). Vor Katalog/Analyse neu erzeugen.
- Aktionen gegen ihr Ziel prüfen (Konsole: „Aktion passt nicht zum Ziel“): `~/Dev/bin/symcon-action-check.py [-a]` – Ereignisse, Wochenpläne, Ablaufpläne, Instanz-Konfigurationen; liest nur, ändert nichts. Bei Gelegenheit laufen lassen, v. a. nach Umstellungen von Profil auf Darstellung.
- Reviews: `~/Dev/reviews/scripts/`.

## Regeln

- Systemspezifische Angaben (IPs, Hosts, Benutzer, Passwörter, Tokens …) gehören in die zentrale Konfiguration 36325 (`GetLocalConfig()`), nicht in einzelne Scripts – gilt für produktiv genutzte Scripts; Probier-Scripts dürfen Details enthalten. Offene Fundstellen: `~/Dev/reviews/scripts/lokale-konfiguration.md`.
- Objekt-IDs: in Ereignis-/Aktions-Scripts in Ordnung; Scripts mit übergreifender Bedeutung (v. a. die der ScriptDeployment-Pakete, die verteilt werden) ohne feste IDs – über `GetLocalConfig()`.
- 36325 wird per `__autoload.php` in jedes Script geladen: Fehler dort legen alle Scripts lahm. Wichtigstes Hilfs-Script: 15814 (`GLOBAL_HELPER`).
