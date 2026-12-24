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

return [
    'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_12_2) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/55.0.2883.95 Safari/537.36' => [
        'client' => ['name' => 'chrome', 'version' => '55.0.2883.95'],
        'platform' => ['name' => 'macos', 'version' => '10.12.2'],
        'device' => ['deviceName' => 'macintosh', 'brand' => 'apple', 'type' => 'desktop', 'ismobile' => false],
        'engine' => ['name' => 'blink', 'version' => '537.36'],
    ],
    'Mozilla/5.0 (Windows NT 10.0; WOW64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/55.0.2883.87 Safari/537.36' => [
        'client' => ['name' => 'chrome', 'version' => '55.0.2883.87'],
        'platform' => ['name' => 'windows', 'version' => '10.0'],
        'device' => ['deviceName' => null, 'brand' => null, 'type' => 'desktop', 'ismobile' => false],
        'engine' => ['name' => 'blink', 'version' => '537.36'],
    ],
];
