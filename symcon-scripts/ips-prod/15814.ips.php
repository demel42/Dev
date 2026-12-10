<?php

declare(strict_types=1);

// ********* allgemeine Hilfsfunktionen *********

// Ausgabe einer bool
function bool2str($bval)
{
    if (is_bool($bval)) {
        return $bval ? 'true' : 'false';
    }
    return $bval;
}

// Sekunden in Menschen-lesbares Format umwandeln
function seconds2duration($sec)
{
    $duration = '';
    if ($sec > 3600) {
        $duration .= sprintf('%dh', floor($sec / 3600));
        $sec = $sec % 3600;
    }
    if ($sec > 60) {
        $duration .= sprintf('%dm', floor($sec / 60));
        $sec = $sec % 60;
    }
    if ($sec > 0) {
        $duration .= sprintf('%ds', $sec);
        $sec = floor($sec);
    }

    return $duration;
}

// damit kann man prüfen, ob eine IP-Adresse im eigegen Netz ist
function Util_IpInNet($net, $netmask, $ip)
{
    $bcast = ip2long($net);
    $smask = ip2long($netmask);
    $ipadr = ip2long($ip);
    return (($ipadr & $smask) == (($bcast & $smask) & $smask)) ? true : false;
}

// ********* IPS-Hilfsfunktionen *********

// Ermitteln des Geräte-Typs
function Util_Gerate2Typ($deviceID)
{
    $obj = IPS_GetObject($deviceID);
    $typeName = '';
    /*
    $typeName = $obj['ObjectInfo'];
    if ($typeName != '') {
        return $typeName;
    }
     */
    $typIDs = IPS_GetChildrenIDs(GetLocalConfig('Geräte-Typen'));
    foreach ($typIDs as $typID) {
        $chldIDs = IPS_GetChildrenIDs($typID);
        foreach ($chldIDs as $chldID) {
            $obj = IPS_GetObject($chldID);
            if ($obj['ObjectType'] != OBJECTTYPE_LINK) {
                continue;
            }
            $lnk = IPS_GetLink($chldID);
            if ($lnk['TargetID'] == $deviceID) {
                $typeName = IPS_GetName($typID);
                break;
            }
            if ($typeName != '') {
                break;
            }
        }
    }
    return $typeName;
}

// ********* HomeMatic-Hilfsfunktionen *********

function HM_GetInstanceForChannel($instID, $channel)
{
    $addr = IPS_GetProperty($instID, 'Address');
    $addr = preg_replace('/:[0-9]*$/', '', $addr);
    $search = $addr . ':' . $channel;
    $ret = false;
    $instIDs = IPS_GetInstanceListByModuleID('{EE4A81C6-5C90-4DB7-AD2F-F6BBD521412E}');  // HomeMatic
    foreach ($instIDs as $id) {
        if (IPS_GetProperty($id, 'Address') == $search) {
            $ret = $id;
            break;
        }
    }
    if ($ret === false) {
        IPS_LogMessage(__FUNCTION__, 'no instance for ' . $search . ' (' . HM_PrintTarget($instID) . ')');
    }
    return $ret;
}

function HM_PrintTarget($instID)
{
    return $instID . '(' . IPS_GetName(IPS_GetParent($instID)) . '\\' . IPS_GetName($instID) . ')';
}

function HM_PauseWrites()
{
    $n = 5;
    IPS_Sleep($n * 1000);
    return $n;
}

// ********* Schaltaktor (HM-LC-Sw1-FM, HM-LC-Sw2-FM, HM-LC-Sw2PBU-FM, HmIP-BS2, HmIP-BSM, HmIP-FSI16, HmIP-FSM, HmIP-FSM16, HmIP-PCBS, HmIP-PCBS-BAT, HmIP-PS, HmIP-PSM, HmIP-PSM-2)

function HM_SwitchPowerOn($instID)
{
    $time_start = microtime(true);
    $r = @RequestAction(IPS_GetObjectIDByIdent('STATE', $instID), true);
    $duration = round(microtime(true) - $time_start, 2);
    if ($r == false) {
        // echo __FUNCTION__ . '(' . HM_PrintTarget($instID) . ') failed after ' . $duration . 's' . PHP_EOL;
        $n = HM_PauseWrites();
        IPS_LogMessage(__FUNCTION__, 'RequestAction(' . HM_PrintTarget($instID) . '\\STATE, true) failed after ' . $duration . 's, paused ' . $n . 's');
    }
    return $r;
}

function HM_SwitchPowerOff($instID)
{
    $time_start = microtime(true);
    $r = @RequestAction(IPS_GetObjectIDByIdent('STATE', $instID), false);
    $duration = round(microtime(true) - $time_start, 2);
    if ($r == false) {
        // echo __FUNCTION__ . '(' . HM_PrintTarget($instID) . ') failed after ' . $duration . 's' . PHP_EOL;
        $n = HM_PauseWrites();
        IPS_LogMessage(__FUNCTION__, 'RequestAction(' . HM_PrintTarget($instID) . '\\STATE, false) failed after ' . $duration . 's, paused ' . $n . 's');
    }
    return $r;
}

function HM_SwitchPowerPulse($instID, $delay)
{
    $time_start = microtime(true);
    $r = @RequestAction(IPS_GetObjectIDByIdent('STATE', $instID), true);
    $duration = round(microtime(true) - $time_start, 2);
    if ($r == false) {
        // echo __FUNCTION__ . '(' . HM_PrintTarget($instID) . ') failed after ' . $duration . 's' . PHP_EOL;
        $n = HM_PauseWrites();
        IPS_LogMessage(__FUNCTION__, 'RequestAction(' . HM_PrintTarget($instID) . '\\STATE, true) failed after ' . $duration . 's, paused ' . $n . 's');
    }
    IPS_Sleep($delay);
    $time_start = microtime(true);
    $r = @RequestAction(IPS_GetObjectIDByIdent('STATE', $instID), false);
    $duration = round(microtime(true) - $time_start, 2);
    if ($r == false) {
        // echo __FUNCTION__ . '(' . HM_PrintTarget($instID) . ') failed after ' . $duration . 's' . PHP_EOL;
        $n = HM_PauseWrites();
        IPS_LogMessage(__FUNCTION__, 'RequestAction(' . HM_PrintTarget($instID) . '\\STATE, false) failed after ' . $duration . 's, paused ' . $n . 's');
    }
    return $r;
}

// ********* Dimmer (HM-LC-Dim1TPBU-FM, HmIP-BDT, HmIP-FDT)

function HM_Dimmer_InstID4Level($instID)
{
    $type = Util_Gerate2Typ($instID);
    switch ($type) {
        case 'HM-LC-Dim1TPBU-FM':
            $chan = HM_GetInstanceForChannel($instID, '1');
            break;
        default:
            $chan = HM_GetInstanceForChannel($instID, '2');
            break;
    }
    return $chan;
}

function HM_DimmerOn($instID)
{
    $chan = HM_Dimmer_InstID4Level($instID);
    $level = 0.7;
    $time_start = microtime(true);
    $r = @RequestAction(IPS_GetObjectIDByIdent('LEVEL', $chan), $level);
    $duration = round(microtime(true) - $time_start, 2);
    if ($r == false) {
        // echo __FUNCTION__ . '(' . HM_PrintTarget($chan) . ') failed after ' . $duration . 's' . PHP_EOL;
        $n = HM_PauseWrites();
        IPS_LogMessage(__FUNCTION__, 'RequestAction(' . HM_PrintTarget($chan) . '\\LEVEL, ' . $level . ') failed after ' . $duration . 's, paused ' . $n . 's');
    }
    return $r;
}

function HM_DimmerOff($instID)
{
    $chan = HM_Dimmer_InstID4Level($instID);
    $level = 0;
    $time_start = microtime(true);
    $r = @RequestAction(IPS_GetObjectIDByIdent('LEVEL', $chan), $level);
    $duration = round(microtime(true) - $time_start, 2);
    if ($r == false) {
        // echo __FUNCTION__ . '(' . HM_PrintTarget($chan) . ') failed after ' . $duration . 's' . PHP_EOL;
        $n = HM_PauseWrites();
        IPS_LogMessage(__FUNCTION__, 'RequestAction(' . HM_PrintTarget($chan) . '\\LEVEL, ' . $level . ') failed after ' . $duration . 's, paused ' . $n . 's');
    }
    return $r;
}

// ********* Thermostat (HmIP-BWTH, HmIP-eTRV-2, HmIP-eTRV-E, HmIP-WTH-1, HmIP-WTH-2)

// Darstellung des Thermostat-Betriebsmodus
function HM_ThermoMode2Str($mode)
{
    switch ($mode) {
        case '0':
            $mode = 'auto';
            break;
        case '1':
            $mode = 'manu';
            break;
        case '2':
            $mode = 'party';
            break;
        case '3':
            $mode = 'boost';
            break;
        default:
            $mode = '';
            break;
    }
    return $mode;
}

// Setzen des Betriebsmodus
function HM_ThermoSetMode($instID, $mode)
{
    $r = false;
    $type = Util_Gerate2Typ($instID);
    switch ($type) {
        case 'HmIP-BWTH':
        case 'HmIP-eTRV-2':
        case 'HmIP-eTRV-E':
        case 'HmIP-WTH-1':
        case 'HmIP-WTH-2':
            $chan1 = HM_GetInstanceForChannel($instID, '1');
            switch ($mode) {
                case 'auto':
                    $time_start = microtime(true);
                    $r = @RequestAction(IPS_GetObjectIDByIdent('SET_POINT_MODE', $chan1), 0);
                    $duration = round(microtime(true) - $time_start, 2);
                    if ($r == false) {
                        // echo __FUNCTION__ . '(' . HM_PrintTarget($chan1) . ') failed after ' . $duration . 's' . PHP_EOL;
                        $n = HM_PauseWrites();
                        IPS_LogMessage(__FUNCTION__, 'RequestAction(' . HM_PrintTarget($chan1) . '\\SET_POINT_MODE, 0) failed after ' . $duration . 's, paused ' . $n . 's');
                    }
                    break;
                case 'manu':
                    $time_start = microtime(true);
                    $r = @RequestAction(IPS_GetObjectIDByIdent('SET_POINT_MODE', $chan1), 1);
                    $duration = round(microtime(true) - $time_start, 2);
                    if ($r == false) {
                        // echo __FUNCTION__ . '(' . HM_PrintTarget($chan1) . ') failed after ' . $duration . 's' . PHP_EOL;
                        $n = HM_PauseWrites();
                        IPS_LogMessage(__FUNCTION__, 'RequestAction(' . HM_PrintTarget($chan1) . '\\SET_POINT_MODE, 1) failed after ' . $duration . 's, paused ' . $n . 's');
                    }
                    break;
                default:
                    // echo __FUNCTION__ . '(' . HM_PrintTarget($chan1) . '): unsupported mode \'' . $mode . '\'' . PHP_EOL;
                    break;
            }
            break;
        default:
            // echo __FUNCTION__ . '(' . HM_PrintTarget($instID) . '): unsupported type \'' . $type . '\'' . PHP_EOL;
            break;
    }
    return $r;
}

// Ermitteln des Betriebsmodus
function HM_ThermoGetMode($instID)
{
    $type = Util_Gerate2Typ($instID);
    switch ($type) {
        case 'HmIP-BWTH':
        case 'HmIP-eTRV-2':
        case 'HmIP-eTRV-E':
        case 'HmIP-WTH-1':
        case 'HmIP-WTH-2':
            $chan1 = HM_GetInstanceForChannel($instID, '1');
            $mode = GetValueInteger(IPS_GetObjectIDByIdent('SET_POINT_MODE', $chan1));
            $mode = HM_ThermoMode2Str($mode);
            break;
        default:
            // echo __FUNCTION__ . '(' . HM_PrintTarget($instID) . '): unsupported type \'' . $type . '\'' . PHP_EOL;
            $mode = '';
            break;
    }
    return $mode;
}

// Sicherstellen, das nur "manu" oder "boost" eingestellt ist
function HM_ThermoAdjustMode($instID)
{
    $mode = HM_ThermoGetMode($instID);
    if ($mode != 'manu' && $mode != 'boost') {
        $new_mode = 'manu';
        HM_ThermoSetMode($instID, $new_mode);
        IPS_LogMessage(__FUNCTION__ . '(' . $_IPS['SELF'] . ')', 'instID=' . $instID . ', mode=' . $mode . ' => ' . $new_mode);
    }
}

// Betriebsmodus setzen
function HM_ThermoSetControlMode($instID, $mode)
{
    $chan1 = HM_GetInstanceForChannel($instID, '1');
    $r = false;
    $type = Util_Gerate2Typ($chan1);
    switch ($type) {
        case 'HmIP-BWTH':
        case 'HmIP-eTRV-2':
        case 'HmIP-eTRV-E':
        case 'HmIP-WTH-1':
        case 'HmIP-WTH-2':
            $time_start = microtime(true);
            $r = @HM_WriteValueInteger($chan1, 'CONTROL_MODE', $mode);
            $duration = round(microtime(true) - $time_start, 2);
            if ($r == false) {
                // echo __FUNCTION__ . '(' . HM_PrintTarget($chan1) . ') failed after ' . $duration . 's' . PHP_EOL;
                $n = HM_PauseWrites();
                IPS_LogMessage(__FUNCTION__, 'HM_WriteValueInteger(' . HM_PrintTarget($chan1) . '\\CONTROL_MODE, ' . $mode . ') failed after ' . $duration . 's, paused ' . $n . 's');
            }
            break;
        default:
            // echo __FUNCTION__ . '(' . HM_PrintTarget($chan1) . '): unsupported type \'' . $type . '\'' . PHP_EOL;
            break;
    }
    return $r;
}

// Fenster-Kontakt setzen
function HM_ThermoSetWindowState($instID, $state)
{
    $chan1 = HM_GetInstanceForChannel($instID, '1');
    $r = false;
    $type = Util_Gerate2Typ($chan1);
    switch ($type) {
        case 'HmIP-BWTH':
        case 'HmIP-eTRV-2':
        case 'HmIP-eTRV-E':
        case 'HmIP-WTH-1':
        case 'HmIP-WTH-2':
            $time_start = microtime(true);
            $r = @HM_WriteValueInteger($chan1, 'WINDOW_STATE', $state);
            $duration = round(microtime(true) - $time_start, 2);
            if ($r == false) {
                // echo __FUNCTION__ . '(' . HM_PrintTarget($chan1) . ') failed after ' . $duration . 's' . PHP_EOL;
                $n = HM_PauseWrites();
                IPS_LogMessage(__FUNCTION__, 'HM_WriteValueInteger(' . HM_PrintTarget($chan1) . '\\WINDOW_STATE, ' . $state . ') failed after ' . $duration . 's, paused ' . $n . 's');
            }
            break;
        default:
            // echo __FUNCTION__ . '(' . HM_PrintTarget($chan1) . '): unsupported type \'' . $type . '\'' . PHP_EOL;
            break;
    }
    return $r;
}

// ********* Rolladenaktor (HmIP-BROLL, HmIP-BROLL-2, HmIP-FROLL)

function HM_ShutterMoveUp($instID)
{
    $chan4 = HM_GetInstanceForChannel($instID, '4');
    $level = 1;
    $time_start = microtime(true);
    $r = @RequestAction(IPS_GetObjectIDByIdent('LEVEL', $chan4), $level);
    $duration = round(microtime(true) - $time_start, 2);
    if ($r == false) {
        // echo __FUNCTION__ . '(' . HM_PrintTarget($chan4) . ') failed after ' . $duration . 's' . PHP_EOL;
        $n = HM_PauseWrites();
        IPS_LogMessage(__FUNCTION__, 'RequestAction(' . HM_PrintTarget($chan4) . '\\LEVEL, ' . $level . ') failed after ' . $duration . 's, paused ' . $n . 's');
    }
    return $r;
}

function HM_ShutterMoveDown($instID)
{
    $chan4 = HM_GetInstanceForChannel($instID, '4');
    $level = 0;
    $time_start = microtime(true);
    $r = @RequestAction(IPS_GetObjectIDByIdent('LEVEL', $chan4), $level);
    $duration = round(microtime(true) - $time_start, 2);
    if ($r == false) {
        // echo __FUNCTION__ . '(' . HM_PrintTarget($chan4) . ') failed after ' . $duration . 's' . PHP_EOL;
        $n = HM_PauseWrites();
        IPS_LogMessage(__FUNCTION__, 'RequestAction(' . HM_PrintTarget($chan4) . '\\LEVEL, ' . $level . ') failed after ' . $duration . 's, paused ' . $n . 's');
    }
    return $r;
}

function HM_ShutterStop($instID)
{
    $chan4 = HM_GetInstanceForChannel($instID, '4');
    $time_start = microtime(true);
    $r = @HM_WriteValueBoolean($chan4, 'STOP', true);
    $duration = round(microtime(true) - $time_start, 2);
    if ($r == false) {
        // echo __FUNCTION__ . '(' . HM_PrintTarget($chan4) . ') failed after ' . $duration . 's' . PHP_EOL;
        $n = HM_PauseWrites();
        IPS_LogMessage(__FUNCTION__, 'HM_WriteValueBoolean(' . HM_PrintTarget($chan4) . '\\STOP, true) failed after ' . $duration . 's, paused ' . $n . 's');
    }
    return $r;
}

function HM_ShutterSyncLevel($instID)
{
    $chan3 = HM_GetInstanceForChannel($instID, '3');
    $chan4 = HM_GetInstanceForChannel($instID, '4');
    $activity = GetValueInteger(IPS_GetObjectIDByIdent('ACTIVITY_STATE', $chan3));
    for ($i = 0; $activity != 3 /* steht */ && $i < 10; $i++) {
        IPS_Sleep(500);
        $activity = GetValueInteger(IPS_GetObjectIDByIdent('ACTIVITY_STATE', $chan3));
    }
    if ($activity == 3 /* steht */) {
        IPS_Sleep(500);
        $actual_level = GetValueFloat(IPS_GetObjectIDByIdent('LEVEL', $chan3));
        $target_level = GetValueFloat(IPS_GetObjectIDByIdent('LEVEL', $chan4));
        if ($target_level != $actual_level) {
            IPS_LogMessage(__FUNCTION__, 'actual_level=' . $actual_level . ', target_level=' . $target_level);
            $time_start = microtime(true);
            $r = @RequestAction(IPS_GetObjectIDByIdent('LEVEL', $chan4), $actual_level);
            $duration = round(microtime(true) - $time_start, 2);
            if ($r == false) {
                // echo __FUNCTION__ . '(' . HM_PrintTarget($chan4) . ') failed after ' . $duration . 's' . PHP_EOL;
                $n = HM_PauseWrites();
                IPS_LogMessage(__FUNCTION__, 'RequestAction(' . HM_PrintTarget($chan4) . '\\LEVEL, ' . $actual_level . ') failed after ' . $duration . 's, paused ' . $n . 's');
            }
        }
    }
}

function HM_ShutterGetMinimumLevel($instID)
{
    $chan4 = HM_GetInstanceForChannel($instID, '4');

    $limit = 0;
    $varID = @IPS_GetObjectIDByIdent('MINIMUM_LEVEL_ACTIVE', $chan4);
    if ($varID != false && GetValueBoolean($varID) == true) {
        $varID = @IPS_GetObjectIDByIdent('MINIMUM_LEVEL', $chan4);
        if ($varID != false) {
            $limit = GetValueFloat($varID);
        }
    }
    return $limit;
}

// HmIP-QR dekodieren

function HM_DecodeQr($qr)
{
    $result = ['QR' => $qr];

    if (preg_match('/^SG(\w{24})$/', $qr, $r) && count($r) == 2) {
        $sgtin_qr = $r[1];
        $key_qr = '';
    } elseif (preg_match('/^EQ01SG(\w{24})DLK(\w{32})$/', $qr, $r) && count($r) == 3) {
        $sgtin_qr = $r[1];
        $key_qr = $r[2];
    } else {
        $sgtin_qr = '';
        $key_qr = '';
    }

    if (strlen($sgtin_qr) == 24) {
        for ($c = [], $i = 0; $i < 6; $i++) {
            $c[] = substr($sgtin_qr, $i * 4, 4);
        }
        $result['SGTIN'] = implode('-', $c);
        $result['SERIAL'] = substr($sgtin_qr, 10, 14);
    }

    if (strlen($key_qr) == 32) {
        for ($c = [], $j = 0; $j < 32; $j++) {
            $a = hexdec($key_qr[$j]);
            $i = 0;
            do {
                $v = ($i < count($c) ? $c[$i] : 0) * 16 + $a;
                $c[$i] = $v % 32;
                $a = (int) ($v / 32);
                $i++;
            } while ($a || $i < count($c));
        }
        for ($key = '', $i = 0; $i < count($c); $i++) {
            $key = '0123456789ABCEFGHJKLMNPQRSTUWXYZ'[$c[$i]] . $key;
            if (in_array($i, [5, 10, 15, 20])) {
                $key = '-' . $key;
            }
        }
        $result['KEY'] = $key;
    }

    return $result;
}

// ********* allgemeine Geräte-Hilfsfunktionen *********

function GetNoticeBase()
{
    return GetLocalConfig('NoticeBase');
}

function CreateVariable(int $parent, string $ident, string $name, int $varType, string $varProf, int $action, int $pos)
{
    if ($ident == '') {
        $varID = @IPS_GetObjectIDByName($name, $parent);
    } else {
        $varID = @IPS_GetObjectIDByIdent($ident, $parent);
    }
    if ($varID == false) {
        $varID = IPS_CreateVariable($varType);
        IPS_SetName($varID, $name);
        IPS_SetParent($varID, $parent);
        if ($ident != '') {
            IPS_SetIdent($varID, $ident);
        }
        if ($varProf != '') {
            IPS_SetVariableCustomProfile($varID, $varProf);
        }
        if ($action > 0) {
            IPS_SetVariableCustomAction($varID, $action);
        }
        IPS_SetPosition($varID, $pos);
    }
    return $varID;
}

function IsGUID(string $guid)
{
    $pattern = '/^(\{)?[a-f0-9]{8}-([a-f0-9]{4}-){3}[a-f0-9]{12}(?(1)\})$/i';
    if (preg_match($pattern, $guid)) {
        return true;
    } else {
        return false;
    }
}

function SearchPresentationTemplate(string $presentation, string $template = '')
{
    if (IPS_GetKernelVersion() < 8.0) {
        return false;
    }

    $r = [];

    if (IsGUID($presentation)) {
        $pGUID = $presentation;
    } else {
        $pGUID = '';
        $presV = json_decode(IPS_GetPresentations(), true);
        foreach ($presV as $pres) {
            if ($pres['caption'] == $presentation) {
                $pGUID = $pres['id'];
                break;
            }
        }
    }
    if ($pGUID == '') {
        return false;
    }

    $r['PRESENTATION'] = $pGUID;

    if ($template != '') {
        if (IsGUID($template)) {
            $tGUID = $template;
        } else {
            $tGUID = '';
            foreach (IPS_GetTemplateListByPresentation($pGUID) as $tID) {
                $templ = IPS_GetTemplate($tID);
                if ($templ['DisplayName'] == $template) {
                    $tGUID = $tID;
                    break;
                }
            }
            if ($tGUID == '') {
                return false;
            }
        }
        $r['TEMPLATE'] = $tGUID;
    }

    return $r;
}

// PRESENTATION/TEMPLATE einer Darstellung, die per Namen angegeben sind, in GUIDs auflösen (GUIDs bleiben unverändert)
function ResolveCustomPresentation(array $customPresentation)
{
    $presentation = (string) ($customPresentation['PRESENTATION'] ?? '');
    $template = (string) ($customPresentation['TEMPLATE'] ?? '');
    if ($presentation == '') {
        return $customPresentation;
    }
    if (IsGUID($presentation) && ($template == '' || IsGUID($template))) {
        return $customPresentation;
    }
    $r = SearchPresentationTemplate($presentation, $template);
    if ($r == false) {
        return false;
    }
    return array_merge($customPresentation, $r);
}

// Gegenstück zu ResolveCustomPresentation(): GUID eines eigenen Templates durch dessen Namen ersetzen
// (die GUID wird von IPS_CreateTemplate() vergeben und ist auf jedem System anders; die mitgelieferten Templates bleiben als GUID)
function NameCustomPresentation(array $customPresentation)
{
    $template = (string) ($customPresentation['TEMPLATE'] ?? '');
    if (IsGUID($template) && IPS_TemplateExists($template)) {
        $templ = IPS_GetTemplate($template);
        if ($templ['IsReadOnly'] == false) {
            $customPresentation['TEMPLATE'] = $templ['DisplayName'];
        }
    }
    return $customPresentation;
}
