<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

// IPS_LogMessage($scriptName, '_IPS=' . print_r($_IPS, true));

$varID = IPS_GetParent($_IPS['SELF']);

$parName = IPS_GetName(IPS_GetParent($varID));

$status = GetValueBoolean($varID);
$statusS = GetValueFormatted($varID);

$idV = [];
foreach (IPS_GetChildrenIDs($varID) as $id) {
    if (IPS_GetObject($id)['ObjectType'] == OBJECTTYPE_LINK) {
        $idV[] = $id;
    }
}

// IPS_LogMessage($scriptName, 'idV=' . print_r($idV, true));

$sec4autoOff = 5;
$sec2sleep = 0;

if ($_IPS['SENDER'] == 'TimerEvent') {
    SetValueBoolean($varID, false);
    $msg = ' => auto disabled';
} else {
    foreach ($idV as $id) {
        IPS_SetDisabled($id, !$status);
    }
    if ($status) {
        $sec2sleep = $sec4autoOff;
        IPS_SetScriptTimer($_IPS['SELF'], $sec2sleep);
        $msg = ' => enabled';
    } else {
        $msg = ' => disabled';
    }
}

IPS_SetScriptTimer($_IPS['SELF'], $sec2sleep);

$s = $parName . '\\' . $scriptInfo;
$s .= ': status=' . $statusS;
$s .= ', timer=' . $sec2sleep . 's';
$s .= $msg;
IPS_LogMessage($scriptName, $s);
