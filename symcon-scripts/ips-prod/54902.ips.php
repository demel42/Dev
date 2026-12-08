<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

function DecodeDuration($s)
{
    $map = [
        [
            'part'    => 'seconds',
            'pattern' => '/(\d+)s/i',
            'factor'  => 1,
        ],
        [
            'part'    => 'minutes',
            'pattern' => '/(\d+)m/i',
            'factor'  => 60,
        ],
        [
            'part'    => 'hours',
            'pattern' => '/(\d+)h/i',
            'factor'  => 60 * 60,
        ],
        [
            'part'    => 'days',
            'pattern' => '/(\d+)d/i',
            'factor'  => 60 * 60 * 24,
        ],
    ];

    $e = [];
    $p = trim($s, ' ');
    //  echo "p=$p".PHP_EOL;
    if ($p != '') {
        foreach ($map as $m) {
            if (preg_match($m['pattern'], $p, $r, PREG_OFFSET_CAPTURE)) {
                //echo 'part='.$m['part']. ', pattern='.$m['pattern'].', r='.print_r($r,true).PHP_EOL;
                $e[$m['part']] = preg_replace('/^[0]*(\d+)$/', '${1}', $r[1][0]);
                $p = substr($p, 0, (int) $r[0][1]) . substr($p, (int) $r[0][1] + strlen($r[0][0]));
                // echo "p=$p".PHP_EOL;
            }
        }
    } else {
        $e['seconds'] = 0;
    }

    if (count($e)) {
        $n = 0;
        foreach ($map as $m) {
            if (isset($e[$m['part']])) {
                $n += $e[$m['part']] * $m['factor'];
            }
        }
        echo 's=' . $s . ' => n=' . $n . '(' . FormatDuration($n) . ')' . PHP_EOL;
    } else {
        echo 's=' . $s . ' => failed' . PHP_EOL;
    }
    echo PHP_EOL;
}

function DecodeDurationt($s, $fmt)
{
    $pat = [
        'literal' => [
            'D' => '(?P<days>\d+)D',
            'h' => '(?P<hours>\d+)h',
            'm' => '(?P<minutes>\d+)m',
            's' => '(?P<seconds>\d+)s',
        ],
        'delimiter' => [
            'D' => '(?P<days>\d+) ',
            'h' => '(?P<hours>\d+):',
            'm' => '(?P<minutes>\d+):',
            's' => '(?P<seconds>\d+)',
        ]
    ];

    $patterns = [];
    switch ($fmt) {
        case 'hms':
            foreach (['hms', 'hm', 'ms', 'h', 'm', 's'] as $f) {
                $p = [];
                for ($i = 0, $j = strlen($f); $i < $j; $i++) {
                    $c = $f[$i];
                    $p[] = $pat['literal'][$c];
                }
                $patterns[] = '/^' . implode('', $p) . '$/';
            }
            foreach (['hms', 'ms'] as $f) {
                $p = [];
                for ($i = 0, $j = strlen($f); $i < $j; $i++) {
                    $c = $f[$i];
                    $p[] = $pat['delimiter'][$c];
                }
                $patterns[] = '/^' . trim(implode('', $p), ':. ') . '$/';
            }
            break;
        case 'hm':
            foreach (['hm', 'h', 'm'] as $f) {
                $p = [];
                for ($i = 0, $j = strlen($f); $i < $j; $i++) {
                    $c = $f[$i];
                    $p[] = $pat['literal'][$c];
                }
                $patterns[] = '/^' . implode('', $p) . '$/';
            }
            foreach (['hm'] as $f) {
                $p = [];
                for ($i = 0, $j = strlen($f); $i < $j; $i++) {
                    $c = $f[$i];
                    $p[] = $pat['delimiter'][$c];
                }
                $patterns[] = '/^' . trim(implode('', $p), ':. ') . '$/';
            }
            break;
        case 'ms':
            foreach (['ms', 'm', 's'] as $f) {
                $p = [];
                for ($i = 0, $j = strlen($f); $i < $j; $i++) {
                    $c = $f[$i];
                    $p[] = $pat['literal'][$c];
                }
                $patterns[] = '/^' . implode('', $p) . '$/';
            }
            foreach (['ms'] as $f) {
                $p = [];
                for ($i = 0, $j = strlen($f); $i < $j; $i++) {
                    $c = $f[$i];
                    $p[] = $pat['delimiter'][$c];
                }
                $patterns[] = '/^' . trim(implode('', $p), ':. ') . '$/';
            }
            break;
    }

    //echo 'patterns=' . print_r($patterns,true).PHP_EOL;

    echo 's=' . $s;

    $r = false;
    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $s, $r)) {
            break;
        }
    }
    if ($r != []) {
        $e = [];
        foreach ($r as $k => $v) {
            if (is_numeric($k) === false) {
                $e[$k] = preg_replace('/^[0]*(\d+)$/', '${1}', $v);
            }
        }

        $n = 0;
        if (isset($e['seconds'])) {
            $n += $e['seconds'];
        }
        if (isset($e['minutes'])) {
            $n += $e['minutes'] * 60;
        }
        if (isset($e['hours'])) {
            $n += $e['hours'] * 60 * 60;
        }
        if (isset($e['days'])) {
            $n += $e['days'] * 60 * 60 * 24;
        }

        echo ' => n=' . $n . '(' . FormatDuration($n) . ')' . PHP_EOL;
    } else {
        echo ' => failed' . PHP_EOL;
    }
}

function FormatDuration(float $val)
{
    $sec = (int) $val;
    $msec = ($val * 1000) % 1000;

    $duration = '';
    if ($sec >= 86400) {
        $duration .= sprintf('%dd', floor($sec / 86400));
        $sec = $sec % 86400;
    }
    if ($sec >= 3600) {
        $duration .= sprintf('%dh', floor($sec / 3600));
        $sec = $sec % 3600;
    }
    if ($sec >= 60) {
        $duration .= sprintf('%dm', floor($sec / 60));
        $sec = $sec % 60;
    }
    if ($sec > 0) {
        $duration .= sprintf('%ds', (int) $sec);
        $sec = floor($sec);
    }
    if ($msec > 0) {
        $duration .= sprintf('%dms', $msec);
    }
    return $duration;
}

DecodeDuration('10:05');
DecodeDuration('10:5:10');
DecodeDuration('05:00');
DecodeDuration('05m');
DecodeDuration('12m5s');
DecodeDuration('4h1m30s');
DecodeDuration('4H1m30s');
DecodeDuration('1d 2h');
