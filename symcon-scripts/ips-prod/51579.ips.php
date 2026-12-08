<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

switch ((int) $_IPS['VALUE']) {
    case 0: // Öffnen
        $val = 1; // Auf
        break;
    case 2: // Stop
        $val = 0; // Stop
        break;
    case 4: // Schließen
        $val = 2; // Ab
        break;
    default:
        $val = -1;
        break;
}

if ($val != -1) {
    RequestAction(25265, $val);
}

IPS_LogMessage($scriptName, $scriptInfo . ': val=' . $_IPS['VALUE'] . ' => ' . ($val != -1 ? $val : 'no match'));
