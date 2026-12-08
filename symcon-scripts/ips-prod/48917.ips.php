<?php

declare(strict_types=1);

$scriptID = $_IPS['SELF'];
$instID = IPS_GetParent($scriptID);
$data = ZW_GetInformation($instID);
$jdata = json_decode($data, true);

foreach (['NodePacketSend', 'NodePacketReceived', 'NodePacketFailed'] as $name) {
    $varID = IPS_GetObjectIDByName($name, $scriptID);
    $val = (int) $jdata[$name];
    if (GetValueInteger($varID) != $val) {
        SetValueInteger($varID, $val);
    }
}