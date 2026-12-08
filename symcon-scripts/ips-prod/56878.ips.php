<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$archivID = GetLocalConfig('Archive Control');
$varID = 40347;

$hours = GetValueInteger(38091);
$rainfallID = 41343;

$ts = time();
$until = strtotime(date('d.m.Y H:00:00', $ts));
$from = $until - $hours * 60 * 60;

$end = $until + (2 * 60 * 60);
$start = $from - (2 * 60 * 60);

// echo 'from='.date('d.m.Y H.i.s', $from) . ', until='. date('d.m.Y H.i.s', $until) . ' - data: start='.date('d.m.Y H.i.s', $start) . ', end='. date('d.m.Y H.i.s', $end) . PHP_EOL;

$rain = 0;
$e = [];

$values = AC_GetAggregatedValues($archivID, $varID, 0 /* hourly */, $start, $end, 0);
for ($i = 0; $i < count($values) - 1; $i++) {
    $ts = $values[$i]['TimeStamp'];
    $base = $ts - (60 * 60);
    $hour = (int) date('G', $base);
    if ($base < $from || $base >= $until) {
        continue;
    }
    if ($hour > 0) {
        $dif = $values[$i]['Max'] - $values[$i + 1]['Max'];
    } else {
        $dif = $values[$i]['Max'];
    }
    $e[] = $dif;
    $rain += $dif;

    // echo date('d.M.Y H:i:s',$ts).', dif='.$dif.' hour='. date('H',$base).'/'.date('d.M.Y H:i:s',$base).PHP_EOL;
}

// echo 'total rain='.$rain.' mm'.PHP_EOL;
SetValueFloat($rainfallID, $rain);

$s = 'sum of rain before ' . date('H', $until) . ' o\'clock of last ' . $hours . ' hours: rain=' . $rain . ' mm [' . implode('/', $e) . ']';
IPS_LogMessage($scriptName, $s);