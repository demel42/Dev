<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$duration_cur = GetValueInteger(54451);
$duration_kum = GetValueInteger(38247);

$sec = $duration_kum + $duration_cur;
if ($sec > 0) {
    $min = floor($sec / 60);
    $duration = sprintf('%dm', $min);
} else {
    $duration = '-';
}
SetValueString(29462, $duration);
