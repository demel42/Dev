<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

$modules = [];
// $modules[] = 'IPSymconAdGuardHome';
// $modules[] = 'IPSymconAutomowerConnect';
// $modules[] = 'IPSymconCertwarden';
// $modules[] = 'IPSymconConfigVC';
// $modules[] = 'IPSymconDyson';
// $modules[] = 'IPSymconGeoDistance';
// $modules[] = 'IPSymconGoogleMaps';
// $modules[] = 'IPSymconHomematicUtilities';
// $modules[] = 'IPSymconIcinga2';
// $modules[] = 'IPSymconIntegrityCheck';
// $modules[] = 'IPSymconKebaConnect';
// $modules[] = 'IPSymconLuftdaten';
// $modules[] = 'IPSymconMarkdown';
// $modules[] = 'IPSymconMediolaServer';
// $modules[] = 'IPSymconMieleAtHome';
// $modules[] = 'IPSymconMySQL';
// $modules[] = 'IPSymconNetatmoAircare';
// $modules[] = 'IPSymconNetatmoSecurity';
// $modules[] = 'IPSymconNetatmoWeather';
// $modules[] = 'IPSymconNotice';
// $modules[] = 'IPSymconNUTClient';
// $modules[] = 'IPSymconOpenSprinkler';
// $modules[] = 'IPSymconOpenWeatherMap';
// $modules[] = 'IPSymconPanasonicComfortCloud';
// $modules[] = 'IPSymconScriptDeployment';
// $modules[] = 'IPSymconServerInfo';
// $modules[] = 'IPSymconSipgate';
// $modules[] = 'IPSymconSolarwatt';
// $modules[] = 'IPSymconSpeedtest';
// $modules[] = 'IPSymconSwitchtimeDetermination';
// $modules[] = 'IPSymconSyrConnect';
// $modules[] = 'IPSymconSyslog';
// $modules[] = 'IPSymconTractiveGPS';
// $modules[] = 'IPSymconVariablenPartitioning';
// $modules[] = 'IPSymconVentilationMonitoring';
// $modules[] = 'IPSymconVeSync';
// $modules[] = 'IPSymconWaremaWMS';


// $modules[] = 'IPSymconFiatUconnect';
// $modules[] = 'IPSymconPowrPilot';
// $modules[] = 'IPSymconPulsecounter';
// $modules[] = 'IPSymconStatusIndicatorMonitor';
// $modules[] = 'IPSymconVolvo';
// $modules[] = 'IPSymconWeatherman';
// $modules[] = 'IPSymconWiffi';

// $modules[] = 'IPSymconBMWConnectedDrive';
// $modules[] = 'IPSymconBuderusKM200';
// $modules[] = 'IPSymconDevoloPLC';
// $modules[] = 'IPSymconHydrawise';


// $modules[] = 'IPSymconPVsurplus';

// $modules[] = 'IPS-Shelly';
// $modules[] = 'SymconWUPWSS';
// $modules[] = 'Froggit';
// $modules[] = 'UnifiProtect';
// $modules[] = 'TestModule';
// $modules[] = 'ModuleTemplate';

$modulesID = GetLocalConfig('Module Control');
foreach ($modules as $module) {
    echo $module . PHP_EOL;
    MC_ReloadModule($modulesID, $module);
}
