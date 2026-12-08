<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

HM_ThermoAdjustMode(IPS_GetParent($_IPS['VARIABLE']));
