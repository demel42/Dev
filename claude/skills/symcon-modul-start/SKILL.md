---
name: symcon-modul-start
description: Prüfungen beim ersten Anfassen eines IP-Symcon-Moduls unter /var/lib/symcon/modules – Rechner, Git-Zugang, Modul-Stand gegen Remote, CommonStubs-Stand, Build, offene modulübergreifende Aufgaben. Verwenden, sobald in einer Sitzung zum ersten Mal in einem Modul gearbeitet wird (lesen, ändern, reviewen, committen).
---

# Erstes Anfassen eines Symcon-Moduls

Alle Git-Befehle mit `-c safe.directory='*'` (Verzeichnisse gehören `root`). Im Modulverzeichnis ausführen.

## 1. Umgebung
- Repo `/home/claude/Dev` (Regeln, Skills, Reviews) aktuell? Mit Key: `git -C /home/claude/Dev pull -q --ff-only`; Änderungen am Regelwerk dann ab sofort beachten (Datei neu lesen).
- `hostname` → `ips-prod` oder `ips-test`; auf `ips-prod` besonders vorsichtig.
- SSH-Key für `claude` vorhanden? (`ips-prod`: ja, `~/.ssh/id_ed25519_claude`, meldet sich als `demel42` an, also mit Schreibrechten. Sonst mit `ssh -T git@github.com` prüfen.)
- Mit Key: Push-Sperre prüfen – `git config --global --get-all url.no_push.pushInsteadOf` muss **beide** Werte zeigen (`https://github.com` und `git@github.com:`). Fehlt einer, Bescheid geben (weiteren Wert nur mit `--add` setzen).
- Remote-URLs (auch Submodule in `.git/config` und `.git/modules/*/config`) müssen `https://github.com/…` sein, nicht `git@github.com:…`. Nur maskiert ausgeben: `| sed -E 's#https://[^@]*@#https://***@#g'`.
  - Taucht ein PAT/Token auf (`https://<token>@…`, `ghp_…`, `github_pat_…`): Bescheid geben, ohne den Token auszugeben.

## 2. Modul-Stand gegen Remote
- Mit Key: `git -c safe.directory='*' fetch -q origin`, dann `status -sb` (`behind`?).
- Ohne Key: `git ls-remote https://github.com/demel42/<Repo>.git refs/heads/main` gegen `rev-parse HEAD`.
- Liegt das Modul zurück: **vor jeder Arbeit** Bescheid geben (sonst doppelte Version, Push wird abgewiesen). Fehlende Commits nennen (`log --oneline HEAD..origin/main`, ggf. `diff --stat`), fragen, ob gepullt werden soll; darauf hinweisen, dass der Code sofort live ist.
- Nach Zustimmung nur Fast-Forward: `git -c safe.directory='*' merge --ff-only origin/main`. Danach `php -l`, JSON prüfen, ggf. Reload-Hinweis (`module.json`, öffentliche Funktionen, Properties/Attribute).
- Hat sich dabei der Submodul-Stand geändert: Submodul nur nach eigener Rückfrage nachziehen.
- Lokale Commits (kein Fast-Forward) oder Überschneidung mit offenen Änderungen: nicht selbst zusammenführen, nachfragen (Weg wie bei IntegrityCheck v1.28: Rebase in einem Worktree im Scratchpad, dann `reset --keep`).

## 3. CommonStubs-Stand
- Lokal verändert (`git -C libs/CommonStubs status --short` nicht leer)? → nicht aktualisieren, nachfragen.
- Mit Key: `git -c safe.directory='*' -C libs/CommonStubs fetch -q origin`, dann `log --oneline HEAD..origin/main`.
- Ohne Key: `git ls-remote https://github.com/demel42/CommonStubs.git refs/heads/main` mit `rev-parse HEAD` vergleichen; neue Commits über einen Bare-Clone per HTTPS im Scratchpad (`log --oneline <HEAD>..main`).
- Aktuell: höchstens kurz erwähnen.
- Zurück: **ohne Rückfrage aktualisieren** (Vereinbarung mit dem Benutzer, 07.12.2026: CommonStubs immer aktualisieren, wenn ein Modul angefasst wird); neue Commits nennen:
  - mit Key: `git -c safe.directory='*' -C libs/CommonStubs merge -q --ff-only origin/main`
  - ohne Key: `git -c safe.directory='*' -C libs/CommonStubs fetch -q https://github.com/demel42/CommonStubs.git main && git -c safe.directory='*' -C libs/CommonStubs merge -q --ff-only FETCH_HEAD`, danach `git -c safe.directory='*' -C libs/CommonStubs update-ref -m "fetch via https" refs/remotes/origin/main <sha>` – nur wenn `<sha>` = `ls-remote`-Ergebnis = neuer `HEAD` (sonst meldet `status` fälschlich „ahead“).
  - Submodul steht auf Branch `main` und bleibt dort; kein Fast-Forward möglich → abbrechen, nachfragen.
  - Danach `php -l libs/common.php` und Modul kurz prüfen (sofort live).
  - **Ab dem CommonStubs-Stand mit `IPSModuleStrict`-Unterstützung** (Commit nach `c4cd0b0`, 12/2026) heißen die Hook-/OAuth-Funktionen `CommonRegisterHook()`, `CommonUnregisterHook()`, `CommonCleanupHook()`, `CommonRegisterOAuth()`, `CommonUnregisterOAuth()`, `CommonCleanupOAuth()` – die alten Namen (`RegisterHook()` usw.) gibt es nicht mehr. Module, die sie aufrufen, **im selben Schritt** wie den Fast-Forward umbenennen (sonst Fatal Error, sofort live). Vorher: `grep -n -E '\b(Register|Unregister|Cleanup)(Hook|OAuth)\(' */module.php libs/*.php`.
  - Im offenen CHANGELOG-Eintrag `update submodule CommonStubs` ergänzen, darunter eingerückt die wesentlichen Änderungen.
- **Rest `libs/CommonStubs/.style`**: Seit CommonStubs `463fbb9` (30.11.2026) ohne eigenes `.style`-Submodul; ein Fast-Forward darüber kann `libs/CommonStubs/.style/` nicht löschen, solange dort `.git` und `.php-cs-fixer.php` liegen (`git status` zeigt `? libs/CommonStubs`). Dann `! rm -r libs/CommonStubs/.style` vorschlagen, nicht selbst löschen. Das `.style`-Submodul des Moduls selbst bleibt.

## 4. Build
- `library.json` → `"build"` mit `git -c safe.directory='*' rev-list --count HEAD` vergleichen.
- Richtig: Build = Anzahl Commits, bzw. Anzahl + 1, wenn schon für den nächsten Commit erhöht und noch nicht committet.
- Abweichung: Bescheid geben, nach Rückfrage `GIT_CONFIG_COUNT=1 GIT_CONFIG_KEY_0=safe.directory GIT_CONFIG_VALUE_0='*' module-version.sh build-init`; wird mit dem nächsten Commit veröffentlicht (ggf. eigener Commit `v<version>#<n>`).

## 4a. Mindestversion
- `library.json` → `compatibility.version` unter `8.0`: im Zuge der Arbeit auf `8.0` setzen (Vorgabe des Benutzers, 16.12.2026; Details in `CLAUDE.md`), README (Badge, Voraussetzungen) und CHANGELOG (`Änderung: Mindestversion Symcon 8.0`) mitziehen. Abfragen auf ältere Versionen im Code bleiben.

## 5. Offene Aufgaben, Review, Fachwissen
- Vorhandenes Review lesen: `/home/claude/Dev/reviews/<Modul>.md` (offene Befunde nennen).
- `~/.claude/symcon/todo.md` nach dem Modulnamen durchsuchen; Treffer nennen und die Umsetzung vorschlagen (im Rahmen der normalen Versions-/Commit-Regeln). Abschnitt „Erst ganz zum Schluss“ nicht vorschlagen.
- `~/.claude/symcon/wissen.md` lesen, bevor am Code gearbeitet wird.
- Projekt-Memory des Moduls beachten.
