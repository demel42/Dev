<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

function RunDeviceGroup(int $grpID, string $value)
{
    if (IPS_ObjectExists($grpID) == false) {
        IPS_LogMessage(__FUNCTION__ . ' grpID ' . $grpID . ' not found');
        return false;
    }
    $grp = IPS_GetName($grpID);
    $objIDs = IPS_GetChildrenIDs($grpID);
    foreach ($objIDs as $objID) {
        $obj = IPS_GetObject($objID);
        if ($obj['ObjectType'] == OBJECTTYPE_LINK) {
            $lnk = IPS_GetLink($objID);
            $objID = $lnk['TargetID'];
            $obj = IPS_GetObject($objID);
        }

        $msg = 'Aktion "' . $grp . '": ' . IPS_GetName($obj['ParentID']) . '\\' . $obj['ObjectName'];
        $r = DeviceRequest($objID, $value, $msg);
        $severity = $r ? 'info' : 'warn';
        Notice_Log(GetNoticeBase(), $msg, $severity, []);
    }
}
