<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$door = GetValueInteger(39983);
$doorS = GetValueFormatted(39983);
$temp = GetValueFloat(46063);
$tempS = GetValueFormatted(46063);
$tempCheck = GetValueBoolean(38030);
$hum = GetValueInteger(49817);
$humS = GetValueFormatted(49817);
$outHum = GetValueInteger(53601);
$humCheck = GetValueBoolean(15931);

$minTemp = GetValueFloat(52956);
$maxTemp = GetValueFloat(44385);

$maxHum = GetValueFloat(41285);
$diffHum = GetValueFloat(21835);

$msg = '';
if ($door == 1 /* Offen */) {
    if ($tempCheck && $temp < $minTemp) {
        Notice_TriggerRule(33973, 'Das große Gewächshaus ist offen und aktuell ist es ' . $tempS, '', '', []);
        $msg = ' => sent notification';
    }
} else {
    if ($tempCheck && $temp > $maxTemp) {
        Notice_TriggerRule(33973, 'Das große Gewächshaus ist zu und aktuell ist es ' . $tempS, '', '', []);
        $msg = ' => sent notification';
    }
    if ($humCheck && $hum > $maxHum && ($hum - $outHum) > $diffHum) {
        Notice_TriggerRule(33973, 'Das große Gewächshaus ist zu und aktuell ist die Luftfeuchte ' . $humS, '', '', []);
        $msg = ' => sent notification';
    }
}

IPS_LogMessage($scriptName, $scriptInfo . ': door=' . $doorS . ', temp=' . $tempS . ', hum=' . $humS . $msg);
