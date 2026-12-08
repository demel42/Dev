<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

// IPS_LogMessage($scriptName, $scriptInfo . ': _IPS=' . print_r($_IPS, true));

$varID = $_IPS['VARIABLE'];
$value = $_IPS['VALUE'];
$target = IPS_GetParent($_IPS['VARIABLE']);

if ($value) {
    $valID = @IPS_GetObjectIDByIdent('POWERCYCLE_DELAY', $target);
    $delay = $valID != false ? GetValueInteger($valID) : 3;
    IPS_LogMessage($scriptName, $scriptInfo . ': power cycle (' . $delay . 's)');
    SetValueBoolean($varID, true);
    SHELLY_ToggleAfter($target, 0, false, $delay);
    IPS_Sleep($delay * 1000);
    SetValueBoolean($varID, false);
}