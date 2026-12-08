<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

// IPS_LogMessage($scriptName, '_IPS=' . print_r($_IPS, true));

$state = (bool) $_IPS['VALUE'];
$level = $state ? 0.7 : 0;
$target = IPS_GetParent($_IPS['VARIABLE']);
IPS_RequestAction($target, 'LEVEL', $level);
