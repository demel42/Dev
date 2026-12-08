<?php

declare(strict_types=1);

$url = 'https://499a98cf82f2554257fddd3d7dcf31d3.ipmagic.de/hook/GoogleMaps_Automower';

$html = '<iframe width="500", height="500" frameborder="0" style="border:0" scrolling="no" marginheight="0" marginwidth="0" src="' . $url . '"></iframe>';
SetValueString(12609, $html);