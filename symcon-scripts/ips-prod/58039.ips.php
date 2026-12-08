<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$msg = '';
$sec2sleep = -1;

if ($_IPS['SENDER'] == 'TimerEvent') {
    $sec2sleep = 0;
    HM_SwitchPowerOff(51876);
    SetValueInteger(21935, 0);
    SetValueInteger(50455, 0 /* inactiv */);
    $msg = ' => set inactiv (timer)';
} else {
    if (GetValueInteger(50455) == 1 /* aktiv */) {
        $sec2sleep = GetValueInteger(24580);
        HM_SwitchPowerOn(51876);
        SetValueInteger(21935, time());
        $msg = ' => set activ for ' . GetValueFormatted(24580);
        Notice_Log(GetNoticeBase(), 'Türöffner aktiviert', '', []);
    } else {
        $sec2sleep = 0;
        HM_SwitchPowerOff(51876);
        SetValueInteger(21935, 0);
        $msg = ' => set inactiv (manual)';
    }
}

if ($sec2sleep != -1) {
    IPS_SetScriptTimer($_IPS['SELF'], $sec2sleep);
}

$s = $scriptInfo;
$s .= $msg;
IPS_LogMessage($scriptName, $s);