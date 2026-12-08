<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$start = GetValueInteger(18345);
$now = time();

$sec2sleep = 5;

if ($start) {
    $duration = $now - $start;
    SetValueInteger(54451, $duration);
    IPS_SetScriptTimer($_IPS['SELF'], $sec2sleep);
} else {
    SetValueInteger(54451, 0);
    IPS_SetScriptTimer($_IPS['SELF'], 0);
}
