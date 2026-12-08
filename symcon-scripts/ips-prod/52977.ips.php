<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$instID = 10311;
$duration = GetValueInteger(29221);
$tsID = 51499;

$msg = '';
$sec2sleep = -1;

if ($_IPS['SENDER'] == 'TimerEvent') {
    $timer = IPS_GetScriptTimer($_IPS['SELF']);
    if ($timer == 0) {
        $sec2sleep = $duration;
        SetValueInteger($tsID, time());
        HM_SwitchPowerOn($instID);
        $msg = ' => run for ' . $duration . ' sec';
    } else {
        SetValueInteger($tsID, 0);
        HM_SwitchPowerOff($instID);
        $sec2sleep = 0;
        $msg = ' => done';
        Notice_Log(GetNoticeBase(), 'Kaltwasserleitung gespült für ' . $duration . 's', 'notice', []);
    }
}

if ($sec2sleep != -1) {
    IPS_SetScriptTimer($_IPS['SELF'], $sec2sleep);
}

$s = $scriptInfo . $msg;
IPS_LogMessage($scriptName, $s);
