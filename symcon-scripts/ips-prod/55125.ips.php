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

$varID = $_IPS['VARIABLE'];
$value = $_IPS['VALUE'];
$level = $value ? 0.7 : 0;

SetValue($varID, $value);

SetValue($leading_level_varID, $level);

foreach ($dependent_level_varIDs as $dependent_level_varID) {
    RequestAction($dependent_level_varID, $level);
}
