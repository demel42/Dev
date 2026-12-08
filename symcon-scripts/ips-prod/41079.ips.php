<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

// IPS_LogMessage($scriptName, '_IPS=' . print_r($_IPS, true));

$leading_level_varID = 23327;
$dependent_level_varIDs = [
    39888,
    54369,
    40231
];

// um alle Schaltvorgänge der abhängigen Geräte abgeschlossen zu haben
IPS_Sleep(500);

$level = 0;
foreach ($dependent_level_varIDs as $dependent_level_varID) {
    $level = max($level, GetValue($dependent_level_varID));
}

SetValue($leading_level_varID, $level);
