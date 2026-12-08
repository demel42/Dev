<?php

declare(strict_types=1);

// Tag klassifizieren

// die Tage werden gekennzeichnet als
//   Anwesend, Feiertag, Wochenende = ganztätig anwesend
//   Abwesend = ganztätig abwesend
//   Werktag = tagsüber abwesend

// Ermittlung:
//   Anwesend, Abwesend: aus Variable 'Presence'
//   Feiertag: aus der Variable 'HolidayName'
//   Wochenende, Werktag: anhand des aktuellen Wochentags

// Priorität
//   Abwesend, Abwesend, Feiertag, Wochenende, Werktag

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$presence = GetValueInteger(39326);
$holidayName = GetValueString(39328);
$dayClass = '';

// Presence := 0=automatisch, 1=anwesend, 2=abwesend
if ($presence == 2) {
    $dayClass = 'Abwesend';
} elseif ($presence == 1) {
    $dayClass = 'Anwesend';
} elseif ($holidayName != '') {
    $dayClass = 'Feiertag';
} else {
    $wday = date('w');
    if ($wday > 0 && $wday < 6) {
        $dayClass = 'Werktag';
    } else {
        $dayClass = 'Wochenende';
    }
}

SetValueString(17140, $dayClass);

IPS_LogMessage($scriptName, $scriptInfo . ': presence=' . $presence . ', holidayName=' . $holidayName . ' => ' . $dayClass);
