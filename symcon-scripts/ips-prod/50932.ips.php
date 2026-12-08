<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$value = GetValueString(49405);
$value = substr($value, 0, strrpos($value, ' - '));
switch ($value) {
    case 'abnehmender Mond':
        $value = 'abnehmend';
        break;
    case 'zunehmender Mond':
        $value = 'abnehmend';
        break;
    default:
        break;
}

SetValueString(34747, $value);
