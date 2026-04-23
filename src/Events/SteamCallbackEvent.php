<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Events;

class SteamCallbackEvent
{
    public function __construct(
        public readonly int $callbackId,
        public readonly string $structName,
        // Raw callback data as PHP FFI cdata pointer — null if not available
        public readonly mixed $rawData = null,
    ) {}
}
