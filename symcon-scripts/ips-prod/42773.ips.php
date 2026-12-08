<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));
require_once IPS_GetScriptFile(GetLocalConfig('SECURITY_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$all_outside = GetValueBoolean(47438);

$msg = '';
if ($all_outside) {
    $s = '';
    $is_tilted = false;
    $is_open = false;

    $status = GetValueInteger(43771);
    switch ($status) {
        case 1: // lüften
            $is_tilted = true;
            break;
        case 2: // offen
            $is_open = true;
            break;
        default:
            break;
    }
    $visuList = Security_CheckGroup('kritische');
    foreach ($visuList as $visu) {
        switch ($visu['state']) {
            case 1: // lüften
                $s .= '- ' . $visu['roomName'] . '\\' . $visu['devName'] . ' (lüften)' . PHP_EOL;
                break;
            case 2: // offen
                $s .= '- ' . $visu['roomName'] . '\\' . $visu['devName'] . ' (offen)' . PHP_EOL;
                break;
            default:
                break;
        }
    }

    $status = GetValueInteger(16960);
    switch ($status) {
        case 2: // offen
            $is_open = true;
            break;
        default:
            break;
    }
    $visuList = Security_CheckGroup('wichtige');
    foreach ($visuList as $visu) {
        switch ($visu['state']) {
            case 2: // offen
                $s .= '- ' . $visu['roomName'] . '\\' . $visu['devName'] . ' (offen)' . PHP_EOL;
                break;
            default:
                break;
        }
    }

    $status = GetValueInteger(54417);
    switch ($status) {
        case 2: // offen
            $is_open = true;
            break;
        default:
            break;
    }
    $visuList = Security_CheckGroup('sonstige');
    foreach ($visuList as $visu) {
        switch ($visu['state']) {
            case 2: // offen
                $s .= '- ' . $visu['roomName'] . '\\' . $visu['devName'] . ' (offen)' . PHP_EOL;
                break;
            default:
                break;
        }
    }

    if ($is_tilted || $is_open) {
        $txt = 'alle abwesend und unverschlossene Türen/Fenster' . PHP_EOL . $s;
        Notice_TriggerRule(50864, $txt, '', '', []);
        $msg = 'sent notifiction';
    }

    RequestAction(56303, true);
} else {
    RequestAction(56303, false);
}

IPS_LogMessage($scriptName, $scriptInfo . ': alle abwesend=' . bool2str($all_outside) . ' => ' . $msg);
