<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Dto;

final readonly class DigitalActionData
{
    public function __construct(public bool $state, public bool $active) {}
}
