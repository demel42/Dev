<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$scriptName = IPS_GetName($_IPS['SELF']) . '(' . $_IPS['SELF'] . ')';
$scriptInfo = IPS_GetName(IPS_GetParent($_IPS['SELF'])) . '\\' . IPS_GetName($_IPS['SELF']);

if ($_IPS['SENDER'] == 'Variable') {
    switch ($_IPS['VARIABLE']) {
        case 14042:
            switch ($_IPS['VALUE']) {
                case 0: // geschlossen
                    $icon = 4 /* PADLOCK_CLOSE */;
                    break;
                case 1: // lüften
                    $icon = 25 /* SHUTTERS */;
                    break;
                case 2: // offen
                    $icon = 3 /* PADLOCK_OPEN */;
                    break;
                default:
                    $icon = 5 /* ERROR */;
                    break;
            }
            HmIPWRCD_SetLine(34271, 2, 'Garage links', 1, 0, 2, $icon);
            HmIPWRCD_Deliver(34271, false, false);
            break;
        case 44626:
            switch ($_IPS['VALUE']) {
                case 0: // geschlossen
                    $icon = 4 /* PADLOCK_CLOSE */;
                    break;
                case 1: // lüften
                    $icon = 25 /* SHUTTERS */;
                    break;
                case 2: // offen
                    $icon = 3 /* PADLOCK_OPEN */;
                    break;
                default:
                    $icon = 5 /* ERROR */;
                    break;
            }
            HmIPWRCD_SetLine(34271, 3, 'Garage rechts', 1, 0, 2, $icon);
            HmIPWRCD_Deliver(34271, false, false);
            break;
        case 43771:
        case 16960:
            $k_val = GetValueInteger(43771);
            $w_val = GetValueInteger(16960);
            if ($k_val > 0) {
                $icon = 24 /* WINDOW_OPEN */;
            } elseif ($w_val > 1) {
                $icon = 7 /* INFORMATION */;
            } else {
                $icon = 6 /* OKAY */ ;
            }
            HmIPWRCD_SetLine(34271, 4, 'Fenster/Tür', 1, 0, 2, $icon);
            HmIPWRCD_Deliver(34271, true, false);
            break;
    }
}
