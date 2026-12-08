<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

function Make_Schaltplan($destID)
{
    $evnID = IPS_CreateEvent(EVENTTYPE_SCHEDULE);
    IPS_SetParent($evnID, $destID);
    IPS_SetName($evnID, 'Zeitplan');
    IPS_SetIcon($evnID, 'Database');
    IPS_SetHidden($evnID, true);

    $acName = ['Aus', 'Ein'];
    $evnColor = [0x0056D6, 0xF4ED1A];
    $evnValue = [false, true];

    $varActionID = IPS_GetObjectIDByName('IPS.SetValue', GetLocalConfig('Aktions-Scripte'));

    for ($i = 0; $i < count($acName); $i++) {
        $actionID = '{183D3E6B-6D4C-8D9A-9995-0455D657EFB3}';
        $actionParams = [
            'FAILURE_LOG' => 'Fehler: {LOCATION1} ({LOCATION2}) kann nicht gesetzt werden',
            'NOTICE_BASE' => GetNoticeBase(),
            'SUCCEED_LOG' => '"{LOCATION1} ({LOCATION2}) => {VALUE}"',
            'VALUE'       => $evnValue[$i],
        ];
        IPS_SetEventScheduleActionEx($evnID, $i + 1, $acName[$i], $evnColor[$i], $actionID, $actionParams);
    }

    IPS_SetEventScheduleGroup($evnID, 0, 0b1111111);
    IPS_SetEventScheduleGroupPoint($evnID, 0, 0, 0, 0, 0, 1);
}

// Make_Schaltplan(<varID von "Zustand">);