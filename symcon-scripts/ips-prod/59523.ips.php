<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$ts_blau = GetValueInteger(39628);
$ts_gelb = GetValueInteger(39213);
$ts_grau = GetValueInteger(25592);

$ts = strtotime('+1 day');

$msg = '';
if (date('Y-m-d', $ts) == date('Y-m-d', $ts_blau)) {
    if ($msg != '') {
        $msg .= ', ';
    }
    $msg .= 'Papiertonne (blau)';
}
if (date('Y-m-d', $ts) == date('Y-m-d', $ts_gelb)) {
    if ($msg != '') {
        $msg .= ', ';
    }
    $msg .= 'Wertstofftonne (gelb)';
}
if (date('Y-m-d', $ts) == date('Y-m-d', $ts_grau)) {
    if ($msg != '') {
        $msg .= ', ';
    }
    $msg .= 'Restmülltonne (grau)';
}

if ($msg != '') {
    if ($_IPS['EVENT'] == 24099) {
        $ruleID = 57174;
    } else {
        $ruleID = 28774;
    }
    Notice_TriggerRule($ruleID, 'Morgen früh ist Müllabfuhr: ' . $msg, '', 'info', []);
}

IPS_LogMessage($scriptName, $scriptInfo . ': Müllabfuhr: ' . $msg);
