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

use Ramsey\Uuid\Uuid;

error_reporting(E_ERROR | E_WARNING | E_PARSE);
chdir(dirname(__DIR__));

require_once __DIR__ . '/../vendor/autoload.php';

$uas = [];

// The tests are split by the detected property, so one user agent may be part of multiple files
foreach (['browser', 'cpu', 'device', 'engine', 'os'] as $type) {
    foreach (glob('data/' . $type . '/*.json') as $file) {
        $provider = json_decode(
            file_get_contents($file),
            associative: true,
            flags: JSON_THROW_ON_ERROR,
        );

        foreach ($provider as $data) {
            $ua = mb_trim((string) $data['ua']);

            if ($ua === '') {
                continue;
            }

            $uas[$ua]['raw'][$type]  = $data['expect'];
            $uas[$ua]['file'][$type] = $file;
        }
    }
}

$tests = [];

foreach ($uas as $ua => $data) {
    $expected = static function (string $type, string $property) use ($data): string | null {
        $value = $data['raw'][$type][$property] ?? null;

        return is_string($value) && !in_array($value, ['', 'undefined'], true) ? $value : null;
    };

    $tests[Uuid::uuid4()->toString()] = [
        'headers' => ['user-agent' => $ua],
        'client' => [
            'name' => $expected('browser', 'name'),
            'version' => $expected('browser', 'version'),
        ],
        'platform' => [
            'name' => $expected('os', 'name'),
            'version' => $expected('os', 'version'),
        ],
        'device' => [
            'architecture' => $expected('cpu', 'architecture'),
            'deviceName' => $expected('device', 'model'),
            'brand' => $expected('device', 'vendor'),
            'type' => $expected('device', 'type'),
            'ismobile' => null,
        ],
        'engine' => [
            'name' => $expected('engine', 'name'),
            'version' => $expected('engine', 'version'),
        ],
        'raw' => $data['raw'],
        'file' => $data['file'],
    ];
}

// Get version from installed module's package.json
$package = json_decode(
    file_get_contents('node_modules/ua-parser-js/package.json'),
    flags: JSON_THROW_ON_ERROR,
);

echo json_encode([
    'tests' => $tests,
    'version' => $package->version,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
