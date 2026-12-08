<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

function Make_ShellyPowerCycle($destID)
{
    $varActionID = IPS_GetObjectIDByName('Shelly.PowerCycle', GetLocalConfig('Aktions-Scripte'));

    $varID = IPS_CreateVariable(VARIABLETYPE_BOOLEAN);
    IPS_SetParent($varID, $destID);
    IPS_SetName($varID, 'Neustart');
    IPS_SetIdent($varID, 'POWERCYCLE');
    SetValueBoolean($varID, false);
    IPS_SetVariableCustomProfile($varID, 'Local.PowerCycle');
    IPS_SetVariableCustomAction($varID, $varActionID);
    IPS_SetPosition($varID, 98);

    $varActionID = IPS_GetObjectIDByName('IPS.SetValue', GetLocalConfig('Aktions-Scripte'));

    $varID = IPS_CreateVariable(VARIABLETYPE_INTEGER);
    IPS_SetParent($varID, $destID);
    IPS_SetName($varID, 'Dauer eines Neustarts');
    IPS_SetIdent($varID, 'POWERCYCLE_DELAY');
    SetValueInteger($varID, 3);
    IPS_SetVariableCustomProfile($varID, 'Local.Sekunden');
    IPS_SetVariableCustomAction($varID, $varActionID);
    IPS_SetPosition($varID, 99);
}

// Make_ShellyPowerCycle(<instID von "Shelly">);