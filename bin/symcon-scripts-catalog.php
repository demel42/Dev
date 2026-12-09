<?php

declare(strict_types=1);

// Statischer Katalog der gespiegelten Symcon-Scripts (nur aus den Dateien,
// ohne Laufzeitdaten wie Name, Baum-Pfad, Ereignisse).
//
//   php symcon-scripts-catalog.php <spiegel-ordner> [<script-deployment-ordner>] > katalog.md
//
// Mit dem ScriptDeployment-Ordner (z. B. /space/symcon/script-deployment) werden
// die Scripts der Pakete per Inhalt zugeordnet (Paket, Name, Ort aus
// <paket>/clone/dictionary.json).
//
// Basis: __autoload.php -> "Basisfunktionen" (GetLocalConfig) -> *_HELPER.

$dir = rtrim($argv[1] ?? '', '/');
if ($dir == '' || is_dir($dir) == false) {
    fwrite(STDERR, "Aufruf: php symcon-scripts-catalog.php <spiegel-ordner>\n");
    exit(1);
}

$deployDir = rtrim($argv[2] ?? '', '/');

// Scripts unter der Kategorie „Test“ (test-<hostname>.txt neben dem Spiegel-Ordner)
$testIDs = [];
$testFile = dirname($dir) . '/test-' . basename($dir) . '.txt';
if (is_file($testFile)) {
    foreach (file($testFile) as $l) {
        if (preg_match('/^\s*(\d+)\s*$/', $l, $m) === 1) {
            $testIDs[(int) $m[1]] = true;
        }
    }
}

$files = glob($dir . '/*.ips.php');
sort($files, SORT_NATURAL);

$src = [];
foreach ($files as $f) {
    $id = (int) basename($f, '.ips.php');
    $src[$id] = (string) file_get_contents($f);
}

// Zuordnung zu ScriptDeployment-Paketen per Inhalt
$deploy = [];   // id => [paket, name, ort]
$deployCount = [];
if ($deployDir != '' && is_dir($deployDir)) {
    $norm = fn (string $c) => sha1(trim(str_replace("\r\n", "\n", $c)));
    $byHash = [];
    foreach ($src as $id => $code) {
        $byHash[$norm($code)][] = $id;
    }
    foreach (glob($deployDir . '/*/clone/dictionary.json') as $dictFile) {
        $pkg = basename(dirname(dirname($dictFile)));
        $dict = @json_decode((string) file_get_contents($dictFile), true);
        if ($dict == false) {
            continue;
        }
        foreach ((array) ($dict['files'] ?? []) as $e) {
            $fn = dirname($dictFile) . '/files/' . ($e['filename'] ?? '');
            if (is_file($fn) == false) {
                continue;
            }
            $ids = $byHash[$norm((string) file_get_contents($fn))] ?? [];
            foreach ($ids as $id) {
                $deploy[$id] = [$pkg, (string) ($e['name'] ?? ''), (string) ($e['location'] ?? ''), count($ids) > 1];
            }
            $deployCount[$pkg] = ($deployCount[$pkg] ?? 0) + (count($ids) > 0 ? 1 : 0);
        }
    }
}

// Code ohne Kommentare und Strings (für Funktionsaufrufe/IDs)
function strip_code(string $code): string
{
    $out = '';
    foreach (token_get_all($code) as $t) {
        if (is_array($t)) {
            if (in_array($t[0], [T_COMMENT, T_DOC_COMMENT, T_INLINE_HTML], true)) {
                $out .= ' ';
                continue;
            }
            if ($t[0] == T_CONSTANT_ENCAPSED_STRING) {
                $out .= "''";
                continue;
            }
            $out .= $t[1];
        } else {
            $out .= $t;
        }
    }
    return $out;
}

// Konfiguration aus der Basis (GetLocalConfig)
$autoload = @file_get_contents($dir . '/__autoload.php');
$baseID = 0;
if ($autoload != false && preg_match('/\$scriptID\s*=\s*(\d+)/', $autoload, $m) === 1) {
    $baseID = (int) $m[1];
}
$helperMap = [];   // IDENT => ID
$objectMap = [];
if (isset($src[$baseID])) {
    if (preg_match('/\$script_map\s*=\s*\[(.*?)\];/s', $src[$baseID], $m) === 1) {
        preg_match_all("/'(\w+)'\s*=>\s*(\d+)/", $m[1], $mm, PREG_SET_ORDER);
        foreach ($mm as $x) {
            $helperMap[$x[1]] = (int) $x[2];
        }
    }
    if (preg_match('/\$object_map\s*=\s*\[(.*?)\];/s', $src[$baseID], $m) === 1) {
        preg_match_all("/'(\w+)'\s*=>\s*(\d+)/", $m[1], $mm, PREG_SET_ORDER);
        foreach ($mm as $x) {
            $objectMap[$x[1]] = (int) $x[2];
        }
    }
}
$helperByID = array_flip($helperMap);

$info = [];
$funcOwner = [];   // funktion (lower) => [id, Name]
foreach ($src as $id => $code) {
    $plain = strip_code($code);
    $i = [
        'lines'    => substr_count($code, "\n") + 1,
        'hint'     => '',
        'helpers'  => [],
        'config'   => [],
        'funcs'    => [],
        'run'      => [],
        'ids'      => [],
        'ips'      => [],
        'echo'     => false,
        'sema'     => false,
    ];
    // erster Kommentar als Hinweis
    if (preg_match('#^\s*(?://|\#)\s*(.+)$#m', $code, $m) === 1) {
        $i['hint'] = trim($m[1]);
    }
    preg_match_all("/GetLocalConfig\(\s*'([^']+)'\s*\)/", $code, $m);
    foreach (array_unique($m[1]) as $ident) {
        if (isset($helperMap[$ident]) && preg_match("/(require|include)(_once)?\s+IPS_GetScriptFile\(\s*GetLocalConfig\(\s*'" . preg_quote($ident, '/') . "'/", $code) === 1) {
            $i['helpers'][] = $ident;
        } else {
            $i['config'][] = $ident;
        }
    }
    preg_match_all('/^\s*function\s+(\w+)\s*\(/m', $code, $m);
    $i['funcs'] = $m[1];
    foreach ($m[1] as $fn) {
        $funcOwner[strtolower($fn)][] = $id;
    }
    preg_match_all('/IPS_RunScript\w*\s*\(\s*(\d{5})\b/', $plain, $m);
    $i['run'] = array_values(array_unique(array_map('intval', $m[1])));
    preg_match_all('/(?<![\w.$])([1-5]\d{4})(?![\w.])/', $plain, $m);
    $ids = array_values(array_unique(array_map('intval', $m[1])));
    sort($ids);
    $i['ids'] = $ids;
    foreach (['SENDER', 'VARIABLE', 'VALUE', 'OLDVALUE', 'EVENT', 'TARGET', 'INSTANCE', 'THREAD', 'ACTION'] as $k) {
        if (strpos($code, "\$_IPS['" . $k . "']") !== false) {
            $i['ips'][] = $k;
        }
    }
    $i['echo'] = preg_match('/\b(echo|print_r|var_dump)\b/', $plain) === 1;
    $i['sema'] = strpos($plain, 'IPS_SemaphoreEnter') !== false;
    $info[$id] = $i;
}

// Nutzung der Funktionen aus Bibliotheks-Scripts
$libIDs = array_values(array_filter(array_keys($info), fn ($id) => count($info[$id]['funcs']) > 0));
$usage = [];       // funktion => [id ...]
foreach ($src as $id => $code) {
    $plain = strip_code($code);
    preg_match_all('/(?<![\w>$:])(\w+)\s*\(/', $plain, $m);
    foreach (array_unique(array_map('strtolower', $m[1])) as $fn) {
        if (isset($funcOwner[$fn])) {
            $usage[$fn][] = $id;
        }
    }
}

// Wer bindet welchen Helfer ein
$includedBy = [];
foreach ($info as $id => $i) {
    foreach ($i['helpers'] as $h) {
        $includedBy[$helperMap[$h]][] = $id;
    }
}
$runBy = [];
foreach ($info as $id => $i) {
    foreach ($i['run'] as $t) {
        $runBy[$t][] = $id;
    }
}

$fmtIDs = function (array $ids, int $max = 12): string {
    if (count($ids) == 0) {
        return '–';
    }
    $s = implode(', ', array_slice($ids, 0, $max));
    if (count($ids) > $max) {
        $s .= ' … (' . count($ids) . ')';
    }
    return $s;
};

$out = [];
$out[] = '# Katalog Symcon-Scripts (statisch)';
$out[] = '';
$out[] = 'Erzeugt am ' . date('d.m.Y H:i') . ' aus `' . $dir . '` mit `bin/symcon-scripts-catalog.php` – nur aus den Dateien; Namen, Baum-Pfad, Ereignisse und Ausführungszeiten fehlen noch (erst mit MCP-Zugang auf ips-prod).';
$out[] = '';
$out[] = '- Scripts: ' . count($info) . ', Zeilen gesamt: ' . array_sum(array_column($info, 'lines'));
$out[] = '- Einstieg: `__autoload.php` → Basisfunktionen ' . ($baseID != 0 ? $baseID : '?') . ' (`GetLocalConfig()`)';
$out[] = '- Scripts mit eigenen Funktionen: ' . count($libIDs);
if ($deployDir != '') {
    $parts = [];
    foreach ($deployCount as $pkg => $n) {
        $parts[] = $pkg . ' ' . $n;
    }
    $out[] = '- Unter Kategorie „Test“ (nicht produktiv, nicht prüfen): ' . count(array_intersect_key($testIDs, $info)) . ' (Spalte „Test“ = T; Liste: `' . basename($testFile) . '`)';
    $out[] = '- Per Inhalt ScriptDeployment-Paketen zugeordnet: ' . count($deploy) . ' (' . implode(', ', $parts) . '); übrige = lokale Scripts (Ereignis-/Aktions-, Probier-Scripts …) oder vom Paket abweichend';
}
$out[] = '';

$out[] = '## Helfer (aus `GetLocalConfig`)';
$out[] = '';
$out[] = '| Ident | ID | existiert | Zeilen | Funktionen | eingebunden von |';
$out[] = '|---|---|---|---|---|---|';
foreach ($helperMap as $ident => $hid) {
    $ex = isset($info[$hid]) ? 'ja' : '**nein**';
    $out[] = '| ' . $ident . ' | ' . $hid . ' | ' . $ex . ' | ' . ($info[$hid]['lines'] ?? '–') . ' | ' . count($info[$hid]['funcs'] ?? []) . ' | ' . count($includedBy[$hid] ?? []) . ' |';
}
$out[] = '';

$out[] = '## Funktionen der Bibliotheks-Scripts';
$out[] = '';
$out[] = 'Verwendung = Anzahl anderer Scripts, die die Funktion aufrufen (ohne das definierende Script). „0“ heißt nur: statisch nicht gefunden (z. B. Aufruf per String).';
$out[] = '';
foreach ($libIDs as $lid) {
    $name = $helperByID[$lid] ?? ($lid == $baseID ? 'Basisfunktionen' : '');
    if (isset($deploy[$lid])) {
        $name .= ($name != '' ? ' – ' : '') . $deploy[$lid][1] . ' (' . $deploy[$lid][0] . ')';
    }
    $out[] = '### ' . $lid . ($name != '' ? ' – ' . $name : '');
    $out[] = '';
    $parts = [];
    foreach ($info[$lid]['funcs'] as $fn) {
        $users = array_values(array_diff($usage[strtolower($fn)] ?? [], [$lid]));
        $parts[] = '`' . $fn . '` (' . count($users) . ')';
    }
    $out[] = implode(', ', $parts);
    $dups = [];
    foreach ($info[$lid]['funcs'] as $fn) {
        $owners = $funcOwner[strtolower($fn)];
        if (count($owners) > 1) {
            $dups[] = '`' . $fn . '` auch in ' . implode(', ', array_diff($owners, [$lid]));
        }
    }
    if (count($dups) > 0) {
        $out[] = '';
        $out[] = 'Mehrfach definiert: ' . implode('; ', $dups);
    }
    $out[] = '';
}

$out[] = '## Script-Aufrufe (`IPS_RunScript*`)';
$out[] = '';
foreach ($runBy as $t => $callers) {
    $out[] = '- ' . $t . ($helperByID[$t] ?? '') . (isset($info[$t]) ? '' : ' (**keine Datei**)') . ' ← ' . implode(', ', array_unique($callers));
}
$out[] = '';

$out[] = '## Alle Scripts';
$out[] = '';
$out[] = 'Spalten: Helfer = eingebundene `*_HELPER`; Konfig = weitere `GetLocalConfig`-Idents; `$_IPS` = verwendete Schlüssel (Hinweis auf Auslöser); IDs = Zahlen 10000–59999 im Code (vermutlich Objekt-IDs); Sem = `IPS_SemaphoreEnter`; Ausg = `echo`/`print_r`/`var_dump`.';
$out[] = '';
$out[] = '| ID | Test | Paket | Name / Ort | Zeilen | Hinweis | Helfer | Konfig | `$_IPS` | Fkt | IDs | Sem | Ausg |';
$out[] = '|---|---|---|---|---|---|---|---|---|---|---|---|---|';
foreach ($info as $id => $i) {
    $short = array_map(fn ($h) => preg_replace('/_HELPER$/', '', $h), $i['helpers']);
    $hint = str_replace('|', '\\|', (preg_match('/^.{0,50}/u', $i['hint'], $hm) === 1 && $hm[0] != $i['hint'] ? $hm[0] . '…' : $i['hint']));
    $d = $deploy[$id] ?? null;
    $dName = $d != null ? str_replace('|', '\\|', $d[1] . ' · ' . str_replace('Scripte\\', '', $d[2])) . ($d[3] ? ' (mehrdeutig)' : '') : '';
    $out[] = '| ' . $id . ' | ' . (isset($testIDs[$id]) ? 'T' : '') . ' | ' . ($d[0] ?? '') . ' | ' . $dName . ' | ' . $i['lines'] . ' | ' . $hint . ' | ' . implode(', ', $short) . ' | ' . str_replace('|', '\\|', implode(', ', $i['config'])) . ' | ' . implode(', ', $i['ips']) . ' | ' . count($i['funcs']) . ' | ' . $fmtIDs($i['ids'], 6) . ' | ' . ($i['sema'] ? 'x' : '') . ' | ' . ($i['echo'] ? 'x' : '') . ' |';
}
$out[] = '';

echo implode("\n", $out);
