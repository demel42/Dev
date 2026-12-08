<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$motion = GetValueBoolean(15283);
$detectMotion = GetValueFloat(59815) >= 120;
$motionDetected = GetValueBoolean(14852);
$lastMotion = GetValueInteger(10147);

if ($motion) {
    SetValueInteger(10147, time());
    if (!$motionDetected) {
        SetValueBoolean(14852, true);
    }
} else {
    SetValueBoolean(14852, false);
}

IPS_LogMessage($scriptName, $scriptInfo . ': motion=' . bool2str($motion) . ', motionDetected=' . bool2str($motionDetected) . ', detectMotion=' . bool2str($detectMotion));
