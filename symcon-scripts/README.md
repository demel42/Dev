# Symcon-Scripts (Spiegel)

Kopie der Symcon-Scripts (`/var/lib/symcon/scripts/*.ips.php`, nur oberste Ebene) je Rechner unter `<hostname>/`.
Die Scripts selbst sind nicht versioniert; dieser Spiegel ist die Historie.

- Aktualisieren: `~/Dev/bin/symcon-scripts-sync.sh ["Commit-Message"]` – kopiert und committet (kein Push).
- **Vor jeder Änderung an einem Script** spiegeln, damit der Vorher-Stand festgehalten ist; danach erneut spiegeln.
- Enthält Zugangsdaten im Klartext → nur in diesem privaten Repo.
- Nicht gespiegelt: Ablaufpläne (`*.ips.json`), Unterverzeichnisse (`jpgraph/`, `deleted/`), `__generated.inc.php`.
- Reviews: `~/Dev/reviews/scripts/`.
