<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

IPS_LogMessage($scriptName, '_IPS=' . print_r($_IPS, true));

$leading_state_varID = 34077;
$dependent_state_varIDs = [
    35064,
    55128,
    48360
];

$varID = $_IPS['VARIABLE'];
$state = $_IPS['VALUE'];

SetValue($varID, $state);

foreach ($dependent_state_varIDs as $dependent_state_varID) {
    RequestAction($dependent_state_varID, $state);
}
