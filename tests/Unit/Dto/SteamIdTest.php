<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\Dto\SteamId;

it('exposes the raw value', function (): void {
    $id = new SteamId(76561197960287930);
    expect($id->value)->toBe(76561197960287930);
});

it('stringifies to the decimal value', function (): void {
    $id = new SteamId(76561197960287930);
    expect((string) $id)->toBe('76561197960287930');
});

it('builds from an int via fromInt()', function (): void {
    $id = SteamId::fromInt(123);
    expect($id)->toBeInstanceOf(SteamId::class)
        ->and($id->value)->toBe(123);
});
