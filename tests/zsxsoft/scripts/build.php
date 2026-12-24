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

// The test suite only provides a device title like "Samsung Galaxy S5". The brand names are extracted
// from the device detection of the library to be able to split that title into brand and model.
preg_match_all(
    '/^\s*\$brand = ["\'](.+)["\'];\s*$/m',
    file_get_contents('vendor/zsxsoft/php-useragent/lib/useragent_detect_device.php'),
    $matches,
);

$brands = array_unique($matches[1]);

usort($brands, static fn (string $a, string $b): int => mb_strlen($b) <=> mb_strlen($a));

$uas = [];

foreach (require 'vendor/zsxsoft/php-useragent/tests/UserAgentList.php' as $data) {
    if (empty($data[0][0])) {
        continue;
    }

    $uas[$data[0][0]] = $data[1];
}

$tests = [];

foreach ($uas as $ua => $expected) {
    $title = (string) $expected[8];
    $brand = array_find($brands, static fn (string $brand): bool => str_contains($title, $brand));
    $model = $brand === null ? null : mb_trim(str_replace($brand, '', $title));

    $tests[Uuid::uuid4()->toString()] = [
        'headers' => ['user-agent' => $ua],
        'client' => ['name' => $expected[2] ?: null, 'version' => $expected[3] ?: null],
        'platform' => ['name' => $expected[5] ?: null, 'version' => $expected[6] ?: null],
        'device' => ['deviceName' => $model ?: null, 'brand' => $brand, 'type' => null, 'ismobile' => null],
        'engine' => ['name' => null, 'version' => null],
        'raw' => null,
        'file' => 'vendor/zsxsoft/php-useragent/tests/UserAgentList.php',
    ];
}

echo json_encode([
    'tests' => $tests,
    'version' => InstalledVersions::getPrettyVersion('zsxsoft/php-useragent'),
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
