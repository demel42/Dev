<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$power = GetValueBoolean(18148);
$start = GetValueInteger(18345);
$now = time();

if ($power) {
    if ($start == 0) {
        SetValueInteger(18345, $now);
    }
} else {
    if ($start) {
        SetValueInteger(18345, 0);
        $total_duration = GetValueInteger(38247);
        $duration = $now - $start;
        SetValueInteger(38247, $total_duration + $duration);
        IPS_LogMessage($scriptName, $scriptInfo . ': duration=' . $duration . 's => ' . $total_duration . 's');
    }
}
