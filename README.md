# Dev

Privates Arbeitsmaterial zur Entwicklung der IP-Symcon-Module (nicht öffentlich).

- `reviews/<Modul>.md` – Review-Ergebnisse je Modul (früher `docs/REVIEW.md` im Modul-Repo)
- `claude/` – zentrale Anweisungen für Claude Code; per Symlink eingebunden:
  - `~/.claude/CLAUDE.md` → `claude/CLAUDE.md`
  - `~/.claude/skills/symcon-*` → `claude/skills/symcon-*`
  - `~/.claude/symcon` → `claude/symcon`
- `bin/module-version.sh` – Version/Build/Datum der Module setzen
  (bei `claude` Symlink aus `~/.local/bin`, bei `root` geprüfte Kopie in `/root/bin`)
