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

$uas = [];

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

            $uas[$ua] = true;
        }
    }
}

echo json_encode(
    ['tests' => count($uas)],
    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR,
);
