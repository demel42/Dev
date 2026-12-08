<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$scriptID = $_IPS['SELF'];
$src_varID = IPS_GetParent($scriptID);

$sdata = GetValueString($src_varID);
$jdata = json_decode(mb_convert_encoding($sdata, 'UTF-8', 'ISO-8859-1'), true);
if ($jdata == false) {
    echo 'sdata="' . $sdata . '", json_error=' . json_last_error_msg() . PHP_EOL;
}

$addr2id = [];
$ids = IPS_GetInstanceListByModuleID('{EE4A81C6-5C90-4DB7-AD2F-F6BBD521412E}'); // HomeMatic
foreach ($ids as $id) {
    $addr = explode(':', IPS_GetProperty($id, 'Address'));
    if (isset($addr[0]) == false) {
        continue;
    }
    if (IPS_GetObject($id)['ObjectIsHidden']) {
        continue;
    }
    $addr = $addr[0];
    if (isset($addr2id[$addr]) == false) {
        $addr2id[$addr] = $id;
    }
}

$map_error = [
    'CONFIG_PENDING'       => 'Konfigurationsdaten stehen zur Übertragung an',
    'LOWBAT'               => 'Batterieladezustand gering',
    'LOW_BAT'              => 'Batterieladezustand gering',
    'UNREACH'              => 'Gerätekommunikation aktuell gestört',
    'STICKY_UNREACH'       => 'Gerätekommunikation war gestört',
    'SABOTAGE'             => 'Sabotage',
    'DEVICE_IN_BOOTLOADER' => 'Gerät startet',
    'UPDATE_PENDING'       => 'Update verfuegbar',
];

$html = '';

$html .= '<style>' . PHP_EOL;
$html .= 'body { margin: 1; padding: 0; font-family: "Open Sans", sans-serif; font-size: 20px; }' . PHP_EOL;
$html .= 'table { border-collapse: collapse; border: 0px solid; margin: 0.5em;}' . PHP_EOL;
$html .= 'th, td { padding: 1; }' . PHP_EOL;
$html .= '#spalte_name { width: 350px; }' . PHP_EOL;
$html .= '#spalte_address { width: 175px; }' . PHP_EOL;
$html .= '#spalte_updated { width: 200px; }' . PHP_EOL;
$html .= '#spalte_error { width: 400px; }' . PHP_EOL;
$html .= '</style>' . PHP_EOL;

if (isset($jdata['messages']) && count($jdata['messages'])) {
    $html .= '<table>' . PHP_EOL;

    $html .= '<colgroup><col id="spalte_name"></colgroup>' . PHP_EOL;
    $html .= '<colgroup><col id="spalte_address"></colgroup>' . PHP_EOL;
    $html .= '<colgroup><col id="spalte_updated"></colgroup>' . PHP_EOL;
    $html .= '<colgroup><col id="spalte_error"></colgroup>' . PHP_EOL;

    $html .= '<tr>' . PHP_EOL;
    $html .= '<td>Gerätname</td>' . PHP_EOL;
    $html .= '<td>Seriennummer</td>' . PHP_EOL;
    $html .= '<td>letzte Änderung</td>' . PHP_EOL;
    $html .= '<td>Meldung</td>' . PHP_EOL;
    $html .= '</tr>' . PHP_EOL;

    foreach ($jdata['messages'] as $message) {
        $error = $message['error'];
        if (isset($map_error[$error])) {
            $error = $map_error[$error];
        }

        $addr = $message['address'];
        if (isset($addr2id[$addr])) {
            $name = IPS_GetLocation($addr2id[$addr]);
            $name = preg_replace('/ \(:[0-9]*\)$/', '', $name);
            $name = preg_replace('/Räume./', '', $name);
        } else {
            $name = $message['name'];
        }

        $updated = date('d.m.y H:i:s', $message['updated']);

        $html .= '<tr>' . PHP_EOL;
        $html .= '<td>' . $name . '</td>' . PHP_EOL;
        $html .= '<td>' . $addr . '</td>' . PHP_EOL;
        $html .= '<td>' . $updated . '</td>' . PHP_EOL;
        $html .= '<td>' . $error . '</td>' . PHP_EOL;
        $html .= '</tr>' . PHP_EOL;
    }
    $html .= '</tdata>' . PHP_EOL;
    $html .= '</table>' . PHP_EOL;
} else {
    $html .= 'Keine Servicemeldungen';
}

$varID = CreateVariable($scriptID, 'Table', 'Servicemeldungen-Tabelle', VARIABLETYPE_STRING, '~HTMLBox', 0, 1);
SetValueString($varID, $html);
