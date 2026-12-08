<?php

declare(strict_types=1);

function execute($cmd)
{
    echo 'cmd="' . $cmd . '" 2>&1';

    $time_start = microtime(true);
    $data = exec($cmd, $output, $exitcode);
    $duration = round(microtime(true) - $time_start, 2);

    if ($exitcode) {
        $ok = false;
        $err = $data;
        $output = false;
    } else {
        $ok = true;
        $err = '';
    }

    echo ' ... duration=' . $duration . ', exitcode=' . $exitcode . ', status=' . ($ok ? 'ok' : 'fail') . ', err=';
    echo ' ... output=' . print_r($output, true);

    return $output;
}

$password = 'FgVwRL2bkj@C';
$host = 'plc-har-g.damsky.name';

$text = <<<EOF
import sys
import time
import asyncio
import json
import socket

from devolo_plc_api import Device, wifi_qr_code

import json
import re

host = "$host"
password = "$password"

def text_to_dict(data_text):
    res = {}
    block_cur = None

    # Zeile für Zeile durchgehen
    for row in data_text.splitlines():
        row = row.strip()

        # 1. Block-Start finden (z.B. "items {")
        block_start = re.match(r"^(\w+)\s*\{", row)
        if block_start:
            block_cur = block_start.group(1)
            res[block_cur] = {}
            continue

        # 2. Block-Ende finden ("}")
        if row == "}":
            block_cur = None
            continue

        # 3. Schlüssel-Wert-Paare finden (z.B. label: "configlayer")
        if block_cur:
            key, val = row.split(": ")
            res[block_cur][key] = val

    return res


def dict_to_json(data_dict):
    data_json = json.dumps(data_dict, separators=(",", ":"), ensure_ascii=False)
    return data_json


def text_to_json(data_text):
    data_dict = text_to_dict(data_text)
    data_json = dict_to_json(data_dict)
    return data_json

try:
    hostname, aliases, addresses = socket.gethostbyaddr(host)
except socket.herror as exc:
    raise SystemExit(f"no DNS entry found for {host}: {exc}")

ip = addresses[0]

print("ip=" + ip + ", hostname=" + hostname + ", password=" + password)


async def async_run():
    async with Device(ip=ip) as dpa:
        # Set the password
        dpa.password = password

        # Restart the device. If the restart will happen shortly, True is returned, otherwise False.
        # print("restart successfully initiated" if await dpa.device.async_restart() else "restart could not be initiated")

        # Get PLC network overview with enriched information like firmware version.
        network_overview = await dpa.plcnet.async_get_network_overview()
        # print(network_overview)
        product_id = network_overview.devices[0].product_id
        match product_id:
            case "MT2999":  # Magic 2 LAN 1-1
                delay = 5
            case "MT3056":  # "Magic 2 WiFi next",
                delay = 30
            case _:
                delay = 60
        print(f"wait {delay}s")
        # time.sleep(delay)

        # Get uptime of the device. This value can only be used as a strict monotonically increasing number and therefore has no unit.
        uptime = await dpa.device.async_uptime()
        print(f"uptime={uptime}s")
        data_dict = {
            "uptime": uptime,
        }
        data_json = dict_to_json(data_dict)
        print("@uptime=" + data_json)

        # Get support information from the device.
        # support_info = await dpa.device.async_get_support_info()
        # print(support_info)
        # support_info_json = text_to_json(str(support_info))
        # print("@support_info=" + support_info_json)

        # Get PLC network overview with enriched information like firmware version.
        network_overview = await dpa.plcnet.async_get_network_overview()
        # print(network_overview)
        network_overview_json = text_to_json(str(network_overview))
        print("@network_overview=" + network_overview_json)


if __name__ == "__main__":
    asyncio.run(async_run())
EOF;

$fname = tempnam('/tmp', 'symcon_' . $_IPS['SELF'] . '_');
$ret = file_put_contents($fname, $text);

$res = execute('python3 ' . $fname);
foreach ($res as $r) {
    if (preg_match('/^@([^=]*)=(.*)$/', $r, $p)) {
        # echo $p[2] . PHP_EOL;
        $var = $p[1];
        $val = $p[2];
        ${$var} = json_decode($val, true);
        echo "$var=" . print_r(${$var}, true) . PHP_EOL;
    } else {
        echo $r . PHP_EOL;
    }
}

// unlink($fname);
