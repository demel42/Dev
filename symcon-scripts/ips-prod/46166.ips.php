<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$status = GetValueInteger(14042);
switch ($status) {
    case 0:
        SetValueInteger(58605, 4);
        break;
    case 2:
        SetValueInteger(58605, 0);
        break;
}
