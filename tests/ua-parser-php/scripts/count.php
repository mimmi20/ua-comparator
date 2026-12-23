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
$tests         = 0;

// UapCoreSource::isReady() always returns false, even if the tests are available
if (file_exists('vendor/ua-parser/uap-core/tests')) {
    $allTests = iterator_to_array($source->getProperties($baseMessage, $messageLength));
    $tests    = count($allTests);
}

echo json_encode(
    ['tests' => $tests],
    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR,
);
