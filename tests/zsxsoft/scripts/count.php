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

error_reporting(E_ERROR | E_WARNING | E_PARSE);
chdir(dirname(__DIR__));

require_once __DIR__ . '/../vendor/autoload.php';

$uas = [];

foreach (require 'vendor/zsxsoft/php-useragent/tests/UserAgentList.php' as $data) {
    if (empty($data[0][0])) {
        continue;
    }

    $uas[$data[0][0]] = $data[1];
}

echo json_encode(
    ['tests' => count($uas)],
    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR,
);
