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
    'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_12_2) AppleWebKit/602.3.12 (KHTML, like Gecko) Version/10.0.2 Safari/602.3.12' => [
        'client' => ['name' => 'safari', 'version' => '10.0.2'],
        'platform' => ['name' => 'macos', 'version' => '10.12.2'],
        'device' => ['deviceName' => 'macintosh', 'brand' => 'apple', 'type' => 'desktop', 'ismobile' => false],
        'engine' => ['name' => 'webkit', 'version' => '602.3.12'],
    ],
];
