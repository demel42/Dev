<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$target = IPS_GetParent($_IPS['VARIABLE']);
if ($_IPS['VALUE']) {
    HM_DimmerOn($target);
} else {
    HM_DimmerOff($target);
}
