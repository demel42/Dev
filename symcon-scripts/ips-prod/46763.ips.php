<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('GLOBAL_HELPER'));

require_once 'jpgraph/jpgraph.php';
require_once 'jpgraph/jpgraph_date.php';
require_once 'jpgraph/jpgraph_line.php';
require_once 'jpgraph/jpgraph_scatter.php';

function GraphBuild($varID, $opts)
{
    $ArchivID = GetLocalConfig('Archive Control');

    $title = isset($opts['title']) ? $opts['title'] : '';
    $time_dim = isset($opts['time_dim']) ? $opts['time_dim'] : 'DAY';
    $time_range = isset($opts['time_range']) ? (int) $opts['time_range'] : 14;
    $data_spec = isset($opts['data_spec']) ? $opts['data_spec'] : 'minmax'; // 'single', 'avrg', 'minmax'
    $graph_mode = isset($opts['graph_mode']) ? $opts['graph_mode'] : 'line'; // 'line', 'scatter'
    $color0 = isset($opts['color0']) ? $opts['color0'] : 'red';
    $color1 = isset($opts['color1']) ? $opts['color1'] : 'darkgreen';
    $xsize = isset($opts['xsize']) ? (int) $opts['xsize'] : 300;
    $ysize = isset($opts['ysize']) ? (int) $opts['ysize'] : 150;

    switch ($time_dim) {
        case 'MONTH':
            $date_format = '%Y-%m';
            $xdata_interval = 2;
            $tstamp_fmt = 'd/m';
            $title .= ' (' . $time_range . ' Monate)';
            $date_modify = '-' . $time_range . ' month';
            $aggregation_mode = 3 /* monatlich */;
            break;
        case 'WEEK':
            $date_format = '%Y-%u';
            $xdata_interval = 2;
            $tstamp_fmt = 'W/y';
            $title .= ' (' . $time_range . ' Wochen)';
            $date_modify = '-' . $time_range . ' week';
            $aggregation_mode = 2 /* wöchentlich */;
            break;
        case 'DAY':
        default:
            $date_format = '%Y-%m-%d';
            $xdata_interval = 3;
            $tstamp_fmt = 'd.m.';
            $title .= ' (' . $time_range . ' Tage)';
            $date_modify = '-' . $time_range . ' day';
            $aggregation_mode = 1 /* täglich */;
            break;
        case 'HOUR':
            $date_format = '%Y-%m-%d %H';
            $xdata_interval = 3;
            $tstamp_fmt = 'H';
            $title .= ' (' . $time_range . ' Stunden)';
            $date_modify = '-' . $time_range . ' hour';
            $aggregation_mode = 5 /* 5-minütlich */;
            break;
    }

    // X-Achse ist der Zeitstempel
    $xdata = [];
    // Y-Achsen für zwei Messwert-Kurven
    $ydata0 = [];
    $ydata1 = [];
    // Messbereich ermitteln und etwas vergrößern, damit die Kurven etwas "Abstand" haben
    $ydata_lo = '';
    $ydata_hi = '';

    $dt = new DateTime();
    $end = $dt->getTimestamp();
    $dt->modify($date_modify);
    $start = $dt->getTimestamp();

    $start_s = date('d.m.Y H:i:s', $start);
    $end_s = date('d.m.Y H:i:s', $end);

    $results = AC_GetAggregatedValues($ArchivID, $varID, $aggregation_mode, $start, $end, 0);
    foreach ($results as $result) {
        $val = $result['Avg'];
        $ts = $result['TimeStamp'];

        switch ($data_spec) {
            case 'minmax':
                $val0 = $result['Min'];
                $val1 = $result['Max'];
                break;
            default:
                $val0 = $result['Avg'];
                break;
        }

        $xdata[] = $ts;

        // 1. Wert
        $ydata0[] = $val0;

        // minimalen und maximalen Wert ermitteln
        if ($ydata_lo == '' || $val0 < $ydata_lo) {
            $ydata_lo = $val0;
        }
        if ($ydata_hi == '' || $val0 > $ydata_hi) {
            $ydata_hi = $val0;
        }

        switch ($data_spec) {
            case 'minmax':
                // 2. Wert
                $ydata1[] = $val1;

                // minimalen und maximalen Wert ermitteln
                if ($ydata_lo == '' || $val1 < $ydata_lo) {
                    $ydata_lo = $val1;
                }
                if ($ydata_hi == '' || $val1 > $ydata_hi) {
                    $ydata_hi = $val1;
                }
                break;
        }
    }

    // bei weniger als 2 Datenpunkten streikt die Bibliothek
    if (count($xdata) < 1) {
        $xdata = [0, 1];
        $ydata0 = [0, 0];
        $ydata1 = [0, 0];
        $ydata_lo = 0;
        $ydata_hi = 0;
    } elseif (count($xdata) < 2) {
        $xdata = [0, $xdata[0]];
        $ydata0 = [0, $ydata0[0]];
        $ydata1 = [0, $ydata1[0] ?? 0];
        $ydata_lo = 0;
    }

    if (is_numeric($ydata_lo) && is_numeric($ydata_hi)) {
        // oberer/unterer Punkt soll nicht auf der Grenze liegen
        $i = ($ydata_hi - $ydata_lo) / 10;
        $ydata_lo -= $i;
        $ydata_hi += $i;
        // oberer/unterer Punkt sollen einen minimalen ganzzahligen Abstand haben
        $i = ($ydata_hi - $ydata_lo) / 2;
        if ($i < 1) {
            $ydata_lo -= $i;
            $ydata_hi += $i;
        }
        // gleiche oder nächste kleinere ganze Zahl
        $ydata_lo = floor($ydata_lo);
        // gleiche oder nächste größere ganze Zahl
        $ydata_hi = round($ydata_hi + 0.5);
    }

    // Grafik erstellen
    $graph = new Graph($xsize, $ysize);

    $graph->img->SetMargin(35, 20, 20, 25);

    $graph->SetShadow();

    // X-Achse ist Zeitstempel, Y-Achse die Werte
    $graph->SetScale('datlin');

    switch ($graph_mode) {
        case 'line':
            $lineplot0 = new LinePlot($ydata0, $xdata);
            $graph->Add($lineplot0);
            $lineplot0->SetWeight(2);
            $lineplot0->SetColor($color0);
            switch ($data_spec) {
                case 'minmax':
                    $lineplot1 = new LinePlot($ydata1, $xdata);
                    $graph->Add($lineplot1);
                    $lineplot1->SetColor($color1);
                    $lineplot1->SetWeight(2);
                    break;
            }
            break;
        case 'scatter':
            $scplot0 = new ScatterPlot($ydata0, $xdata);
            $scplot0->mark->SetType(MARK_CIRCLE);
            $scplot0->mark->SetColor($color0);
            $scplot0->mark->SetWidth(0.75);
            $graph->Add($scplot0);
            switch ($data_spec) {
                case 'minmax':
                    $scplot1 = new ScatterPlot($ydata1, $xdata);
                    $scplot1->mark->SetType(MARK_CIRCLE);
                    $scplot1->mark->SetColor($color1);
                    $scplot1->mark->SetWidth(0.75);
                    $graph->Add($scplot1);
                    break;
            }
            break;
    }

    $graph->title->Set($title);
    $graph->title->SetFont(FF_ARIAL, FS_BOLD);

    $graph->xaxis->scale->SetDateFormat($tstamp_fmt);
    $graph->xaxis->SetTextLabelInterval($xdata_interval);
    $graph->xaxis->SetLabelAngle(0);

    $graph->yaxis->SetWeight(2);
    $graph->yaxis->SetLabelFormatString('%d');
    $graph->yaxis->scale->SetAutoMin($ydata_lo);
    $graph->yaxis->scale->SetAutoMax($ydata_hi);

    $hdl = $graph->Stroke(_IMG_HANDLER);
    ob_start();
    imagepng($hdl);
    $data = ob_get_contents();
    ob_end_clean();

    return $data;
}
