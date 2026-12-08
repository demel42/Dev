<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$observeMotion = GetValueBoolean(23096);
$motion = GetValueBoolean(15283);

$brightness = GetValueFloat(59815);
$brightnessLevel = GetValueInteger(33388);

$start = GetValueInteger(17985);
$lampState = GetValueBoolean(27550);

$duration = GetValueInteger(12192);

$now = time();

$msg = '';
$t = '';
$sec2sleep = -1;
$forceMode = false;

switch ($_IPS['SENDER']) {
    case 'RunScript':
        $forceMode = $_IPS['forceMode'];
        switch ($forceMode) {
            case 'lightOn':
                if ($lampState == false) {
                    HM_SwitchPowerOn(52904);
                }
                if ($start == 0) {
                    $msg = 'Timer gestartet';
                    SetValueInteger(17985, $now);
                } else {
                    $msg = 'Timer erneut gestartet';
                }
                $sec2sleep = $duration * 60;
                break;
            case 'lightOff':
                if ($lampState) {
                    HM_SwitchPowerOff(52904);
                }
                if ($start > 0) {
                    SetValueInteger(17985, 0);
                    $sec2sleep = 0;
                    $msg = 'Timer vorzeitig abgebrochen';
                }
                break;
            case 'timeOff':
                if ($start > 0) {
                    SetValueInteger(17985, 0);
                    $sec2sleep = 0;
                    $msg = 'Timer vorzeitig abgebrochen';
                }
                break;
            default:
                break;
        }
        break;
    case 'TimerEvent':
        $duration = seconds2duration($now - $start);
        $msg = 'Timer ist nach ' . $duration . ' abgelaufen';
        if ($lampState) {
            HM_SwitchPowerOff(52904);
        }
        SetValueInteger(17985, 0);
        $sec2sleep = 0;
        break;
    default:
        if ($motion == false) {
            break;
        }
        if ($observeMotion == false) {
            $msg = 'Bewegungsmelder ist deaktiviert';
            break;
        }
        if ($brightness > $brightnessLevel) {
            $msg = 'nicht dunkel genug';
            break;
        }
        if ($lampState == false) {
            HM_SwitchPowerOn(52904);
        }
        if ($start == 0) {
            $msg = 'Timer gestartet';
            SetValueInteger(17985, $now);
        } else {
            $msg = 'Timer erneut gestartet';
        }
        $sec2sleep = $duration * 60;
        break;
}

if ($sec2sleep >= 0) {
    IPS_SetScriptTimer($_IPS['SELF'], $sec2sleep);
    $t = ', timer=' . $sec2sleep . 's';
}

$s = $scriptInfo;
$s .= ': motion=' . bool2str($motion);
$s .= ', observeMotion=' . bool2str($observeMotion);
$s .= ', forceMode=' . $forceMode;
$s .= ', lampState=' . bool2str($lampState);
$s .= ', brightness=' . $brightness;
$s .= $t;
$s .= $msg;
IPS_LogMessage($scriptName, $s);
