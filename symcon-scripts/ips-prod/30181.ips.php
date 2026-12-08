<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$instID = 20783;
$reasonID = 43798;

$power = GetValueBoolean(18148);
$reason = GetValueInteger($reasonID);

$msg = '';

if ($power) {
    if ($reason == 0 /* kein */) {
        SetValueInteger($reasonID, 3 /* manuell */);
    }
} else {
    SetValueInteger($reasonID, 0 /* kein */);
    // SetValueInteger(18345, 0);
}

IPS_LogMessage($scriptName, $scriptInfo . ': power=' . bool2str($power) . ', reason=' . GetValueFormatted($reasonID) . $msg);
