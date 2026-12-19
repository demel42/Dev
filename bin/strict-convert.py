#!/usr/bin/env python3
# Hilfsmittel für die Umstellung eines Symcon-Moduls von IPSModule auf IPSModuleStrict.
#
# Aufruf: strict-convert.py [--write] <modul-php> ...
#   ohne --write: nur Bericht
#   mit --write:  Standardfunktionen der Basisklasse umstellen (Datei wird überschrieben –
#                 nur auf Kopien im Scratchpad anwenden, nie direkt im Modulordner)
#
# Bericht: übrige public-Funktionen (Parameter ohne Typ, fehlender Rückgabetyp, alle return-Zeilen),
# Stellen, die bei Strict geprüft werden müssen (Rückgabe von RegisterVariable*/MaintainVariable,
# ConnectParent/RequireParent/ForceParent, SendDataTo*, Hook/OAuth-Funktionen).

import re
import sys

STD = {
    # name: (Parameter-Typen in Reihenfolge, Rückgabetyp)
    'Create': ([], 'void'),
    'ApplyChanges': ([], 'void'),
    'Destroy': ([], 'void'),
    'Migrate': (['string'], 'string'),
    'MessageSink': (['int', 'int', 'int', 'array'], 'void'),
    'RequestAction': (['string', 'mixed'], 'void'),
    'ReceiveData': (['string'], 'string'),
    'ForwardData': (['string'], 'string'),
    'GetConfigurationForParent': ([], 'string'),
    'GetCompatibleParents': ([], 'string'),
    'GetVisualizationTile': ([], 'string'),
    'GetConfigurationForm': ([], 'string'),
}
PROT = {
    'ProcessHookData': 'void',
    'ProcessOAuthData': 'void',
}

FUNC_RE = re.compile(r'^(    (public|protected|private) function (\w+)\(([^)]*)\))(\s*:\s*[\w|?\\]+)?\s*$')


def split_params(p):
    p = p.strip()
    if p == '':
        return []
    return [x.strip() for x in p.split(',')]


def typed(param):
    # "$x", "$x = 1", "int $x", "?int $x = null", "&$x"
    return re.match(r'^[?\w|\\]+\s+&?\$', param) is not None


def add_type(param, t):
    if typed(param):
        return param
    return t + ' ' + param


def body_end(lines, i):
    for j in range(i + 1, len(lines)):
        if lines[j] == '    }':
            return j
    return len(lines) - 1


def main():
    args = sys.argv[1:]
    write = False
    if args and args[0] == '--write':
        write = True
        args = args[1:]
    for path in args:
        src = open(path, encoding='utf-8').read()
        lines = src.split('\n')
        out = []
        report = []
        changed = 0
        for i, line in enumerate(lines):
            m = FUNC_RE.match(line)
            if m is None:
                if re.search(r'^class \w+ extends IPSModule\s*$', line):
                    line = line.replace('extends IPSModule', 'extends IPSModuleStrict')
                    changed += 1
                out.append(line)
                continue
            head, vis, name, params, ret = m.group(1), m.group(2), m.group(3), m.group(4), m.group(5)
            plist = split_params(params)
            if name == '__construct':
                new = line.replace('string $InstanceID', 'int $InstanceID')
                if new != line:
                    changed += 1
                out.append(new)
                continue
            if name == '__destruct':
                out.append(line)
                continue
            if vis == 'public' and name in STD:
                types, rt = STD[name]
                if len(types) == len(plist):
                    plist = [add_type(p, t) for p, t in zip(plist, types)]
                    new = '    public function %s(%s): %s' % (name, ', '.join(plist), rt)
                    if new != line:
                        changed += 1
                    out.append(new)
                    if rt != 'void':
                        end = body_end(lines, i)
                        for k in range(i + 1, end):
                            if re.search(r'\breturn\s*;', lines[k]):
                                report.append('  %s:%d %s(): "return;" in Funktion mit Rückgabe %s' % (path, k + 1, name, rt))
                    continue
                report.append('  %s:%d %s(): Parameterzahl passt nicht (%d statt %d) – von Hand' % (path, i + 1, name, len(plist), len(types)))
                out.append(line)
                continue
            if vis == 'protected' and name in PROT:
                new = '    protected function %s(): %s' % (name, PROT[name])
                if new != line:
                    changed += 1
                out.append(new)
                continue
            out.append(line)
            if vis != 'public':
                continue
            untyped = [p for p in plist if typed(p) == False]
            end = body_end(lines, i)
            rets = []
            for k in range(i + 1, end):
                if re.search(r'\breturn\b', lines[k]):
                    rets.append('%d: %s' % (k + 1, lines[k].strip()))
            if ret is None or untyped:
                report.append('  %s:%d public %s(%s)%s' % (path, i + 1, name, params, ret or ''))
                if untyped:
                    report.append('      Parameter ohne Typ: ' + ', '.join(untyped))
                if ret is None:
                    report.append('      kein Rückgabetyp; return-Zeilen: ' + (' | '.join(rets) if rets else '(keine → void)'))
        for k, line in enumerate(lines):
            if re.search(r'=\s*@?\$this->(RegisterVariable\w*|MaintainVariable)\(|(if|return)\s*\(?\s*@?\$this->(RegisterVariable\w*|MaintainVariable)\(', line):
                report.append('  %s:%d Rückgabe von RegisterVariable*/MaintainVariable genutzt (Strict: bool „neu angelegt“): %s' % (path, k + 1, line.strip()))
            if re.search(r'\$this->(ConnectParent|RequireParent|ForceParent)\(', line):
                report.append('  %s:%d %s' % (path, k + 1, line.strip()))
            if re.search(r'\$this->(RegisterHook|UnregisterHook|CleanupHook|RegisterOAuth|UnregisterOAuth|CleanupOAuth)\(', line):
                report.append('  %s:%d Hook/OAuth → Common…() umbenennen: %s' % (path, k + 1, line.strip()))
            if re.search(r'\$this->SendDataTo(Parent|Children)\(', line):
                report.append('  %s:%d Datenfluss: %s' % (path, k + 1, line.strip()))
        print('%s: %d Standard-Änderungen' % (path, changed))
        for r in report:
            print(r)
        if write and changed:
            open(path, 'w', encoding='utf-8').write('\n'.join(out))


main()
