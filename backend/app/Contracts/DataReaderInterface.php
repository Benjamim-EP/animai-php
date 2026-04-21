<?php

namespace App\Contracts;

use Generator;

interface DataReaderInterface
{
    /**
     * @param string $filePath
     * @return Generator
     */
    public function read(string $filePath): Generator;
}
