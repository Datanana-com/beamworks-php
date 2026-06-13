<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Dto;

final readonly class ScreenshotHandle
{
    public function __construct(public readonly int $handle) {}

    public function isValid(): bool
    {
        return $this->handle !== 0;
    }
}
