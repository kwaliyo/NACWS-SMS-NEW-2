<?php

namespace App\Data;

final readonly class ResultImportRow
{
    /**
     * @param  array<string, float|int|string|null>  $scoresByModule
     */
    public function __construct(
        public string $serviceNumber,
        public array $scoresByModule,
    ) {}
}
