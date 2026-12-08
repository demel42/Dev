<?php

declare(strict_types=1);

/*

$x = [
    1 => 'Rauch',
    2 => 'Hitze',
    4 => 'CO',
    8 => 'Wasser',
    128 => 'Gas',
];

echo print_r($x, true) . PHP_EOL;

$y = 0;
foreach ($x as $val => $tag) {
    $y += $val;
}
echo decbin((int)$y).' ' . decbin(~$y) . PHP_EOL;

for ($i = 0; $i < 256; $i++) {
    if (($i & ~$y))continue;
    $s = [];
    foreach ($x as $val => $tag) {
        if (($i & $val) == $val) {
            $s[]=$tag;
        }
    }
    echo $i . ' => ' . implode('+', $s).PHP_EOL;
}

 */

$alarmID = 20024;

$alarmNew = 0;
if (GetValueBoolean(20243)) {
    $alarmNew |= 1; // Rauch
}
if (GetValueBoolean(42910)) {
    $alarmNew |= 2; // Hitze
}
if (GetValueBoolean(34960)) {
    $alarmNew |= 4; // CO
}
$alarmOld = GetValueFormated($alarmID);
