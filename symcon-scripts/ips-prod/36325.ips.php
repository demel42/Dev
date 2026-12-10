<?php

declare(strict_types=1);

if (function_exists('GetLocalConfig') == false) {
    function GetLocalConfig(string $ident)
    {
        $script_map = [
            'GLOBAL_HELPER'               => 15814,
            'INSTANCE_REVISE_HELPER'      => 34845,
            'HM_INSTANCE_REVISE_HELPER'   => 59730,
            'VARIABLE_HELPER'             => 51711,
            'VARIABLEPROFILE_HELPER'      => 19170,
            'PRESENTATIONTEMPLATE_HELPER' => 26408,
            'EVENT_HELPER'                => 26218,
            'INVENTORY_HELPER'            => 31726,
            'SECURITY_HELPER'             => 45320,
            'IMAP_HELPER'                 => 35032,
            'JPGRAPH_HELPER'              => 46763,
        ];
        $object_map = [
            'NOTICE_RULE_SYSADM'  => 33748,
            'NOTICE_RULE_ALERT'   => 54532,
            'NOTICE_RULE_WARNING' => 15934,
        ];
        $guid2inst_map = [
            'Archive Control'  => '{43192F0B-135B-4CE7-A0A7-1475603F3060}',
            'Connect Control'  => '{9486D575-BE8C-4ED8-B5B5-20930E26DE6F}',
            'Location Control' => '{45E97A63-F870-408A-B259-2933F7EABF74}',
            'Module Control'   => '{B8A5067A-AFC2-3798-FEDC-BCD02A45615E}',
            'Store Control'    => '{F45B5D1F-56AE-4C61-9AB2-C87C63149EC3}',
            'Util Control'     => '{B69010EA-96D5-46DF-B885-24821B8C8DBD}',
            'NoticeBase'       => '{4CF21C1E-B0F8-5535-8B5D-01ADDDB5DFD7}',
        ];
        $other_map = [
        ];

        $ret = false;
        if (isset($script_map[$ident])) {
            if (IPS_ScriptExists($script_map[$ident])) {
                $ret = $script_map[$ident];
            }
        } elseif (isset($object_map[$ident])) {
            if (IPS_ObjectExists($object_map[$ident])) {
                $ret = $object_map[$ident];
            }
        } elseif (isset($guid2inst_map[$ident])) {
            $ids = IPS_GetInstanceListByModuleID($guid2inst_map[$ident]);
            if (count($ids) > 0) {
                $ret = $ids[0];
            }
        } elseif (isset($other_map[$ident])) {
            $ret = $other_map[$ident];
        } else {
            switch ($ident) {
                case 'Geräte-Typen':
                case 'Geräte-Status':
                case 'Räume':
                case 'Visualisierungen':
                case 'Sicherheit':
                case 'Energieverbrauch':
                    $ret = @IPS_GetObjectIDByName($ident, 0);
                    break;
                case 'Drinnen':
                case 'Draussen':
                    $parID = @IPS_GetObjectIDByName('Standard', GetLocalConfig('Visualisierungen'));
                    if ($parID != false) {
                        $ret = @IPS_GetObjectIDByName($ident, $parID);
                    }
                    break;
                case 'Sicherheit-Gruppen':
                    $ret = @IPS_GetObjectIDByName('Gruppen', GetLocalConfig('Sicherheit'));
                    break;
                case 'Aktions-Scripte':
                case 'System-Scripte':
                    $parID = @IPS_GetObjectIDByName('Scripte', 0);
                    if ($parID != false) {
                        $ret = @IPS_GetObjectIDByName($ident, $parID);
                    }
                    break;
                default:
                    break;
            }
        }
        if ($ret === false) {
            IPS_LogMessage(__FUNCTION__, 'configuration with keyword "' . $ident . '" not found');
        }
        return $ret;
    }
}
