<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));
require_once IPS_GetScriptFile(GetLocalConfig('DEVICEGROUP_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$notice_limit = GetValueInteger(45426);
$warn_limit = GetValueInteger(20217);
$alarm_limit = GetValueInteger(11331);

if ($_IPS['SENDER'] == 'Variable') {
    $msg = '';

    $value = $_IPS['VALUE'];
    $old_value = $_IPS['OLDVALUE'];

    if ($value > $old_value) {
        $change = 'rising';
    } elseif ($value < $old_value) {
        $change = 'falling';
    } else {
        $change = 'unchanged';
    }

    $old_ts = $_IPS['OLDCHANGED'];

    if ($value >= $alarm_limit) {
        $delay = GetValueInteger(12610) * 60;
        $severity = 'alert';
        $txt = 'Alarm';
    } elseif ($value >= $warn_limit) {
        $delay = GetValueInteger(51501) * 60;
        $severity = 'warn';
        $txt = 'Warnung';
    } elseif ($value >= $notice_limit) {
        $delay = GetValueInteger(17057) * 60;
        $severity = 'notice';
        $txt = 'Hinweis';
    } else {
        $delay = 0;
        $severity = '';
        $txt = '';
    }

    if ($change == 'rising' && $severity != '' && (time() - $old_ts) > $delay) {
        Notice_TriggerRule(42898, $txt . ': CO2 im Wohnzimmer ist ' . GetValueFormatted($_IPS['VARIABLE']), '', $severity, []);
        $msg = ' => ' . $txt;
    }
    IPS_LogMessage($scriptName, $scriptInfo . ': CO2=' . GetValueFormatted($_IPS['VARIABLE']) . ' (' . $change . ')' . $msg);
}
