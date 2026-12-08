<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

function cmp($a, $b)
{
    $a_type = $a['type'];
    $b_type = $b['type'];
    if ($a_type != $b_type) {
        return (strcmp($a_type, $b_type) < 0) ? -1 : 1;
    }

    $a_room = iconv('UTF-8', 'ASCII//TRANSLIT', $a['room']);
    $b_room = iconv('UTF-8', 'ASCII//TRANSLIT', $b['room']);
    if ($a_room != $b_room) {
        return (strcmp($a_room, $b_room) < 0) ? -1 : 1;
    }

    $a_name = iconv('UTF-8', 'ASCII//TRANSLIT', preg_replace('/ \(:[0-9]*\)$/', '', $a['name']));
    $b_name = iconv('UTF-8', 'ASCII//TRANSLIT', preg_replace('/ \(:[0-9]*\)$/', '', $b['name']));
    if ($a_name != $b_name) {
        return (strcmp($a_name, $b_name) < 0) ? -1 : 1;
    }

    $a_addr = $a['addr'];
    $b_addr = $b['addr'];
    if ($a_addr != $b_addr) {
        return (strcmp($a_addr, $b_addr) < 0) ? -1 : 1;
    }

    $a_chan = $a['chan'];
    $b_chan = $b['chan'];
    if ($a_chan != $b_chan) {
        return (strcmp($a_chan, $b_chan) < 0) ? -1 : 1;
    }

    return $a['instID'] - $b['instID'];
}

$entryV = [];

$instIDs = IPS_GetInstanceListByModuleID('{EE4A81C6-5C90-4DB7-AD2F-F6BBD521412E}');  // HomeMatic
foreach ($instIDs as $instID) {
    $inst = IPS_GetInstance($instID);

    $addr = IPS_GetProperty($instID, 'Address');
    $chan = preg_replace('/^[^:]*:/', '', $addr);
    $addr = preg_replace('/:[0-9]*$/', '', $addr);

    $emulateStatus = IPS_GetProperty($instID, 'EmulateStatus');
    $type = Util_Gerate2Typ($instID);

    $room = IPS_GetName(IPS_GetParent($instID));
    $name = IPS_GetName($instID);

    $entryV[] = [
        'room'          => $room,
        'name'          => $name,
        'instID'        => $instID,
        'type'          => $type,
        'addr'          => $addr,
        'chan'          => $chan,
        'emulateStatus' => $emulateStatus,
    ];
}

usort($entryV, 'cmp');
echo print_r($entryV, true);
