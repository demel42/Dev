<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$loc = [
    'latitude'  => GetValueFloat(47090),
    'longitude' => GetValueFloat(21048),
];
$present = (GeoDistance_Calc(50148, $loc, null) < 0.1);

SetValueBoolean(51449, $present);
