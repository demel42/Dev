<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$outTemp = GetValueFloat(43172);
$outTempS = GetValueFormatted(43172);

$heaterControl = GetValueBoolean(21942);
$heaterID = 43721;
$heaterStatus = GetValueBoolean($heaterID);

$tempLimit = GetValueFloat(32370);

$msg = '';
if ($heaterControl && $outTemp <= $tempLimit && $heaterStatus == false) {
    RequestAction($heaterID, true);
    $msg = ' => start heating';
}
if ($heaterControl && $outTemp > $tempLimit && $heaterStatus == true) {
    RequestAction($heaterID, false);
    $msg = ' => stop heating';
}

IPS_LogMessage($scriptName, $scriptInfo . ': temp=' . $outTempS . ', control=' . $heaterControl . $msg);
