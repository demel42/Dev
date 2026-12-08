<?php

declare(strict_types=1);

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

// Astro-Daten aktualisieren
Astronomy_SetAstronomyValues(20996);

// aktuelles Datum
SetValueInteger(40453, time());

// Ziviles Dämmerungsende
SetValueInteger(30335, GetValueInteger(17104));

// Sonnenaufgang
SetValueInteger(56887, GetValueInteger(41816));

// Sonnenuntergang
SetValueInteger(50374, GetValueInteger(34777));

// Ziviles Dämmerungsbeginn
SetValueInteger(37106, GetValueInteger(25314));

// Mondaufgang
SetValueInteger(10161, GetValueInteger(49811));

// Monduntergang
SetValueInteger(58313, GetValueInteger(50594));

IPS_LogMessage($scriptName, $scriptInfo . ': get astro-info');
