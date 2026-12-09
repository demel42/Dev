#!/usr/bin/env python3
# Ermittelt die Scripts unterhalb der Kategorie „Test“ (nicht produktiv, nicht prüfen)
# aus /var/lib/symcon/settings.json – liest nur die Baumstruktur (parentID, type).
#
#   symcon-scripts-testlist.py [Kategorie-ID] > ~/Dev/symcon-scripts/test-<hostname>.txt

import datetime
import json
import sys

root = int(sys.argv[1]) if len(sys.argv) > 1 else 24369
objs = json.load(open('/var/lib/symcon/settings.json'))['objects']


def parent(i):
    return objs.get(f'ID{i}', {}).get('parentID', 0)


ids = []
for key, o in objs.items():
    if o.get('type') != 3:  # 3 = Script
        continue
    i = int(key[2:])
    p = parent(i)
    while p:
        if p == root:
            ids.append(i)
            break
        p = parent(p)

print(f'# Scripts unter Kategorie {root} „Test“ (nicht produktiv, nicht prüfen) – Stand {datetime.date.today():%d.%m.%Y}')
for i in sorted(ids):
    print(i)
