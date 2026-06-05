<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\Events\SteamEventDispatcher;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;
use DatananaCom\BeamworksPhp\SteamClient;
use Psr\Log\AbstractLogger;

function makeLoggingFfi(array $returnMap = []): SteamFFIInterface
{
    return new class($returnMap) implements SteamFFIInterface
    {
        public function __construct(private readonly array $returnMap) {}

        public function call(string $fn, mixed ...$args): mixed
        {
            return $this->returnMap[$fn] ?? 0;
        }

        public function ffi(): object
        {
            return new stdClass;
        }

        public function newCdata(string $type): mixed
        {
            return new stdClass;
        }

        public function addr(mixed $cdata): mixed
        {
            return $cdata;
        }

        public function toString(mixed $cdata): string
        {
            return '';
        }

        public function newBuffer(string $bytes): mixed
        {
            return $bytes;
        }

        public function readBytes(mixed $cdata, int $length): string
        {
            return '';
        }
    };
}

/** Captures log records for assertion. */
function makeCapturingLogger(): object
{
    return new class extends AbstractLogger
    {
        /** @var array<array{level: string, message: string}> */
        public array $records = [];

        public function log($level, string|Stringable $message, array $context = []): void
        {
            $this->records[] = ['level' => (string) $level, 'message' => (string) $message];
        }

        public function hasRecord(string $level, string $substring): bool
        {
            foreach ($this->records as $r) {
                if ($r['level'] === $level && str_contains($r['message'], $substring)) {
                    return true;
                }
            }

            return false;
        }
    };
}

describe('SteamClient logging', function () {
    it('logs info on successful init', function () {
        $logger = makeCapturingLogger();
        $client = new SteamClient(
            makeLoggingFfi(['SteamAPI_InitFlat' => 0]),
            new SteamEventDispatcher,
            $logger,
        );

        $client->init(480);

        expect($logger->hasRecord('info', 'Steam init starting'))->toBeTrue();
        expect($logger->hasRecord('info', 'Steam init OK'))->toBeTrue();
    });

    it('logs error on failed init before throwing', function () {
        $logger = makeCapturingLogger();
        $client = new SteamClient(
            makeLoggingFfi(['SteamAPI_InitFlat' => 1]),
            new SteamEventDispatcher,
            $logger,
        );

        try {
            $client->init(480);
        } catch (Throwable) {
        }

        expect($logger->hasRecord('error', 'Steam init failed'))->toBeTrue();
    });

    it('logs info on pump start and stop', function () {
        $logger = makeCapturingLogger();
        $client = new SteamClient(
            makeLoggingFfi(['SteamAPI_InitFlat' => 0]),
            new SteamEventDispatcher,
            $logger,
        );
        $client->init(480);
        $client->start();
        $client->stop();

        expect($logger->hasRecord('info', 'Steam pump started'))->toBeTrue();
        expect($logger->hasRecord('info', 'Steam pump stopped'))->toBeTrue();
    });

    it('logs info on shutdown', function () {
        $logger = makeCapturingLogger();
        $client = new SteamClient(
            makeLoggingFfi(['SteamAPI_InitFlat' => 0]),
            new SteamEventDispatcher,
            $logger,
        );
        $client->init(480);
        $client->shutdown();

        expect($logger->hasRecord('info', 'Steam shutdown'))->toBeTrue();
    });
});
