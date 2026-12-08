<?php

declare(strict_types=1);

$presV = json_decode(IPS_GetPresentations(), true);
usort($presV, function ($a, $b)
{
    return $a['caption'] <=> $b['caption'];
});

foreach ($presV as $pres) {
    $caption = $pres['caption'];
    $presID = $pres['id'];
    echo $caption . ' = ' . $presID . PHP_EOL;

    $templV = [];
    foreach (IPS_GetTemplateListByPresentation($presID) as $templID) {
        $templV[] = IPS_GetTemplate($templID);
    }
    usort($templV, function ($a, $b)
    {
        return $a['DisplayName'] <=> $b['DisplayName'];
    });
    foreach ($templV as $templ) {
        $name = $templ['DisplayName'];
        $templID = $templ['TemplateID'];
        echo '        ' . $name . ' = ' . $templID . PHP_EOL;
    }
    echo PHP_EOL;
}