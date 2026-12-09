<?php

declare(strict_types=1);

// Wochenpläne: Aktion „Auf Wert schalten“ von der Enum-Variante auf die bool-Variante umstellen,
// wo das Ziel (Elternobjekt des Wochenplans) eine bool-Variable ist.
// Gefunden mit ~/Dev/bin/symcon-action-check.py (09.12.2026).

$TEST_MODE = false;  // true: nur anzeigen, nichts ändern
$ONLY = [25755, 33449, 38909];

$MAP = [
    '{FCE37F48-DA3F-45DD-AC77-71343792CC2D}' => '{46B65CA6-3098-4982-9A6C-B89DADBB0A96}', // Auf Wert schalten
    '{75C67945-BE11-5965-C569-602D43F84269}' => '{1A46B595-7F7D-4602-9EB2-B4D1577EB137}', // Auf Wert setzen
];

$n = 0;
foreach ($ONLY as $eventID) {
    $target = IPS_GetParent($eventID);
    $info = $eventID . ' ' . IPS_GetName(IPS_GetParent($target)) . '\\' . IPS_GetName($target);
    if (IPS_VariableExists($target) == false || IPS_GetVariable($target)['VariableType'] != VARIABLETYPE_BOOLEAN) {
        echo '   übersprungen ' . $info . ' – Ziel ist keine bool-Variable' . PHP_EOL;
        continue;
    }
    foreach (IPS_GetEvent($eventID)['ScheduleActions'] as $a) {
        if (isset($MAP[$a['ActionID']]) == false) {
            continue;
        }
        echo '   ' . ($TEST_MODE ? 'würde' : 'ändere') . '   ' . $info . ' / ' . $a['Name'] . PHP_EOL;
        $n++;
        if ($TEST_MODE == false) {
            if (IPS_SetEventScheduleActionEx($eventID, $a['ID'], $a['Name'], $a['Color'], $MAP[$a['ActionID']], $a['ActionParameters']) == false) {
                echo '   FEHLER   ' . $info . ' / ' . $a['Name'] . PHP_EOL;
            }
        }
    }
}
echo PHP_EOL . ($TEST_MODE ? 'TESTMODUS – nichts geändert. ' : '') . 'Aktionen: ' . $n . PHP_EOL;
