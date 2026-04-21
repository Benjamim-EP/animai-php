<?php

namespace App\Services;

use App\Contracts\DataReaderInterface;
use Generator;
use InvalidArgumentException;
use RuntimeException;

class JsonlReaderService implements DataReaderInterface
{
    /**
     * @param string $filePath
     * @return Generator
     */
    public function read(string $filePath): Generator
    {
        if (!file_exists($filePath)) {
            throw new InvalidArgumentException("Arquivo não encontrado: {$filePath}");
        }

        $handle = fopen($filePath, 'r');
        
        if ($handle === false) {
            throw new RuntimeException("Não foi possível abrir o arquivo: {$filePath}");
        }

        try {
            while (($line = fgets($handle)) !== false) {
                $decoded = json_decode($line, true);
                
                if (json_last_error() === JSON_ERROR_NONE) {
                    yield $decoded;
                }
            }
        } finally {
            fclose($handle);
        }
    }
}
