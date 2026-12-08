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
$leading_state_varID = 40808;

$varID = $_IPS['VARIABLE'];
$level = $_IPS['VALUE'];

SetValue($varID, $level);

foreach ($dependent_level_varIDs as $dependent_level_varID) {
    RequestAction($dependent_level_varID, $level);
}

$state = $level > 0 ? true : false;
SetValue($leading_state_varID, $state);
