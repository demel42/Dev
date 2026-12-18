<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));
require_once IPS_GetScriptFile(GetLocalConfig('VARIABLEPROFILE_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$scriptID = $_IPS['SELF'];
$src_varID = IPS_GetParent($scriptID);

$sdata = GetValueString($src_varID);
$jdata = json_decode(mb_convert_encoding($sdata, 'UTF-8', 'ISO-8859-1'), true);
if ($jdata == false) {
    echo 'sdata="' . $sdata . '", json_error=' . json_last_error_msg() . PHP_EOL;
}

// echo print_r($jdata, true) . PHP_EOL;

// eigene Variablenprofile (Paket basics) bei Bedarf anlegen
foreach (['Local.Sekunden', 'Local.Load', 'Local.MB', 'Local.MHz'] as $profile) {
    if (IPS_VariableProfileExists($profile) == false) {
        VariableProfile_Create($profile, false);
    }
}

// Variablen, die noch die früheren Profile des Moduls ServerInfo haben, auf die neuen Profile umstellen
$profileMap = [
    'ServerInfo.Duration'    => 'Local.Sekunden',
    'ServerInfo.Load'        => 'Local.Load',
    'ServerInfo.MB'          => 'Local.MB',
    'ServerInfo.Frequency'   => 'Local.MHz',
    'ServerInfo.Usage'       => '~Progress',
    'ServerInfo.Temperature' => '~Temperature',
];
foreach (IPS_GetChildrenIDs($scriptID) as $childID) {
    if (IPS_VariableExists($childID) == false) {
        continue;
    }
    $profile = IPS_GetVariable($childID)['VariableCustomProfile'];
    if (isset($profileMap[$profile])) {
        IPS_SetVariableCustomProfile($childID, $profileMap[$profile]);
    }
}

$vpos = 1;

$uptime = $jdata['uptime'];
$varID = CreateVariable($scriptID, 'Uptime', 'Uptime', VARIABLETYPE_INTEGER, 'Local.Sekunden', 0, $vpos++);
SetValueInteger($varID, $uptime);
$varID = CreateVariable($scriptID, 'Uptime_Pretty', 'Uptime', VARIABLETYPE_STRING, '', 0, $vpos++);
$uptime_pretty = '';
if ($uptime > 84600) {
    $day = floor($uptime / 84600);
    $uptime = $uptime % 84600;

    $uptime -= floor($uptime % 60);
    if ($day > 3) {
        $uptime -= floor($uptime % 3600);
    }
    if ($day > 10) {
        $uptime -= floor($uptime % 86400);
    }

    $uptime_pretty .= sprintf('%dd', $day);
}
if ($uptime > 3600) {
    $hour = floor($uptime / 3600);
    $uptime = $uptime % 3600;

    $uptime_pretty .= sprintf('%dh', $hour);
}
if ($uptime > 60) {
    $min = floor($uptime / 60);
    $uptime = $uptime % 60;

    $uptime_pretty .= sprintf('%dm', $min);
}
if ($uptime > 0) {
    $uptime_pretty .= sprintf('%ds', $uptime);
}
SetValueString($varID, $uptime_pretty);

if (isset($jdata['load'])) {
    $varID = CreateVariable($scriptID, 'Load1m', 'Last der letzten Minute', VARIABLETYPE_FLOAT, 'Local.Load', 0, $vpos++);
    SetValueFloat($varID, $jdata['load']['1m']);
    $varID = CreateVariable($scriptID, 'Load5m', 'Last der letzten 5 Minuten', VARIABLETYPE_FLOAT, 'Local.Load', 0, $vpos++);
    SetValueFloat($varID, $jdata['load']['5m']);
    $varID = CreateVariable($scriptID, 'Load15m', 'Last der letzten 15 Minuten', VARIABLETYPE_FLOAT, 'Local.Load', 0, $vpos++);
    SetValueFloat($varID, $jdata['load']['15m']);
}
if (isset($jdata['proc'])) {
    $varID = CreateVariable($scriptID, 'ProcRunnable', 'Anzahl der rechenbereiten Prozesse', VARIABLETYPE_INTEGER, '', 0, $vpos++);
    SetValueInteger($varID, $jdata['proc']['runnable']);
    $varID = CreateVariable($scriptID, 'ProcTotal', 'Gesamtanzahl der Prozesse', VARIABLETYPE_INTEGER, '', 0, $vpos++);
    SetValueInteger($varID, $jdata['proc']['total']);
}
if (isset($jdata['mem'])) {
    $varID = CreateVariable($scriptID, 'MemTotal', 'gesamter Hauptspeicher', VARIABLETYPE_FLOAT, 'Local.MB', 0, $vpos++);
    SetValueFloat($varID, $jdata['mem']['total']);
    $varID = CreateVariable($scriptID, 'MemFree', 'freier Hauptspeicher', VARIABLETYPE_FLOAT, 'Local.MB', 0, $vpos++);
    SetValueFloat($varID, $jdata['mem']['free']);
    $varID = CreateVariable($scriptID, 'MemAvailable', 'verfügbarer Hauptspeicher', VARIABLETYPE_FLOAT, 'Local.MB', 0, $vpos++);
    SetValueFloat($varID, $jdata['mem']['avail']);
}
if (isset($jdata['swap'])) {
    $varID = CreateVariable($scriptID, 'SwapTotal', 'gesamter Auslagerungsbereich', VARIABLETYPE_FLOAT, 'Local.MB', 0, $vpos++);
    SetValueFloat($varID, $jdata['swap']['total']);
    $varID = CreateVariable($scriptID, 'SwapFree', 'freier Auslagerungsbereich', VARIABLETYPE_FLOAT, 'Local.MB', 0, $vpos++);
    SetValueFloat($varID, $jdata['swap']['total']);
}
if (isset($jdata['cpu'])) {
    if (isset($jdata['cpu']['model'])) {
        $varID = CreateVariable($scriptID, 'CpuModel', 'CPU-Modell', VARIABLETYPE_STRING, '', 0, $vpos++);
        SetValueString($varID, $jdata['cpu']['model']);
    }
    if (isset($jdata['cpu']['frequency'])) {
        $varID = CreateVariable($scriptID, 'CpuFrequency', 'aktuelle CPU-Frequenz', VARIABLETYPE_INTEGER, 'Local.MHz', 0, $vpos++);
        SetValueInteger($varID, $jdata['cpu']['frequency']);
    }
    if (isset($jdata['cpu']['count'])) {
        $varID = CreateVariable($scriptID, 'CpuCount', 'Anzahl der CPU-Kerne', VARIABLETYPE_INTEGER, '', 0, $vpos++);
        SetValueInteger($varID, $jdata['cpu']['count']);
    }

    $varID = CreateVariable($scriptID, 'CpuUsage', 'Ausnutzung der CPU(s)', VARIABLETYPE_FLOAT, '~Progress', 0, $vpos++);
    SetValueFloat($varID, $jdata['cpu']['usage']);

    if (isset($jdata['cpu']['temp'])) {
        $varID = CreateVariable($scriptID, 'CpuTemp', 'CPU-Temperatur', VARIABLETYPE_FLOAT, '~Temperature', 0, $vpos++);
        SetValueFloat($varID, $jdata['cpu']['temp']);
    }
}

if (isset($jdata['disk'])) {
    for ($i = 0; $i < count($jdata['disk']); $i++) {
        $disk = $jdata['disk'][$i];
        $cnt = $i + 1;
        $pfx = 'Partition' . $cnt;
        $varID = CreateVariable($scriptID, $pfx . 'Mountpoint', 'Verzeichnis der ' . $cnt . '. Partition', VARIABLETYPE_STRING, '', 0, $vpos++);
        SetValueString($varID, $disk['mountpoint']);
        $varID = CreateVariable($scriptID, $pfx . 'Size', 'Größe der ' . $cnt . '. Partition', VARIABLETYPE_FLOAT, 'Local.MB', 0, $vpos++);
        SetValueFloat($varID, $disk['size']);
        $varID = CreateVariable($scriptID, $pfx . 'Used', 'Verwendeter Platz der ' . $cnt . '. Partition', VARIABLETYPE_FLOAT, 'Local.MB', 0, $vpos++);
        SetValueFloat($varID, $disk['used']);
        $varID = CreateVariable($scriptID, $pfx . 'Available', 'Verfügbarer Platz der ' . $cnt . '. Partition', VARIABLETYPE_FLOAT, 'Local.MB', 0, $vpos++);
        SetValueFloat($varID, $disk['avail']);
        $varID = CreateVariable($scriptID, $pfx . 'Usage', 'Ausnutzung der ' . $cnt . '. Partition', VARIABLETYPE_FLOAT, '~Progress', 0, $vpos++);
        SetValueFloat($varID, $disk['usage']);
    }
}
