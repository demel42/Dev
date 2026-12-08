<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

RequestAction(31359, $_IPS['VALUE'] ? 1 /* anwesend */ : 2 /* abwesend */);

IPS_LogMessage($scriptName, $scriptInfo . ': present=' . bool2str($_IPS['VALUE']));
