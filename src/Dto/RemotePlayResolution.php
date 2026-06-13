<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Dto;

final readonly class RemotePlayResolution
{
    public function __construct(public int $width, public int $height) {}
}
