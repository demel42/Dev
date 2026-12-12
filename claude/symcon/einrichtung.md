# Einrichtung des Benutzers `claude` auf einem Symcon-Rechner

Stand auf `ips-prod` (ermittelt 12.12.2026, eingerichtet ab 27.11.2026). Vorlage für `ips-test` bzw. eine Neuinstallation.

## 1. Benutzer (als root)

```bash
useradd -m -c "Claude AI" -s /bin/bash -G users claude
```

- Kein sudo, keine crontab. Anmeldung bisher per `su - claude` (aus tmux).
- Für den Zugang von `ips-prod` aus: öffentlichen Key von `claude@ips-prod` in `~claude/.ssh/authorized_keys` eintragen (Verzeichnis `700`, Datei `600`).

## 2. Rechte (als root)

```bash
setfacl -R -m u:claude:rwX /var/lib/symcon/modules
find /var/lib/symcon/modules -type d -exec setfacl -d -m u:claude:rwx,o::rx {} +
```

- `rwX` (großes X): Dateien ohne x-Bit, sonst steht die ACL-Maske auf `rwx` und `stat` zeigt `674` (auf ips-prod bei älteren Dateien so, z. B. `CHANGELOG.md` von ScriptDeployment).
- Default-ACL `default:other::r-x`, sonst entstehen neue Dateien mit `666` (umask greift bei Default-ACL nicht).
- Neue Modulordner (z. B. nach Installation über den Store) bekommen die ACL über die Default-ACL von `/var/lib/symcon/modules`.
- `/var/lib/symcon` und `/space/symcon/script-deployment` sind auf ips-prod `777`; die Clones der Pakete gehören root – `claude` braucht dort kein Schreibrecht (Übernahme läuft als Symcon).

## 3. Werkzeuge (als root)

- `php` (CLI) und `git` aus den Paketen.
- `/usr/local/bin/php-cs-fixer` (Phar, root, `755`), z. B. von ips-prod kopieren.

## 4. Claude Code (als claude)

- Installation nach `~/.local/bin/claude` (offizielles Install-Script).
- In `~/.bashrc`: `export PATH="$HOME/.local/bin:$PATH"`
- Anmeldung mit dem PRO-Abo, **kein** `ANTHROPIC_API_KEY` in `.profile`/`.bashrc`.
- `~/.claude/settings.json`:
  ```json
  {
    "theme": "auto",
    "permissions": {
      "allow": [
        "Bash(git -C /home/claude/Dev push)",
        "Bash(git -C /home/claude/Dev push *)"
      ]
    }
  }
  ```
- Connectoren (Symcon-MCP von ips-test, Store-MCP) hängen am claude.ai-Konto, nicht am Rechner.

## 5. Git (als claude)

```bash
git config --global --add url.no_push.pushInsteadOf https://github.com
git config --global --add url.no_push.pushInsteadOf git@github.com:
```

- Beide Werte müssen da sein (Push-Sperre, geprüft im Skill `symcon-modul-start`).
- `safe.directory` global nicht nötig – Git in Modulordnern immer mit `-c safe.directory='*'`.

### GitHub-Zugang
- **ips-prod:** `~/.ssh/id_ed25519_claude` (30.11.2026) mit `~/.ssh/config`:
  ```
  Host github.com
    HostName github.com
    User git
    IdentityFile ~/.ssh/id_ed25519_claude
    IdentitiesOnly yes
  ```
  Der Key hängt am Konto `demel42` (Schreibrecht auf alle Repos; Schutz nur über die Push-Sperre).
- **ips-test:** derselbe Konto-Key (Entscheidung des Benutzers, 12.12.2026: ein globaler Key ist einfacher; ein Deploy-Key nur für `Dev` wäre die engere Alternative).

## 6. Repo `Dev` und Verknüpfungen (als claude)

```bash
git clone git@github.com:demel42/Dev.git ~/Dev
git -C ~/Dev config remote.origin.pushurl git@github.com:demel42/Dev.git   # hebt die Push-Sperre nur hier auf
git -C ~/Dev config user.name 'Ch. Damsky'
git -C ~/Dev config user.email 'demel42@web.de'

mkdir -p ~/.claude/skills ~/.local/bin
ln -s ~/Dev/claude/CLAUDE.md ~/.claude/CLAUDE.md
ln -s ~/Dev/claude/symcon    ~/.claude/symcon
for s in ~/Dev/claude/skills/*; do ln -s "$s" ~/.claude/skills/; done
ln -s ~/Dev/bin/module-version.sh ~/.local/bin/module-version.sh
```

## 7. Prüfen

- `hostname`, `id claude`
- `getfacl -p /var/lib/symcon/modules` (claude + Default-ACL)
- `touch /var/lib/symcon/modules/<Modul>/x && stat -c '%a %U:%G' …/x && rm …/x` → `664`, kein x-Bit
- `ssh -T git@github.com` (bzw. Deploy-Key: `git -C ~/Dev fetch`)
- `git config --global --get-all url.no_push.pushInsteadOf` → beide Werte

## Stand ips-test (12.12.2026)

- Eingerichtet am 06.12.2026 nach diesem Muster (Claude Code, `Dev`, Symlinks, Push-Sperre, `settings.json`).
- GitHub: ebenfalls Konto-Key `id_ed25519_claude` (meldet sich als `demel42`), so gewollt.
- Rechner untereinander: Key `~/.ssh/id_rsa` (Typ ed25519 trotz Name) auf beiden Rechnern, gegenseitig in `authorized_keys`.
- `/var/lib/symcon/modules`: `other::rwx` am 12.12.2026 auf `r-x` korrigiert. Modulordner darunter (197 Verzeichnisse) waren `o+w`, ebenfalls korrigiert (als root `find /var/lib/symcon/modules -path '*/.git' -prune -o -type d -perm -o+w -exec chmod o-w {} +`).
- Einige Dateien mit ACL-Maske `rwx` (`674`), z. B. ScriptDeployment `module.php`/`CHANGELOG.md` – über fix-perms (root).
