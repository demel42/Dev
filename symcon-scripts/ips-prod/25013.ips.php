<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

if ($_IPS['SENDER'] == 'Variable') {
    switch ($_IPS['VARIABLE']) {
        case 14382:
            RequestAction(15775, 1 /* Auf */);
            break;
        case 51252:
            RequestAction(15775, 0 /* Zu */);
            break;
        case 19320:
            RequestAction(22964, 1 /* Auf */);
            break;
        case 29930:
            RequestAction(22964, 0 /* Zu */);
            break;
    }
}
