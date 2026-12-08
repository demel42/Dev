<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

// IPS_LogMessage($scriptName, $scriptInfo . ': _IPS=' . print_r($_IPS, true));

$varID = $_IPS['VARIABLE'];
$value = $_IPS['VALUE'];
switch ($value) {
    case 0:
        switch ($varID) {
            case 22964:
                $instID = 41465;
                break;
            case 15775:
                $instID = 47854;
                break;
            default:
                IPS_LogMessage($scriptName, $scriptInfo . ': varID=' . $varID . ', value=' . $value . ', unknown varID');
                return false;
        }
        IPS_LogMessage($scriptName, $scriptInfo . ': varID=' . $varID . ', value=' . $value . ', instID=' . $instID);
        HM_SwitchPowerPulse($instID, 200);
        break;
    case 1:
        switch ($varID) {
            case 22964:
                $instID = 27436;
                break;
            case 15775:
                $instID = 32776;
                break;
            default:
                IPS_LogMessage($scriptName, $scriptInfo . ': varID=' . $varID . ', value=' . $value . ', unknown varID');
                return false;
        }
        IPS_LogMessage($scriptName, $scriptInfo . ': varID=' . $varID . ', value=' . $value . ', instID=' . $instID);
        HM_SwitchPowerPulse($instID, 200);
        break;
    default:
        IPS_LogMessage($scriptName, $scriptInfo . ': varID=' . $varID . ', value=' . $value . ', unknown value');
        break;
}
