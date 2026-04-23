<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Dto;

final readonly class SteamId
{
    public function __construct(public readonly int $value) {}

    public function __toString(): string
    {
        return (string) $this->value;
    }

    public static function fromInt(int $value): self
    {
        return new self($value);
    }
}
