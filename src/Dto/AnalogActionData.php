<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Dto;

/** Raw eMode is an opaque EInputSourceMode int — keep as int, do not convert to enum. */
final readonly class AnalogActionData
{
    public function __construct(
        public int $mode,
        public float $x,
        public float $y,
        public bool $active,
    ) {}
}
