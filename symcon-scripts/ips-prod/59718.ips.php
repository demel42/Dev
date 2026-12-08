<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

if ($_IPS['SENDER'] == 'Variable') {
    switch ($_IPS['VARIABLE']) {
        case 17906:
        case 10745:
            RequestAction(52231, 2 /* Licht */);
            IPS_LogMessage($scriptName, 'Eltern-SZ\Licht geschaltet');
            break;
        case 44192:
            RequestAction(52231, 3 /* Stufe 1 */);
            IPS_LogMessage($scriptName, 'Eltern-SZ\Ventilator eingeschaltet');
            break;
        case 31182:
            RequestAction(52231, 0 /* Aus */);
            IPS_LogMessage($scriptName, 'Eltern-SZ\Ventilator ausgeschaltet');
            break;
    }
}
