<?php

/**
 * This file is part of the mimmi20/ua-comparator package.
 *
 * Copyright (c) 2015-2026, Thomas Mueller <mimmi20@live.de>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types = 1);

use Composer\InstalledVersions;
use Sinergi\BrowserDetector\Browser;
use Sinergi\BrowserDetector\Device;
use Sinergi\BrowserDetector\Os;

ini_set('memory_limit', '-1');
ini_set('max_execution_time', '-1');
// the library is not maintained anymore, keep its deprecation messages out of the JSON output
ini_set('display_errors', 'stderr');

$uaPos       = array_search('--ua', $argv, true);
$hasUa       = false;
$agentString = '';

if ($uaPos !== false) {
    $hasUa = true;

    $agentString = $argv[2];
}

$start = microtime(true);

require_once __DIR__ . '/../vendor/autoload.php';

(new Browser('Test String'))->getName();
(new Os('Test String'))->getName();
(new Device('Test String'))->getName();
$initTime = microtime(true) - $start;

$output = [
    'hasUa' => $hasUa,
    'headers' => ['user-agent' => $agentString],
    'result' => [
        'parsed' => null,
        'err' => null,
    ],
    'parse_time' => 0,
    'init_time' => $initTime,
    'memory_used' => 0,
    'version' => InstalledVersions::getPrettyVersion('sinergi/browser-detector'),
];

if ($hasUa) {
    $start = microtime(true);

    $browser        = new Browser($agentString);
    $os             = new Os($agentString);
    $device         = new Device($agentString);
    $browserName    = $browser->getName();
    $browserVersion = $browser->getVersion();
    $isBot          = $browser->isRobot();
    $osName         = $os->getName();
    $osVersion      = $os->getVersion();
    $isMobile       = $os->isMobile();
    $deviceName     = $device->getName();

    $end = microtime(true) - $start;

    $output['result']['parsed'] = [
        'device' => [
            'architecture' => null,
            'deviceName' => $deviceName === Device::UNKNOWN ? null : $deviceName,
            'marketingName' => null,
            'manufacturer' => null,
            'brand' => null,
            'dualOrientation' => null,
            'simCount' => null,
            'display' => [
                'width' => null,
                'height' => null,
                'touch' => null,
                'type' => null,
                'size' => null,
            ],
            'type' => null,
            'ismobile' => $isMobile,
            'istv' => null,
            'bits' => null,
        ],
        'client' => [
            'name' => $browserName === Browser::UNKNOWN ? null : $browserName,
            'modus' => null,
            'version' => $browserVersion === Browser::VERSION_UNKNOWN ? null : $browserVersion,
            'manufacturer' => null,
            'bits' => null,
            'isbot' => $isBot,
            'type' => null,
        ],
        'platform' => [
            'name' => $osName === Os::UNKNOWN ? null : $osName,
            'marketingName' => null,
            'version' => $osVersion === Os::VERSION_UNKNOWN ? null : $osVersion,
            'manufacturer' => null,
            'bits' => null,
        ],
        'engine' => [
            'name' => null,
            'version' => null,
            'manufacturer' => null,
        ],
        'raw' => null,
    ];

    $output['parse_time'] = $end;
}

$output['memory_used'] = memory_get_peak_usage();

echo json_encode(
    $output,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR,
);
