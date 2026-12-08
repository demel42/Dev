<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$catID = IPS_GetObjectIDByName('Geräte', GetLocalConfig('Energieverbrauch'));

$Homematic_varIDs = [];
$instIDs = IPS_GetInstanceListByModuleID('{EE4A81C6-5C90-4DB7-AD2F-F6BBD521412E}'); // HomeMatic
foreach ($instIDs as $instID) {
    $varID = @IPS_GetObjectIDByIdent('ENERGY_COUNTER', $instID);
    if ($varID == false) {
        continue;
    }
    $Homematic_varIDs[] = $varID;
}

$Tasmota_varIDs = [];
$instIDs = IPS_GetInstanceListByModuleID('{1349F095-4820-4DB8-82EB-C1E93E680F08}'); // Tasmota
foreach ($instIDs as $instID) {
    $varID = @IPS_GetObjectIDByIdent('Tasmota_POWTotal', $instID);
    if ($varID == false) {
        continue;
    }
    $Tasmota_varIDs[] = $varID;
}

$varIDs = [];
$varID2lnkID = [];

$chldIDs = IPS_GetChildrenIDs($catID);
foreach ($chldIDs as $chldID) {
    $obj = IPS_GetObject($chldID);
    if ($obj['ObjectType'] != OBJECTTYPE_LINK) {
        continue;
    }

    $varID = IPS_GetLink($chldID)['TargetID'];

    if (IPS_VariableExists($varID) == false) {
        echo '  delete linkID ' . $chldID . ' for varID ' . $varID . PHP_EOL;
        IPS_DeleteLink($chldID);
        continue;
    }
    $varID2lnkID[$varID] = $chldID;
    $varIDs[] = $varID;
}

foreach ($Homematic_varIDs as $varID) {
    if (in_array($varID, $varIDs)) {
        $lnkID = $varID2lnkID[$varID];
        echo '  preserve linkID ' . $lnkID . ' for varID ' . $varID . PHP_EOL;
        continue;
    }

    $instID = IPS_GetParent($varID);
    $parID = IPS_GetParent($instID);
    $name = IPS_GetName($instID);
    $name = preg_replace('/ \(:[0-9]*\)$/', '', $name);
    $name = IPS_GetName($parID) . '\\' . $name;

    $lnkID = IPS_CreateLink();
    IPS_SetName($lnkID, $name);
    IPS_SetParent($lnkID, $catID);
    IPS_SetLinkTargetID($lnkID, $varID);
    echo '  create linkID ' . $lnkID . ' for varID ' . $varID . PHP_EOL;
}

foreach ($Tasmota_varIDs as $varID) {
    if (in_array($varID, $varIDs)) {
        $lnkID = $varID2lnkID[$varID];
        echo '  preserve linkID ' . $lnkID . ' for varID ' . $varID . PHP_EOL;
        continue;
    }

    $instID = IPS_GetParent($varID);
    $parID = IPS_GetParent($instID);
    $name = IPS_GetName($instID);

    $lnkID = IPS_CreateLink();
    IPS_SetName($lnkID, $name);
    IPS_SetParent($lnkID, $catID);
    IPS_SetLinkTargetID($lnkID, $varID);
    echo '  create linkID ' . $lnkID . ' for varID ' . $varID . PHP_EOL;
}
