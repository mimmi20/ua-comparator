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
use Ramsey\Uuid\Uuid;

error_reporting(E_ERROR | E_WARNING | E_PARSE);
chdir(dirname(__DIR__));

require_once __DIR__ . '/../vendor/autoload.php';

$provider = simplexml_load_file(
    'vendor/sinergi/browser-detector/tests/BrowserDetector/Tests/_files/UserAgentStrings.xml',
);
$uas      = [];

foreach ($provider->strings as $strings) {
    foreach ($strings as $string) {
        // the user agents are wrapped over multiple lines
        $ua = mb_trim(implode(' ', array_map(mb_trim(...), explode("\n", (string) $string->field[6]))));

        $uas[$ua] = $string;
    }
}

$tests = [];

foreach ($uas as $ua => $string) {
    $deviceName = (string) $string->field[4];

    $tests[Uuid::uuid4()->toString()] = [
        'headers' => ['user-agent' => $ua],
        'client' => ['name' => (string) $string->field[0], 'version' => (string) $string->field[1]],
        'platform' => ['name' => (string) $string->field[2], 'version' => (string) $string->field[3]],
        'device' => ['deviceName' => $deviceName === 'unknown' ? null : $deviceName, 'brand' => null, 'type' => null, 'ismobile' => null],
        'engine' => ['name' => null, 'version' => null],
        'raw' => null,
        'file' => 'vendor/sinergi/browser-detector/tests/BrowserDetector/Tests/_files/UserAgentStrings.xml',
    ];
}

echo json_encode([
    'tests' => $tests,
    'version' => InstalledVersions::getPrettyVersion('sinergi/browser-detector'),
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
