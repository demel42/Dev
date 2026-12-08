<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$varID = $_IPS['VARIABLE'];
$value = $_IPS['VALUE'];
switch ($value) {
    case 0:
    case 1:
        switch ($varID) {
            case 46241:
                $instID = 14467;
                break;
            case 39514:
                $instID = 57040;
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
