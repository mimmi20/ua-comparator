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

use BrowscapHelper\Source\UapCoreSource;

error_reporting(E_ERROR | E_WARNING | E_PARSE);
chdir(dirname(__DIR__));

require_once __DIR__ . '/../vendor/autoload.php';

$source        = new UapCoreSource();
$baseMessage   = sprintf('reading from source %s ', $source->getName());
$messageLength = 0;
$tests         = [];

// UapCoreSource joins the version parts without a dot, use the original data instead
$getVersion = static function (array $raw, array $files): string | null {
    foreach ($files as $file) {
        if (!isset($raw[$file])) {
            continue;
        }

        $parts = [];

        foreach (['major', 'minor', 'patch', 'patch_minor'] as $key) {
            $part = (string) ($raw[$file][$key] ?? '');

            if ($part === '') {
                break;
            }

            $parts[] = $part;
        }

        return $parts === [] ? null : implode('.', $parts);
    }

    return null;
};

$clientFiles = [
    'test_ua.yaml',
    'firefox_user_agent_strings.yaml',
    'opera_mini_user_agent_strings.yaml',
    'pgts_browser_list.yaml',
];
$osFiles     = ['test_os.yaml', 'additional_os_tests.yaml'];

// UapCoreSource::isReady() always returns false, even if the tests are available
if (file_exists('vendor/ua-parser/uap-core/tests')) {
    foreach ($source->getProperties($baseMessage, $messageLength) as $uid => $test) {
        $tests[$uid] = [
            'headers' => $test->getHeaders(),
            'client' => ['version' => $getVersion($test->getRaw(), $clientFiles)] + $test->getClient(),
            'platform' => ['version' => $getVersion($test->getRaw(), $osFiles)] + $test->getOs(),
            'device' => $test->getDevice(),
            'engine' => $test->getEngine(),
            'raw' => $test->getRaw(),
            'file' => $test->getFile(),
        ];
    }
}

echo json_encode([
    'tests' => $tests,
    'version' => file_get_contents(__DIR__ . '/../version.txt'),
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
