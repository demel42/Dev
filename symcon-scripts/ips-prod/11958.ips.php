<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

if ($_IPS['SENDER'] == 'WebFront') {
    $instID = IPS_GetParent($_IPS['VARIABLE']);

    $s = (int) ($_IPS['VALUE'] * 100);

    $varID = @IPS_GetObjectIDByIdent('LEVEL', $instID);
    $v = $varID != false ? (int) (GetValue($varID) * 100) : 100;

    $varID = @IPS_GetObjectIDByIdent('HUE', $instID);
    $h = $varID != false ? GetValue($varID) : 0;

    HM_WriteValueString($instID, 'COMBINED_PARAMETER', 'L=' . $v . ',H=' . $h . ',SAT=' . $s);

    RequestAction($_IPS['VARIABLE'], $_IPS['VALUE']);
}