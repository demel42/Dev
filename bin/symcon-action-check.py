#!/usr/bin/env python3
# Systemweite Prüfung: passen die konfigurierten Aktionen (noch) zu ihrem Ziel?
#
# Symcon prüft die Einschränkungen („restrictions“) einer Aktion nur beim Auswählen in der
# Konsole; IPS_RunAction() führt sie trotzdem aus. Ändert sich später das Ziel (z. B. Wechsel
# von Variablenprofil auf Darstellung), meldet die Konsole „Aktion passt nicht zum Ziel“.
#
# Liest nur: /var/lib/symcon/settings.json (Struktur: Objekte, Profile), die Ablaufpläne
# /var/lib/symcon/scripts/*.ips.json und die Aktions-Definitionen (actions/*.json von Symcon
# und den Modulen). Ändert nichts.
#
#   symcon-action-check.py [-a]      -a: auch passende Aktionen ausgeben
#
# Grenzen: Symcon prüft intern; nachgebildet sind objectType, variableType, moduleID,
# requestAction, presentation, profileIsEnum, profileIsPercentage, profilesInclude/-Exclude.
# Systemprofile („~…“) stehen nicht in settings.json – dafür ist eine kleine Liste hinterlegt,
# sonst wird die Profil-Prüfung übersprungen („?“).

import glob
import json
import os
import sys

SHOW_ALL = '-a' in sys.argv
BASE = '/var/lib/symcon'
LEGACY = '{4153A8D4-5C33-C65F-C1F3-7B61AAF99B1C}'   # Darstellung „Variablenprofil (Legacy)“
PRES_ENUM = '{52D9E126-D7D2-2CBB-5E62-4CF7BA7C5D82}'  # Darstellung „Aufzählung“
STATUSVAR = '{E616C2B2-A827-1712-4AE0-841C57B3DD74}'  # Aktion „Statusvariable schalten“

# Systemprofile: (ist Aufzählung, ist Prozent)
SYS_PROFILES = {
    '~Switch': (True, False), '~Alert': (True, False), '~Alert.Reversed': (True, False),
    '~Window': (True, False), '~Window.Reversed': (True, False), '~Door': (True, False),
    '~Presence': (True, False), '~Motion': (True, False), '~Lock': (True, False),
    '~Intensity.100': (False, True), '~Intensity.1': (False, True), '~Intensity.255': (False, True),
    '~Shutter': (False, True), '~Shutter.Reversed': (False, True), '~Valve': (False, True),
    '~Battery.100': (False, True), '~Humidity': (False, False), '~Temperature': (False, False),
}

settings = json.load(open(f'{BASE}/settings.json'))
objs = settings['objects']
profiles = settings.get('profiles', {})

# Aktions-Definitionen
defs = {}
for f in glob.glob('/usr/share/symcon/actions/*.json') + glob.glob(f'{BASE}/modules/*/actions/*.json') + glob.glob(f'{BASE}/modules/*/*/actions/*.json'):
    try:
        d = json.load(open(f))
        defs[d['id']] = (d.get('caption', os.path.basename(f)), d.get('restrictions') or {}, f)
    except Exception:
        pass

test_ids = set()
for f in glob.glob(os.path.expanduser('~/Dev/symcon-scripts/test-*.txt')):
    test_ids |= {int(l) for l in open(f) if l.strip().isdigit()}


def obj(i):
    return objs.get(f'ID{i}')


def path(i):
    p = []
    while i:
        o = obj(i) or {}
        p.append(o.get('name', '?'))
        i = o.get('parentID', 0)
    return '\\'.join(reversed(p))


def under_test(i):
    while i:
        if i in test_ids or i == 24369:
            return True
        i = (obj(i) or {}).get('parentID', 0)
    return False


def child_by_ident(parent, ident):
    for k, o in objs.items():
        if o.get('parentID') == parent and o.get('ident') == ident:
            return int(k[2:])
    return 0


def profile_info(name):
    if name == '':
        return (False, False)
    if name in profiles:
        p = profiles[name]
        enum = len(p.get('associations') or []) > 0
        pct = p.get('type') in (1, 2) and p.get('suffix', '').strip() == '%'
        return (enum, pct)
    return SYS_PROFILES.get(name)  # None = unbekannt


def check(action_id, target):
    """liefert Liste der verletzten Einschränkungen ('' = passt), oder None (keine Definition)"""
    if action_id not in defs:
        return None
    r = defs[action_id][1]
    o = obj(target)
    if o is None:
        return [f'Ziel {target} existiert nicht']
    bad = []
    otype = o.get('type')
    if 'objectType' in r and otype not in r['objectType']:
        return [f'Objekttyp {otype} statt {r["objectType"]}']
    d = o.get('data', {})
    if otype == 1:
        if 'moduleID' in r and d.get('moduleID') not in r['moduleID']:
            bad.append('anderes Modul')
        return bad
    if otype != 2:
        return bad
    vtype = d.get('type')
    if 'variableType' in r and vtype not in r['variableType']:
        bad.append(f'Variablentyp {vtype} statt {r["variableType"]}')
    if r.get('requestAction'):
        ca = d.get('customAction', 0)
        has = (ca > 1) or (ca == 0 and d.get('action', 0) > 0)
        if has is False:
            bad.append('keine Aktion an der Variablen')
    pres = ((d.get('customPresentation') or {}).get('PRESENTATION')
            or (d.get('presentation') or {}).get('PRESENTATION') or LEGACY)
    if 'presentation' in r and pres not in r['presentation']:
        bad.append(f'Darstellung {pres[1:9]} nicht erlaubt')
    if pres == LEGACY:
        prof = d.get('customProfile') or d.get('profile') or ''
        info = profile_info(prof)
        if info is None:
            if 'profileIsEnum' in r or 'profileIsPercentage' in r:
                bad.append(f'? Profil {prof} unbekannt')
        else:
            if 'profileIsEnum' in r and r['profileIsEnum'] != info[0]:
                bad.append(f'Profil {prof}: Aufzählung={info[0]}')
            if 'profileIsPercentage' in r and r['profileIsPercentage'] != info[1]:
                bad.append(f'Profil {prof}: Prozent={info[1]}')
        if 'profilesInclude' in r and prof not in r['profilesInclude']:
            bad.append(f'Profil {prof} nicht enthalten')
        if 'profilesExclude' in r and prof in r['profilesExclude']:
            bad.append(f'Profil {prof} ausgeschlossen')
    else:
        # neue Darstellung: kein Profil; Aufzählung nur bei Darstellung „Aufzählung“
        if 'profileIsEnum' in r and r['profileIsEnum'] != (pres == PRES_ENUM) and 'presentation' not in r:
            bad.append(f'Darstellung {pres[1:9]}: Aufzählung={pres == PRES_ENUM}')
        if r.get('profileIsPercentage') is True and 'presentation' not in r:
            bad.append(f'? Darstellung {pres[1:9]}: Prozent unklar')
    return bad


results = []


def visit(node, owner, where, default_target):
    """sucht rekursiv Aktionen {actionID, parameters|actionParameters}"""
    if isinstance(node, dict):
        aid = node.get('actionID')
        params = node.get('parameters', node.get('actionParameters'))
        if isinstance(aid, str) and aid.startswith('{') and isinstance(params, dict):
            t = params.get('TARGET')
            if t in (None, 0, -1):
                t = default_target
            if aid == STATUSVAR and isinstance(params.get('ACTION'), str):
                # innere Aktion zielt auf die Statusvariable mit IDENT unterhalb TARGET
                inner = json.loads(params['ACTION'])
                sv = child_by_ident(params.get('TARGET', 0), params.get('IDENT', ''))
                if sv:
                    results.append((owner, where, inner['actionID'], sv, check(inner['actionID'], sv)))
            elif t:
                results.append((owner, where, aid, t, check(aid, t)))
        for v in node.values():
            visit(v, owner, where, default_target)
    elif isinstance(node, list):
        for v in node:
            visit(v, owner, where, default_target)
    elif isinstance(node, str) and '"actionID"' in node:
        try:
            visit(json.loads(node), owner, where, default_target)
        except Exception:
            pass


for key, o in objs.items():
    i = int(key[2:])
    t = o.get('type')
    d = o.get('data', {})
    if t == 4:  # Ereignis: Ziel = Elternobjekt
        visit(d, i, 'Wochenplan' if d.get('scheduleActions') else 'Ereignis', o.get('parentID', 0))
    elif t == 1:  # Instanz (Konfiguration)
        visit(d.get('configuration', {}), i, 'Instanz', 0)

for f in glob.glob(f'{BASE}/scripts/*.ips.json'):
    i = int(os.path.basename(f).split('.')[0])
    try:
        visit(json.load(open(f)), i, 'Ablaufplan', 0)
    except Exception:
        pass

seen = set()
n_bad = n_unk = n_ok = 0
for owner, where, aid, tgt, bad in sorted(results, key=lambda x: (x[0], x[3])):
    k = (owner, aid, tgt)
    if k in seen:
        continue
    seen.add(k)
    test = ' [Test]' if under_test(owner) else ''
    cap = defs.get(aid, ('?',))[0]
    if bad is None:
        n_unk += 1
        continue
    if bad == []:
        n_ok += 1
        if SHOW_ALL is False:
            continue
        state = 'ok  '
    elif all(b.startswith('?') for b in bad):
        state = '?   '
    else:
        state = 'FEHL'
        n_bad += 1
    print(f'{state} {owner} {where:10} {path(owner)[:60]}{test}')
    print(f'       {aid[1:9]} {cap} → {tgt} {path(tgt)[:60]}' + ('' if bad == [] else '  ⇒ ' + '; '.join(bad)))

print(f'\npasst nicht: {n_bad}, passt: {n_ok}, ohne Definition (z. B. Kern-Aktionen ohne JSON): {n_unk}')
