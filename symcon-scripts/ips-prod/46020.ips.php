<?php

declare(strict_types=1);

// HmIP-RGBW_RGBW (Modus, gibt noch RGB, TuneableWhite, Channel)
$setting = [
    'name' => 'Statusanzeige',
    0      => [
        'BOOTED' => [
            'isHidden' => true,
        ],
        'CONFIG_PENDING' => [
            'isHidden' => true,
        ],
        'DUTY_CYCLE' => [
            'doArchive' => true,
        ],
        'ERROR_CODE' => [
            'isHidden' => true,
        ],
        'ERROR_OVERHEAT' => [
            'isHidden' => true,
        ],
        'ERROR_OVERLOAD' => [
            'isHidden' => true,
        ],
        'INSTALL_TEST' => [
            'isHidden' => true,
        ],
        'OPERATING_VOLTAGE' => [
            'isHidden' => true,
        ],
        'OPERATING_VOLTAGE_STATUS' => [
            'isHidden' => true,
        ],
        'RSSI_DEVICE' => [
            'doArchive' => true,
        ],
        'RSSI_PEER' => [
            'doArchive' => true,
        ],
        'UPDATE_PENDING' => [
            'isHidden' => true,
        ],
    ],
    1 => [
        'isMain'         => true,

        // nur bei RGBW
        'HUE' => [
            'name'          => 'Farbwert',
            'position'      => 10,
            'customProfile' => 'HM.RGBW_HUE',
            'doArchive'     => true,
        ],
        'HUE_STATUS' => [
            'position'      => 11,
            'isHidden'      => true,
        ],
        'LEVEL' => [
            'name'          => 'Helligkeit',
            'position'      => 12,
            'customProfile' => 'HM.RGBW_Level',
            'doArchive'     => true,
        ],
        'LEVEL_STATUS' => [
            'position'      => 13,
            'isHidden'      => true,
        ],
        'SATURATION' => [
            'name'          => 'Sättigung',
            'position'      => 14,
            'customProfile' => 'HM.RGBW_Saturation',
            'customAction'  => 'HM.SetSaturation',
            'doArchive'     => true,
        ],
        'SATURATION_STATUS' => [
            'position'      => 15,
            'isHidden'      => true,
        ],

        // nur bei "Tuneable White"
        'COLOR_TEMPERATURE' => [
            'name'          => 'Farbtemperatur',
            'position'      => 20,
            'customProfile' => 'HM.RGBW_ColorTemperature',
            'isHidden'      => true,
            'doArchive'     => true,
        ],
        'COLOR_TEMPERATURE_STATUS' => [
            'position'      => 21,
            'isHidden'      => true,
            'isHidden'      => true,
        ],
        'DIM2WARM_STATE' => [
            'name'          => 'Glühbirnen-Emulation',
            'position'      => 22,
            'isHidden'      => true,
            'doArchive'     => true,
        ],
        // Human Centric Lighting (HCL)
        'HUMAN_CENTRIC_LIGHT_STATE' => [
            'name'          => 'Dynamisches Tageslicht',
            'position'      => 23,
            'isHidden'      => true,
            'doArchive'     => true,
        ],

        'ACTIVITY_STATE' => [
            'position'      => 91,
            'isHidden'      => true,
        ],
        'PROCESS' => [
            'position'      => 92,
            'isHidden'      => true,
        ],
        'SECTION' => [
            'position'      => 93,
            'isHidden'      => true,
        ],
        'SECTION_STATUS' => [
            'position'      => 94,
            'isHidden'      => true,
        ],
    ],
];

echo json_encode($setting);
