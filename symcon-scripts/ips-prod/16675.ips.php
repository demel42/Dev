<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

// IPS_LogMessage($scriptName, $scriptInfo . ': _IPS=' . print_r($_IPS, true));

$value = $_IPS['VALUE'];
switch ($value) {
    case 0:
        $instID = 32776;
        HM_SwitchPowerPulse($instID, 200);
        IPS_LogMessage($scriptName, $scriptInfo . ': value=' . $value . ' => instID=' . $instID);
        break;
    case 4:
        $instID = 47854;
        HM_SwitchPowerPulse($instID, 200);
        IPS_LogMessage($scriptName, $scriptInfo . ': value=' . $value . ' => instID=' . $instID);
        break;
    default:
        IPS_LogMessage($scriptName, $scriptInfo . ': value=' . $value . ', unknown value');
        break;
}
