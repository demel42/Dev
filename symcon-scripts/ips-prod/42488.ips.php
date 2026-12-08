<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$power = GetValueBoolean(18148);
$window = GetValueInteger(43356);
$reason = GetValueInteger(43798);

$duration = GetValueInteger(48479) * 60;

$msg = '';
$sec2sleep = -1;

IPS_LogMessage($scriptName, '_IPS=' . print_r($_IPS, true));
if ($_IPS['SENDER'] == 'TimerEvent') {
    $timer = IPS_GetScriptTimer($_IPS['SELF']);
    if ($timer == 0) {
        if ($window == 0 /* geschlossen */ && $reason == 0 /* kein */) {
            // SetValueInteger(18345, time());
            SetValueInteger(43798, 1 /* stündlich */);
            $sec2sleep = $duration;
            if ($power == false) {
                HM_SwitchPowerOn(20783);
            }
            $msg = ' => run for ' . $duration . ' sec';
        }
    } else {
        $sec2sleep = 0;
        if ($reason == 1 /* stündlich */) {
            // SetValueInteger(18345, 0);
            SetValueInteger(43798, 0 /* kein */);
            if ($power == true) {
                HM_SwitchPowerOff(20783);
            }
            $msg = ' => done';
        }
    }
}

if ($sec2sleep != -1) {
    IPS_SetScriptTimer($_IPS['SELF'], $sec2sleep);
}

$s = $scriptInfo;
$s .= ': power=' . bool2str($power);
$s .= ', window=' . GetValueFormatted(43356);
$s .= ', reason=' . GetValueFormatted(43798);
if ($sec2sleep != -1) {
    $s .= ', timer=' . $sec2sleep . 's';
}
$s .= $msg;
IPS_LogMessage($scriptName, $s);
