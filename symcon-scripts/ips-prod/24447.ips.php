<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$archivID = GetLocalConfig('Archive Control');

$src_varID = 32237;
$dst_varID = 26528;

$dst_vals = [];
$n = 0;
$src_vals = AC_GetLoggedValues($archivID, $src_varID, 0, 0, 0);
usort($src_vals, function ($a, $b)
{
    return ($a['TimeStamp'] < $b['TimeStamp']) ? -1 : 1;
});

foreach ($src_vals as $e) {
    $val = $e['Value'];
    if ($val == 1) {
        $n++;
        $dst_vals[] = [
            'TimeStamp' => $e['TimeStamp'],
            'Value'     => $n,
        ];
        echo date('d.m.Y H:i:s', $e['TimeStamp']) . '=' . $e['Value'] . ', count=' . $n . PHP_EOL;
    }
}

AC_DeleteVariableData($archivID, $dst_varID, 0, time());

$e = array_pop($dst_vals);
SetValueInteger($dst_varID, $e['Value']);

AC_AddLoggedValues($archivID, $dst_varID, $dst_vals);
AC_ReAggregateVariable($archivID, $dst_varID);
