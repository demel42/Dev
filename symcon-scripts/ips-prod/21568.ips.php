<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$holidayName = IPS_RunScriptWaitEx(20860, []);
SetValueString(39328, $holidayName);

IPS_LogMessage($scriptName, $scriptInfo . ': holiday=' . $holidayName);
