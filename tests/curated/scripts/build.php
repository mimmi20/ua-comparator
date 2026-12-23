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

$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__ . '/../files'));
$files    = new class ($iterator, 'php') extends FilterIterator {
    /**
     * @param Iterator<SplFileInfo> $iterator
     *
     * @throws void
     */
    public function __construct(Iterator $iterator, private readonly string $extension)
    {
        parent::__construct($iterator);
    }

    /** @throws void */
    public function accept(): bool
    {
        $file = $this->getInnerIterator()->current();

        assert($file instanceof SplFileInfo);

        return $file->isFile() && $file->getExtension() === $this->extension;
    }
};

$tests = [];

foreach ($files as $file) {
    /** @var SplFileInfo $file */
    $pathName = $file->getPathname();
    $pathName = str_replace('\\', '/', $pathName);

    $provider = include $pathName;

    foreach ($provider as $ua => $properties) {
        $uid = Uuid::uuid4()->toString();

        $tests[$uid] = array_merge(
            [
                'headers' => ['user-agent' => $ua],
            ],
            $properties,
            [
                'raw' => null,
                'file' => $pathName,
            ],
        );
    }
}

$realWorld = json_decode(
    file_get_contents(__DIR__ . '/../real-world-2026.json'),
    associative: true,
    flags: JSON_THROW_ON_ERROR,
);

foreach ($realWorld['cases'] as $case) {
    $tests[Uuid::uuid4()->toString()] = [
        'headers' => ['user-agent' => $case['ua']],
        ...$case['expected'],
        'engine' => ['name' => null, 'version' => null],
        'raw' => null,
        'file' => 'real-world-2026.json',
    ];
}

echo json_encode(
    ['tests' => $tests],
    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR,
);
