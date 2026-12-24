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

UserAgentFactory::analyze('Test String');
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
    'version' => InstalledVersions::getPrettyVersion('zsxsoft/php-useragent'),
];

if ($hasUa) {
    $start = microtime(true);
    $r     = UserAgentFactory::analyze($agentString);
    $end   = microtime(true) - $start;

    $output['result']['parsed'] = [
        'device' => [
            'architecture' => null,
            'deviceName' => empty($r->device['model']) ? null : $r->device['model'],
            'marketingName' => null,
            'manufacturer' => null,
            'brand' => empty($r->device['brand']) ? null : $r->device['brand'],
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
            'ismobile' => null,
            'istv' => null,
            'bits' => null,
        ],
        'client' => [
            'name' => empty($r->browser['name']) ? null : $r->browser['name'],
            'modus' => null,
            'version' => empty($r->browser['version']) ? null : $r->browser['version'],
            'manufacturer' => null,
            'bits' => null,
            'isbot' => null,
            'type' => null,
        ],
        'platform' => [
            'name' => empty($r->os['name']) ? null : $r->os['name'],
            'marketingName' => null,
            'version' => empty($r->os['version']) ? null : $r->os['version'],
            'manufacturer' => null,
            'bits' => null,
        ],
        'engine' => [
            'name' => null,
            'version' => null,
            'manufacturer' => null,
        ],
        'raw' => $r,
    ];

    $output['parse_time'] = $end;
}

$output['memory_used'] = memory_get_peak_usage();

echo json_encode(
    $output,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR,
);
