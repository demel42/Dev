<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

HM_ShutterSyncLevel(IPS_GetParent($_IPS['VARIABLE']));
