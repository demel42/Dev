<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

// IPS_LogMessage($scriptName, $scriptInfo . ': _IPS=' . print_r($_IPS, true));

$varID = $_IPS['VARIABLE'];
$value = $_IPS['VALUE'];
$target = IPS_GetParent($_IPS['VARIABLE']);

switch ($value) {
    case 0: // Aus
        IPS_LogMessage($scriptName, $scriptInfo . ': power off');
        if (IPS_RequestAction($target, 'State', false)) {
            SetValueInteger($varID, $value);
        }
        break;
    case 1: // Ein
        IPS_LogMessage($scriptName, $scriptInfo . ': power on');
        if (IPS_RequestAction($target, 'State', true)) {
            SetValueInteger($varID, $value);
        }
        break;
    case 2: // Aus/Ein
        $valID = @IPS_GetObjectIDByIdent('POWERCYCLE_DELAY', $target);
        $delay = $valID != false ? GetValueInteger($valID) : 3;
        IPS_LogMessage($scriptName, $scriptInfo . ': power cycle (' . $delay . 's)');
        SHELLY_ToggleAfter($target, 0, false, $delay);
        SetValueInteger($varID, true);
        break;
    default:
        IPS_LogMessage($scriptName, $scriptInfo . ': unknown value');
        break;
}