<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

// IPS_LogMessage($scriptName, '_IPS=' . print_r($_IPS, true));

$level = $_IPS['VALUE'];
$target = IPS_GetParent($_IPS['VARIABLE']);
IPS_RequestAction($target, 'LEVEL', $level);

$state = $level > 0 ? true : false;
$varID = IPS_GetObjectIDByIdent('STATE', $target);
SetValue($varID, $state);
