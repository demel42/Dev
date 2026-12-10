<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

/*
 * Darstellungs-Templates (ab Symcon 8.0) exportieren und anlegen, analog zu den Variablenprofilen (VARIABLEPROFILE_HELPER).
 *
 * Die GUID eines Templates wird von IPS_CreateTemplate() vergeben und kann nicht vorgegeben werden; ein Template
 * wird daher systemübergreifend über die Darstellung (feste GUID) und seinen Namen (DisplayName) identifiziert.
 *
 * Die Definitionen liegen als Scripte (Name = Name des Templates) unterhalb dieses Scriptes.
 */

function PresentationTemplate_Find(string $name, string $presentationID = '')
{
    $r = [];
    $tIDs = $presentationID != '' ? IPS_GetTemplateListByPresentation($presentationID) : IPS_GetTemplateList();
    foreach ($tIDs as $tID) {
        $templ = IPS_GetTemplate($tID);
        if ($templ['DisplayName'] == $name) {
            $r[] = $templ;
        }
    }
    return $r;
}

// Felder, die die Konsole (Symcon 9) in den Intervallen mitspeichert, die IPS_SetTemplateValues() (Symcon 10) aber ablehnt
// ("Der Eintrag im Parameter INTERVALS enthält unbekannte Unterparameter")
function PresentationTemplate_Clean(array $values)
{
    $dropKeys = ['ColorDisplay', 'ContentColorDisplay'];
    if (isset($values['INTERVALS']) && is_string($values['INTERVALS'])) {
        $intervals = @json_decode($values['INTERVALS'], true);
        if (is_array($intervals)) {
            $changed = false;
            foreach ($intervals as $i => $interval) {
                foreach ($dropKeys as $key) {
                    if (is_array($interval) && array_key_exists($key, $interval)) {
                        unset($intervals[$i][$key]);
                        $changed = true;
                    }
                }
            }
            if ($changed) {
                $values['INTERVALS'] = json_encode($intervals, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            }
        }
    }
    return $values;
}

function PresentationTemplate_Caption(string $presentationID)
{
    $presV = @json_decode(IPS_GetPresentations(), true);
    if (is_array($presV)) {
        foreach ($presV as $pres) {
            if (($pres['id'] ?? '') == $presentationID) {
                return $pres['caption'] ?? '';
            }
        }
    }
    return '';
}

function PresentationTemplate_Export($value, int $level)
{
    if (is_array($value) == false) {
        return var_export($value, true);
    }
    if ($value == []) {
        return '[]';
    }
    $indent = str_repeat('    ', $level + 1);
    $s = '[' . PHP_EOL;
    foreach ($value as $k => $v) {
        $s .= $indent . var_export($k, true) . ' => ' . PresentationTemplate_Export($v, $level + 1) . ',' . PHP_EOL;
    }
    $s .= str_repeat('    ', $level) . ']';
    return $s;
}

function PresentationTemplate_Extract(string $name, bool $write2file)
{
    if (IPS_GetKernelVersion() < 8.0) {
        return false;
    }

    $templV = PresentationTemplate_Find($name);
    if (count($templV) != 1) {
        echo 'Template "' . $name . '" ' . (count($templV) == 0 ? 'nicht gefunden' : 'ist mehrfach vorhanden') . PHP_EOL;
        return false;
    }
    $templ = $templV[0];

    $setting = [
        'PresentationID' => $templ['PresentationID'],
        'DisplayName'    => $templ['DisplayName'],
        'Values'         => PresentationTemplate_Clean($templ['Values']),
    ];

    $s = '<?php' . PHP_EOL;
    $s .= PHP_EOL;
    $s .= 'declare(strict_types=1);' . PHP_EOL;
    $s .= PHP_EOL;
    $export = PresentationTemplate_Export($setting, 0);
    $caption = PresentationTemplate_Caption($templ['PresentationID']);
    if ($caption != '') {
        // Name der Darstellung als Kommentar hinter die GUID
        $line = "'PresentationID' => " . var_export($templ['PresentationID'], true) . ',';
        $export = str_replace($line, $line . ' // ' . $caption, $export);
    }
    $s .= '$setting = ' . $export . ';' . PHP_EOL;
    $s .= PHP_EOL;
    $s .= 'echo json_encode($setting);' . PHP_EOL;

    if ($write2file) {
        $parID = GetLocalConfig('PRESENTATIONTEMPLATE_HELPER');
        $scriptID = @IPS_GetScriptIDByName($name, $parID);
        if ($scriptID == false) {
            echo 'Skript "' . $name . '" wird angelegt' . PHP_EOL;
            $scriptID = IPS_CreateScript(SCRIPTTYPE_PHP);
            IPS_SetName($scriptID, $name);
            IPS_SetParent($scriptID, $parID);
        } else {
            echo 'Skript "' . $name . '" wird aktualisiert' . PHP_EOL;
        }
        IPS_SetScriptContent($scriptID, $s);
    } else {
        echo $s;
    }

    return true;
}

function PresentationTemplate_Create(string $name, bool $overwrite)
{
    if (IPS_GetKernelVersion() < 8.0) {
        return false;
    }

    $setting = false;
    $parID = GetLocalConfig('PRESENTATIONTEMPLATE_HELPER');
    $scriptID = @IPS_GetObjectIDByName($name, $parID);
    if ($scriptID != false && IPS_ScriptExists($scriptID)) {
        $ret = @IPS_RunScriptWait($scriptID);
        if ($ret != false) {
            $setting = @json_decode($ret, true);
        }
    }
    if (is_array($setting) == false || isset($setting['PresentationID'], $setting['DisplayName'], $setting['Values']) == false) {
        echo 'unbekanntes Template "' . $name . '"' . PHP_EOL;
        return false;
    }

    $presentationID = $setting['PresentationID'];
    $name = $setting['DisplayName'];
    $values = PresentationTemplate_Clean((array) $setting['Values']);

    if (IPS_PresentationExists($presentationID) == false) {
        echo 'Template "' . $name . '": unbekannte Darstellung ' . $presentationID . PHP_EOL;
        return false;
    }

    $templV = PresentationTemplate_Find($name, $presentationID);
    if (count($templV) > 1) {
        echo 'Template "' . $name . '" ist mehrfach vorhanden und wird nicht verändert' . PHP_EOL;
        return false;
    }

    if (count($templV) == 1) {
        $templ = $templV[0];
        $templateID = $templ['TemplateID'];
        if ($templ['IsReadOnly']) {
            echo 'Template "' . $name . '" ist schreibgeschützt und wird nicht verändert' . PHP_EOL;
            return false;
        }
        if ($overwrite == false) {
            echo 'Template "' . $name . '" existiert bereits und wird nicht überschrieben' . PHP_EOL;
            return $templateID;
        }
        if (PresentationTemplate_Clean($templ['Values']) == $values) {
            echo 'Template "' . $name . '" ist unverändert' . PHP_EOL;
            return $templateID;
        }
        // die GUID bleibt erhalten, Variablen, die das Template benutzen, sind nicht betroffen
        echo 'Template "' . $name . '" wird aktualisiert' . PHP_EOL;
    } else {
        echo 'Template "' . $name . '" wird angelegt' . PHP_EOL;
        $templateID = IPS_CreateTemplate($presentationID);
        IPS_SetTemplateName($templateID, $name);
    }

    if (IPS_SetTemplateValues($templateID, $values) == false) {
        echo 'Template "' . $name . '": Werte konnten nicht gesetzt werden' . PHP_EOL;
        return false;
    }

    return $templateID;
}
