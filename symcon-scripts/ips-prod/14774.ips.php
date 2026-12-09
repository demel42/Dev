<?php

declare(strict_types=1);

// Notice-Aktion „Schalten auf Wert mit Protokoll“: Enum-Variante durch bool-Variante ersetzen,
// wo das Ziel eine bool-Variable ist (Aktionscode beider Varianten ist identisch, nur die
// Einschränkung für die Konsole unterscheidet sich).
// - Wochenpläne: Ziel = Elternobjekt des Ereignisses
// - SwitchtimeDetermination: Ziel = TARGET der Aktion in time_definitions

$TEST_MODE = false;  // true: nur anzeigen, nichts ändern
$ONLY = [];          // nur diese Objekte (leer = alle); 40928 bereits erledigt

$ENUM = '{183D3E6B-6D4C-8D9A-9995-0455D657EFB3}';
$BOOL = '{EB576D63-A0CE-828D-A826-FB65D5241AD9}';

function isBoolVar(int $id): bool
{
    return IPS_VariableExists($id) && IPS_GetVariable($id)['VariableType'] == VARIABLETYPE_BOOLEAN;
}

function info(int $id): string
{
    return $id . ' ' . IPS_GetName(IPS_GetParent($id)) . '\\' . IPS_GetName($id);
}

$n = 0;

// Wochenpläne
foreach (IPS_GetEventListByType(EVENTTYPE_SCHEDULE) as $eventID) {
    if ($ONLY != [] && in_array($eventID, $ONLY) == false) {
        continue;
    }
    $target = IPS_GetParent($eventID);
    foreach (IPS_GetEvent($eventID)['ScheduleActions'] as $a) {
        if ($a['ActionID'] != $ENUM) {
            continue;
        }
        if (isBoolVar($target) == false) {
            echo '   passt    ' . info($eventID) . ' / ' . $a['Name'] . PHP_EOL;
            continue;
        }
        echo '   ' . ($TEST_MODE ? 'würde' : 'ändere') . '   ' . info($eventID) . ' / ' . $a['Name'] . ' (Wochenplan)' . PHP_EOL;
        $n++;
        if ($TEST_MODE == false) {
            if (IPS_SetEventScheduleActionEx($eventID, $a['ID'], $a['Name'], $a['Color'], $BOOL, $a['ActionParameters']) == false) {
                echo '   FEHLER   ' . info($eventID) . ' / ' . $a['Name'] . PHP_EOL;
            }
        }
    }
}

// SwitchtimeDetermination
foreach (IPS_GetInstanceListByModuleID('{A7DF41FE-B7D0-391E-5D9C-10F3659F06AC}') as $instID) {
    if ($ONLY != [] && in_array($instID, $ONLY) == false) {
        continue;
    }
    $defs = @json_decode((string) IPS_GetProperty($instID, 'time_definitions'), true);
    if (is_array($defs) == false) {
        echo '   FEHLER   ' . info($instID) . ' – time_definitions ungültig' . PHP_EOL;
        continue;
    }
    $changed = false;
    foreach ($defs as &$def) {
        foreach ($def['actions'] as &$entry) {
            $act = @json_decode((string) $entry['action'], true);
            if ($act == false || ($act['actionID'] ?? '') != $ENUM) {
                continue;
            }
            $target = (int) ($act['parameters']['TARGET'] ?? 0);
            if (isBoolVar($target) == false) {
                continue;
            }
            echo '   ' . ($TEST_MODE ? 'würde' : 'ändere') . '   ' . info($instID) . ' / ' . $def['name'] . ' → ' . $target . PHP_EOL;
            $act['actionID'] = $BOOL;
            $entry['action'] = json_encode($act);
            $changed = true;
            $n++;
        }
        unset($entry);
    }
    unset($def);
    if ($changed && $TEST_MODE == false) {
        IPS_SetProperty($instID, 'time_definitions', json_encode($defs));
        IPS_ApplyChanges($instID);
    }
}

echo PHP_EOL . ($TEST_MODE ? 'TESTMODUS – nichts geändert. ' : '') . 'Aktionen: ' . $n . PHP_EOL;
