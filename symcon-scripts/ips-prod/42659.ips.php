<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

// IPS_LogMessage($scriptName, '_IPS=' . print_r($_IPS, true));

$leading_state_varID = 34077;
$dependent_state_varIDs = [
    35064,
    55128,
    48360
];

// um alle Schaltvorgänge der abhängigen Geräte abgeschlossen zu haben
IPS_Sleep(500);

$state = false;
foreach ($dependent_state_varIDs as $dependent_state_varID) {
    $state |= (bool) GetValue($dependent_state_varID);
}

SetValue($leading_state_varID, $state);
