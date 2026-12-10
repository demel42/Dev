<?php

declare(strict_types=1);

// Einmaliger Generator: erzeugt aus den Gruppen der Gruppenschaltung (Kategorie mit
// Links auf Geräte) je einen Ablaufplan. Ersetzt RunDeviceGroup()/DeviceRequest().
// Danach werden die Ablaufpläne von Hand gepflegt, die Gruppen entfallen.

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$TEST_MODE = false;       // true: nur ausgeben, nichts anlegen
$TARGET_PARENT = 15677;   // Kategorie „Claude review“
$WAIT_MS = 500;           // Pause nach jedem Schaltbefehl (Duty Cycle HM/HmIP), wie von Hand in 12617

// Gruppe => generischer Befehl (Stand 46313/41273 vom 09.12.2026)
$groups = [
    23621 => 'on',
    50641 => 'on',
    13501 => 'on',          // Poller: am 09.12.2026 erzeugt (12617) und getestet
    28927 => 'moveup',
];

// Kombinierte Ablaufpläne: mehrere Gruppen nacheinander in einem Plan (gegen parallele
// Funklast); Reihenfolge = Reihenfolge der Schaltung
$combined = [
    'Alarm Rauchmelder' => [[23621, 'on'], [50641, 'on'], [13501, 'on'], [28927, 'moveup']],
];
$combinedSuffix = ['an', 'aus'];

// Bezeichnung der Richtung im Namen des Ablaufplans
$label = ['on' => 'an', 'off' => 'aus', 'moveup' => 'öffnen', 'movedown' => 'schließen'];

// zu jedem Befehl wird auch ein Ablaufplan für die Gegenrichtung erzeugt
$opposite = ['on' => 'off', 'moveup' => 'movedown'];

$switchTypes = [
    'HM-LC-Sw1-FM', 'HM-LC-Sw2-FM', 'HM-LC-Sw2PBU-FM', 'HM-LC-Sw4-Ba-PCB',
    'HmIP-BS2', 'HmIP-BSM', 'HmIP-FSI16', 'HmIP-FSM', 'HmIP-FSM16',
    'HmIP-PCBS', 'HmIP-PCBS-BAT', 'HmIP-PS', 'HmIP-PSM', 'HmIP-PSM-2',
];
$dimmerTypes = ['HM-LC-Dim1TPBU-FM' => '1', 'HmIP-BDT' => '2', 'HmIP-FDT' => '2'];
$shutterTypes = ['HmIP-BROLL', 'HmIP-BROLL-2', 'HmIP-FROLL'];

const ACT_SWITCH_STATUS = '{E616C2B2-A827-1712-4AE0-841C57B3DD74}'; // Statusvariable schalten (Instanz + Ident)
const ACT_VALUE_BOOL = '{46B65CA6-3098-4982-9A6C-B89DADBB0A96}';    // Schalten auf Wert (bool)
const ACT_VALUE_PERCENT = '{F25466DC-917D-4D81-979F-82494B559340}'; // Schalten auf Wert (Prozent)
const ACT_VALUE_ENUM = '{FCE37F48-DA3F-45DD-AC77-71343792CC2D}';    // Schalten auf Wert (Aufzählung)
const ACT_WAIT = '{8890EA75-8C45-E218-27F5-345E11E3666C}';          // Warten

// Schritt „Statusvariable schalten“ wie in den vorhandenen Ablaufplänen
function MakeStep(int $instID, string $ident, string $actionID, array $params): array
{
    return [
        'actionID'   => ACT_SWITCH_STATUS,
        'parameters' => [
            'IDENT'  => $ident,
            'ACTION' => json_encode(['actionID' => $actionID, 'parameters' => $params]),
            'TARGET' => $instID,
        ],
    ];
}

// Übersetzt Gerät + Befehl in einen Schritt; Fehlertext statt Schritt bei Problemen
function BuildStep(int $objID, string $cmd, string &$info)
{
    global $switchTypes, $dimmerTypes, $shutterTypes;

    if (IPS_ObjectExists($objID) == false) {
        return 'Objekt existiert nicht';
    }
    $obj = IPS_GetObject($objID);
    $info = IPS_GetName($obj['ParentID']) . '\\' . $obj['ObjectName'];

    if ($obj['ObjectType'] == OBJECTTYPE_VARIABLE) {
        $var = IPS_GetVariable($objID);
        if ($var['VariableType'] != VARIABLETYPE_BOOLEAN || in_array($cmd, ['on', 'off']) == false) {
            return 'Variable: nur bool mit on/off unterstützt';
        }
        return ['actionID' => ACT_VALUE_BOOL, 'parameters' => ['TARGET' => $objID, 'VALUE' => $cmd == 'on']];
    }
    if ($obj['ObjectType'] != OBJECTTYPE_INSTANCE) {
        return 'weder Variable noch Instanz';
    }

    $type = Util_Gerate2Typ($objID);
    if ($type == '') {
        $inst = IPS_GetInstance($objID);
        return 'kein Gerätetyp unter „Geräte-Typen“ (Modul ' . $inst['ModuleInfo']['ModuleName'] . ')';
    }
    $info .= ' [' . $type . ']';

    if (in_array($type, $switchTypes)) {
        if (in_array($cmd, ['on', 'off']) == false) {
            return 'Befehl ' . $cmd . ' für Schaltaktor nicht unterstützt';
        }
        $instID = $objID;
        $ident = 'STATE';
        $step = MakeStep($instID, $ident, ACT_VALUE_BOOL, ['VALUE' => $cmd == 'on']);
    } elseif (isset($dimmerTypes[$type])) {
        // Dimmer haben eine bool-Variable STATE (Ein/Aus, setzt intern den Level):
        // zuerst an der verlinkten Instanz, sonst am Dimmer-Kanal suchen
        if (in_array($cmd, ['on', 'off']) == false) {
            return 'Befehl ' . $cmd . ' für Dimmer nicht unterstützt';
        }
        $instID = $objID;
        $ident = 'STATE';
        $step = null;
        if (@IPS_GetObjectIDByIdent($ident, $instID) == false) {
            $chanID = HM_GetInstanceForChannel($objID, $dimmerTypes[$type]);
            if ($chanID !== false && @IPS_GetObjectIDByIdent($ident, $chanID) != false) {
                $instID = $chanID;
            } elseif ($chanID !== false && @IPS_GetObjectIDByIdent('LEVEL', $chanID) != false) {
                // Ersatz: kein STATE vorhanden → LEVEL am Dimmer-Kanal
                $instID = $chanID;
                $ident = 'LEVEL';
                $info .= ' (Ersatz LEVEL, kein STATE)';
                $step = MakeStep($instID, $ident, ACT_VALUE_PERCENT, ['PERCENT_VALUE' => $cmd == 'on' ? 100 : 0]);
            }
        }
        if ($step === null) {
            $step = MakeStep($instID, $ident, ACT_VALUE_BOOL, ['VALUE' => $cmd == 'on']);
        }
    } elseif (in_array($type, $shutterTypes)) {
        // Rollladen über CONTROL (-1 = ab/schließen, 0 = stop, 1 = auf/öffnen):
        // zuerst an der verlinkten Instanz, sonst an Kanal 4
        $map = ['moveup' => 1, 'stop' => 0, 'movedown' => -1];
        if (isset($map[$cmd]) == false) {
            return 'Befehl ' . $cmd . ' für Rollladen nicht unterstützt';
        }
        $instID = $objID;
        $ident = 'CONTROL';
        if (@IPS_GetObjectIDByIdent($ident, $instID) == false) {
            $chanID = HM_GetInstanceForChannel($objID, '4');
            if ($chanID !== false) {
                $instID = $chanID;
            }
        }
        $step = MakeStep($instID, $ident, ACT_VALUE_ENUM, ['VALUE' => $map[$cmd]]);
    } else {
        return 'Gerätetyp ' . $type . ' nicht unterstützt';
    }

    if ($step === false) {
        return 'Kanal-Instanz nicht gefunden';
    }
    $varID = @IPS_GetObjectIDByIdent($ident, $instID);
    if ($varID == false) {
        return 'Ident ' . $ident . ' fehlt in ' . $instID;
    }
    $var = IPS_GetVariable($varID);
    if ($var['VariableAction'] == 0 && $var['VariableCustomAction'] == 0) {
        return 'Variable ' . $varID . ' hat keine Aktion';
    }
    $info .= ' → ' . $instID . '\\' . $ident;
    $inner = json_decode($step['parameters']['ACTION'], true);
    $params = $inner['parameters'] + ['TARGET' => $varID, 'PARENT' => $_IPS['SELF'], 'ENVIRONMENT' => 'FlowScript'];
    $info .= PHP_EOL . '         = ' . trim(IPS_GetActionReadableCode($inner['actionID'], $params));
    return $step;
}

$jobs = [];   // [Name des Ablaufplans, [[Gruppe, Befehl], …]]
foreach ($groups as $grpID => $cmd) {
    $grpName = IPS_ObjectExists($grpID) ? IPS_GetName($grpID) : (string) $grpID;
    $cmds = [$cmd];
    if (isset($opposite[$cmd])) {
        $cmds[] = $opposite[$cmd];
    }
    foreach ($cmds as $c) {
        // dritter Eintrag: alter Name (vor der Umbenennung am 09.12.2026)
        $jobs[] = ['Gruppe ' . $grpName . ' ' . ($label[$c] ?? $c), [[$grpID, $c]], 'Gruppe ' . $grpName . ' (' . $c . ')'];
    }
}
foreach ($combined as $name => $parts) {
    $jobs[] = [$name . ' ' . $combinedSuffix[0], $parts, ''];
    $back = [];
    foreach ($parts as [$grpID, $cmd]) {
        $back[] = [$grpID, $opposite[$cmd] ?? $cmd];
    }
    $jobs[] = [$name . ' ' . $combinedSuffix[1], $back, ''];
}

$errors = 0;
foreach ($jobs as [$flowName, $parts, $oldName]) {
    echo '=== ' . $flowName . PHP_EOL;
    $steps = [];
    foreach ($parts as [$grpID, $cmd]) {
        if (IPS_ObjectExists($grpID) == false) {
            echo '!! Gruppe ' . $grpID . ' existiert nicht' . PHP_EOL;
            $errors++;
            continue;
        }
        echo '  -- Gruppe ' . IPS_GetName($grpID) . ' (' . $grpID . '): ' . $cmd . PHP_EOL;
        foreach (IPS_GetChildrenIDs($grpID) as $chldID) {
            $objID = $chldID;
            if (IPS_GetObject($chldID)['ObjectType'] == OBJECTTYPE_LINK) {
                $objID = IPS_GetLink($chldID)['TargetID'];
            }
            $info = (string) $objID;
            $r = BuildStep($objID, $cmd, $info);
            if (is_array($r)) {
                $steps[] = $r;
                if ($WAIT_MS > 0) {
                    $steps[] = ['actionID' => ACT_WAIT, 'parameters' => ['DURATION' => $WAIT_MS, 'UNIT' => 1, 'TARGET' => -1]];
                }
                echo '   ok  ' . $info . PHP_EOL;
            } else {
                echo '   !!  ' . $info . ': ' . $r . PHP_EOL;
                $errors++;
            }
        }
    }

    $content = [
        'strategy' => ['execution' => 0, 'error' => 3, 'errorRetries' => 1],
        'actions'  => $steps,
    ];
    $json = json_encode($content, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    if ($TEST_MODE) {
        echo '   (' . count($steps) . ' Schritte)' . PHP_EOL;
        continue;
    }
    if (count($steps) == 0) {
        echo '   keine Schritte – nichts angelegt' . PHP_EOL;
        continue;
    }
    $flowID = @IPS_GetObjectIDByName($flowName, $TARGET_PARENT);
    if ($flowID == false && $oldName != '') {
        $flowID = @IPS_GetObjectIDByName($oldName, $TARGET_PARENT);
        if ($flowID != false) {
            IPS_SetName($flowID, $flowName);
            echo '   umbenannt: ' . $flowID . ' (vorher „' . $oldName . '“)' . PHP_EOL;
        }
    }
    if ($flowID == false) {
        $flowID = IPS_CreateScript(1);
        IPS_SetName($flowID, $flowName);
        IPS_SetParent($flowID, $TARGET_PARENT);
        echo '   angelegt: ' . $flowID . PHP_EOL;
    } else {
        echo '   aktualisiert: ' . $flowID . PHP_EOL;
    }
    IPS_SetScriptContent($flowID, $json);
}
echo PHP_EOL . ($TEST_MODE ? 'TESTMODUS – nichts angelegt. ' : '') . 'Probleme: ' . $errors . PHP_EOL;
