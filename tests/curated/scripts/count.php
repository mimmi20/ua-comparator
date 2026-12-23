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

$tests = 0;

foreach ($files as $file) {
    /** @var SplFileInfo $file */
    $pathName = $file->getPathname();
    $pathName = str_replace('\\', '/', $pathName);

    $provider = include $pathName;

    $tests += count($provider);
}

$realWorld = json_decode(
    file_get_contents(__DIR__ . '/../real-world-2026.json'),
    associative: true,
    flags: JSON_THROW_ON_ERROR,
);

$tests += count($realWorld['cases']);

echo json_encode(
    ['tests' => $tests],
    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR,
);
