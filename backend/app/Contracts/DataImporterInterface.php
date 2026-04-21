<?php

namespace App\Contracts;

interface DataImporterInterface
{
    /**
     * @param string $source
     * @return void
     */
    public function import(string $source): void;
}
