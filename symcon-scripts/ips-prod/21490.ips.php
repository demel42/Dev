<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

if ($_IPS['SENDER'] == 'Variable') {
    switch ($_IPS['VARIABLE']) {
        case 28555:
            RequestAction(31810, true);
            IPS_LogMessage($scriptName, 'Arbeitszimmer\Klimagerät eingeschaltet');
            break;
        case 17108:
            RequestAction(31810, false);
            IPS_LogMessage($scriptName, 'Arbeitszimmer\Klimagerät ausgeschaltet');
            break;
    }
}
