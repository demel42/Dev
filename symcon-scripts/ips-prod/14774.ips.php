<?php

declare(strict_types=1);

// Einmalig: alte Eigenschaft „actions“ in allen Instanzen von SwitchtimeDetermination leeren.
// Seit Modulversion 1.4 stehen die Aktionen in „time_definitions“; „actions“ ist ein Rest
// der Migration (enthält z. T. noch PHP-Code mit ExecuteDeviceRequest) und wird nicht ausgeführt.

$TEST_MODE = false;  // true: nur anzeigen, nichts ändern
$ONLY = [];           // nur diese Instanzen (leer = alle); 57502 (Test-Kopie) bereits erledigt

$moduleID = '{A7DF41FE-B7D0-391E-5D9C-10F3659F06AC}'; // SwitchtimeDetermination

$n = 0;
foreach (IPS_GetInstanceListByModuleID($moduleID) as $instID) {
    if ($ONLY != [] && in_array($instID, $ONLY) == false) {
        continue;
    }
    $old = (string) IPS_GetProperty($instID, 'actions');
    $actions = @json_decode($old, true);
    $cnt = is_array($actions) ? count($actions) : -1;
    $info = $instID . ' ' . IPS_GetName(IPS_GetParent($instID)) . '\\' . IPS_GetName($instID);
    if ($cnt == 0) {
        echo '   leer     ' . $info . PHP_EOL;
        continue;
    }
    echo '   ' . ($TEST_MODE ? 'würde' : 'leere') . '    ' . $info . ' (' . ($cnt < 0 ? 'ungültig' : $cnt . ' Einträge') . ')' . PHP_EOL;
    $n++;
    if ($TEST_MODE == false) {
        IPS_SetProperty($instID, 'actions', json_encode([]));
        IPS_ApplyChanges($instID);
    }
}
echo PHP_EOL . ($TEST_MODE ? 'TESTMODUS – nichts geändert. ' : '') . 'Betroffen: ' . $n . PHP_EOL;
