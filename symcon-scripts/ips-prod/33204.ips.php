<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$door = GetValueInteger(59997);
$doorS = GetValueFormatted(59997);
$temp = GetValueFloat(29360);
$tempS = GetValueFormatted(29360);
$tempCheck = GetValueBoolean(46461);
$hum = GetValueInteger(30139);
$humS = GetValueFormatted(30139);
$outHum = GetValueInteger(53601);
$humCheck = GetValueBoolean(39908);

$minTemp = GetValueFloat(58976);
$maxTemp = GetValueFloat(36075);

$maxHum = GetValueFloat(56298);
$diffHum = GetValueFloat(26083);

$msg = '';
if ($door == 1 /* Offen */) {
    if ($tempCheck && $temp < $minTemp) {
        Notice_TriggerRule(33973, 'Das kleine Gewächshaus ist offen und aktuell ist es ' . $tempS, '', '', []);
        $msg = ' => sent notification';
    }
} else {
    if ($tempCheck && $temp > $maxTemp) {
        Notice_TriggerRule(33973, 'Das kleine Gewächshaus ist zu und aktuell ist es ' . $tempS, '', '', []);
        $msg = ' => sent notification';
    }
    if ($humCheck && $hum > $maxHum && ($hum - $outHum) > $diffHum) {
        Notice_TriggerRule(33973, 'Das kleine Gewächshaus ist zu und aktuell ist die Luftfeuchte ' . $humS, '', '', []);
        $msg = ' => sent notification';
    }
}

IPS_LogMessage($scriptName, $scriptInfo . ': door=' . $doorS . ', temp=' . $tempS . ', hum=' . $humS . $msg);
