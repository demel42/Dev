<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$instID = 20783;
$tsID = 18345;
$reasonID = 43798;

$temperature = GetValueFloat(30382);
$reason = GetValueInteger($reasonID);
$power = GetValueBoolean(18148);

$temp_limit = GetValueFloat(57647);
$duration = GetValueInteger(46940) * 60;

$msg = '';
$sec2sleep = -1;

if ($_IPS['SENDER'] == 'TimerEvent') {
    if ($reason == 2 /* temperaturgesteuert */) {
        if ($temperature > $temp_limit) {
            $sec2sleep = $duration;
            $msg = ' => run for next ' . $duration . ' min';
        } else {
            SetValueInteger($tsID, 0);
            SetValueInteger($reasonID, 0 /* kein */);
            if ($power == true) {
                HM_SwitchPowerOff($instID);
            }
            $sec2sleep = 0;
            $msg = ' => done';
        }
    } else {
        $sec2sleep = 0;
    }
} else {
    if ($temperature > $temp_limit && ($reason == 0 /* kein */ || $reason == 1 /* stündlich */)) {
        $sec2sleep = $duration;
        SetValueInteger($tsID, time());
        SetValueInteger($reasonID, 2 /* temperaturgesteuert */);
        if ($power == false) {
            HM_SwitchPowerOn($instID);
        }
        $msg = ' => run for ' . $duration . ' min';
    }
}

if ($sec2sleep != -1) {
    IPS_SetScriptTimer($_IPS['SELF'], $sec2sleep);
}

$s = $scriptInfo;
$s .= ': temp=' . $temperature . '°C';
$s .= ': power=' . bool2str($power);
$s .= ', reason=' . GetValueFormatted($reasonID);
if ($sec2sleep != -1) {
    $s .= ', timer=' . $sec2sleep . 's';
}
$s .= $msg;
IPS_LogMessage($scriptName, $s);
