<?php

declare(strict_types=1);

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

/*
Vorgabe der Fernbedienung

Stufe 0 (aus)  = level0: Taster 1 für 150ms
Stufe 1 (50%)  = level1: Taster 1 für 300ms, Pause 100 ms, Taster 1 für 300ms
Stufe 2 (75%)  = level2: Taster 2 für 300ms, Pause 100 ms, Taster 2 für 300ms
Stufe 3 (100%) = level3: Taster 1 für 500ms

Eingabe auf der Tasmota-Console

Rule1
    on Power1#state==%var1% do Backlog Power1 On; var1 2 endon
    on Power2#state==%var2% do Backlog Power2 On; var2 2 endon

Rule2
    on event#level0 do Backlog var1 2; var2 2; PulseTime1 1; Power1 On endon
    on event#level1 do Backlog var1 0; var2 2; PulseTime1 3; Power1 On endon
    on event#level2 do Backlog var1 2; var2 0; PulseTime1 3; Power2 On endon
    on event#level3 do Backlog var1 2; var2 2; PulseTime1 5; Power1 On endon
 */

$value = $_IPS['VALUE'];
IPS_LogMessage($scriptName, 'level=' . $value);
Tasmota_sendMQTTCommand(54238, 'event', 'level' . $value);
SetValue($_IPS['VARIABLE'], $value);