<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

$typeValues = [
    [
        'name'         => 'Apple HomePod mini',
        'count'        => 2,
        'standbyPower' => 0.6,
    ],
    [
        'name'         => 'Apple TV 4K',
        'count'        => 1,
        'standbyPower' => 1.4,
    ],
    [
        'name'         => 'Breuer EAS',
        'count'        => 2,
        'standbyPower' => 3,
    ],
    [
        'name'         => 'Netatmo Wetterstation',
        'count'        => 1,
        'standbyPower' => 0.3,
    ],
    [
        'name'         => 'Netatmo Welcome',
        'count'        => 1,
        'standbyPower' => 8,
    ],
    [
        'name'         => 'Gigaset N510 IP (DECT Telefonanlage)',
        'count'        => 1,
        'standbyPower' => 1.2,
    ],
    [
        'name'         => 'Gigaset SL750 PRO (DECT Telefon)',
        'count'        => 2,
        'standbyPower' => 0.5,
    ],
    [
        'name'         => 'Warema WebControl',
        'count'        => 1,
        'standbyPower' => 1.5,
    ],
    [
        'name'         => 'HmIP-HAP',
        'count'        => 2,
        'standbyPower' => 1.1,
    ],
    [
        'name'         => 'Hydrawise Controller',
        'count'        => 1,
        'standbyPower' => 4,
    ],
    [
        'name'         => 'Loewe TV Bild 7',
        'count'        => 1,
        'standbyPower' => 0.5,
    ],
    [
        'name'         => 'Denon CEOL RCDN9',
        'count'        => 1,
        'standbyPower' => 3, // Standby=0.3
    ],
    [
        'name'         => 'Synology WR560 (Mesh-AP)',
        'count'        => 2,
        'standbyPower' => 6.5,
    ],
    [
        'name'         => 'Deviolo dLan',
        'count'        => 3,
        'standbyPower' => 2,
    ],

    [
        'name'         => 'Miele Haushaltsgerät',
        'count'        => 4,
        'standbyPower' => 0.25,
    ],

    // Geschirrspüler - G 7373 SCVi AutoDos E => 0.9
    // Waschmaschine - WCR870WPS PWash2.0&TDosXL&WiFi => 0.7

    // Wäschetrockner - TCR870WP Eco&Steam Wifi&XL => 0.2

    // Backofen - H 6860 BP + XKM 3100 W
    // Dampfgarer - DGC 6800 + XKM 3100 W
    // Induktionskochfeld - KM 6389 FL.BDG.

    [
        'name'         => 'Keba Wallbox',
        'count'        => 1,
        'standbyPower' => 3, // Eigenverbrauch: Leerlauf: 3 W, Angesteckt: 4,5 W, Ladend: 6,5 W
    ],

    [
        'name'         => 'Cisco ATA SPA191',
        'count'        => 1,
        'standbyPower' => 5, // das ist der Betries-Verbrauch !
    ],

    [
        'name'         => 'Laserdrucker (HP M177fw)',
        'count'        => 1,
        'standbyPower' => 1.3,
    ],

    [
        'name'         => 'Farbdrucker (Canon iP8750)',
        'count'        => 1,
        'standbyPower' => 1.9,
    ],
];

$type2power = [
    'Fibaro FGCD-001'        => false,
    'HmIP-BRC2'              => 0.2,
    'HmIP-BROLL'             => 0.2,
    'HmIP-BROLL-2'           => 0.2,
    'HmIP-BS2'               => 0.2,
    'HmIP-BSM'               => 0.2,
    'HmIP-BWTH'              => 0.5,
    'HmIP-DSD-PCB'           => false,
    'HmIP-eTRV-2'            => false,
    'HmIP-eTRV-E'            => false,
    'HmIP-BDT'               => 0.4,
    'HmIP-FDT'               => 0.4,
    'HmIP-FSI'               => 0.2,
    'HmIP-FSM'               => 0.2,
    'HmIP-FSM16'             => 0.25,
    'HmIP-HAP'               => false,
    'HmIP-MOD-OC8'           => false,
    'HmIP-MOD-RC8'           => false,
    'HmIP-PCBS'              => false,
    'HmIP-PCBS-BAT'          => false,
    'HmIP-PS'                => 0.2,
    'HmIP-PSM'               => 0.2,
    'HmIP-PSM-2'             => 0.2,
    'HmIP-SCI'               => false,
    'HmIP-SLO'               => false,
    'HmIP-SMO'               => false,
    'HmIP-SPI'               => false,
    'HmIP-SRH'               => false,
    'HmIP-STH'               => false,
    'HmIP-STHD'              => false,
    'HmIP-STHO'              => false,
    'HmIP-SWD'               => false,
    'HmIP-SWDM'              => false,
    'HmIP-SWDO'              => false,
    'HmIP-WTH-1'             => false,
    'HmIP-WTH-2'             => false,
    'HM-LC-Dim1TPBU-FM'      => 1,
    'HM-LC-Sw1-FM'           => 0.5,
    'HM-LC-Sw2PBU-FM'        => 0.2,
    'HM-LC-Sw4-Ba-PCB'       => false,
    'HM-WDS10-TH-O'          => false,
    'RPI-RF-MOD'             => false,
    'Tasmota AISIRER AWP07L' => 0.4,
    'Tasmota Gosund EP2'     => 0.4,
    'Tasmota NOUS A1T'       => 0.4,
];

$typIDs = IPS_GetChildrenIDs(GetLocalConfig('Geräte-Typen'));
foreach ($typIDs as $typID) {
    $typeCount = 0;
    $typeName = IPS_GetName($typID);
    $typePower = isset($type2power[$typeName]) ? $type2power[$typeName] : false;
    $chldIDs = IPS_GetChildrenIDs($typID);
    foreach ($chldIDs as $chldID) {
        $obj = IPS_GetObject($chldID);
        if ($obj['ObjectType'] != OBJECTTYPE_LINK) {
            continue;
        }
        $lnk = IPS_GetLink($chldID);
        $instID = $lnk['TargetID'];
        $inst = IPS_GetInstance($instID);
        if ($inst['ModuleInfo']['ModuleID'] == '{EE4A81C6-5C90-4DB7-AD2F-F6BBD521412E}' /* HomeMatic */) {
            $addr = IPS_GetProperty($instID, 'Address');
            $chan = preg_replace('/^[^:]*:/', '', $addr);
            if ($chan != 0) {
                continue;
            }
        }
        $typeCount++;
    }
    $typeValues[] = [
        'name'         => $typeName,
        'count'        => $typeCount,
        'standbyPower' => $typePower
    ];
}

sort($typeValues);
$totalEnergie = 0;
$totalCount = 0;
foreach ($typeValues as $values) {
    $typeName = $values['name'];
    $typeCount = $values['count'];

    if (isset($values['standbyPower']) == false) {
        continue;
    }

    $standbyPower = $values['standbyPower'];

    if ($typeCount == 0) {
        continue;
    }
    $totalCount += $typeCount;

    if ($standbyPower != false) {
        $sumEnergie = $standbyPower * $typeCount * 24 * 365 / 1000;
        $totalEnergie += $sumEnergie;
    }
    echo sprintf('%-50s %3d %8s', mb_convert_encoding($typeName, 'ISO-8859-1', 'UTF-8'), $typeCount, $standbyPower != false ? sprintf('%6.1f', $sumEnergie) : '-') . PHP_EOL;
}

echo sprintf('%-50s %3d %8.1f', 'Summe', $totalCount, $totalEnergie) . PHP_EOL;
