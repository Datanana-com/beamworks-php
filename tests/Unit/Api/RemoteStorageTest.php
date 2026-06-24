<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\Api\RemoteStorage;
use DatananaCom\BeamworksPhp\Dto\RemoteStorageFile;
use DatananaCom\BeamworksPhp\Dto\RemoteStorageQuota;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;

/**
 * @param  array<string, callable>  $overrides  flat-fn name => closure
 * @param  list<mixed>  $cdataValues  values handed out by newCdata() in call order
 */
function makeRemoteStorageFfi(
    array $overrides = [],
    array $cdataValues = [],
    string $readBytesReturn = '',
): SteamFFIInterface {
    return new class($overrides, $cdataValues, $readBytesReturn) implements SteamFFIInterface
    {
        public array $calls = [];

        public array $buffers = [];

        public array $readBytesCalls = [];

        private int $cdataCallCount = 0;

        public function __construct(
            private array $overrides,
            private array $cdataValues,
            private string $readBytesReturn,
        ) {}

        public function call(string $fn, mixed ...$args): mixed
        {
            $this->calls[] = ['fn' => $fn, 'args' => $args];

            if (isset($this->overrides[$fn])) {
                return ($this->overrides[$fn])(...$args);
            }

            return match ($fn) {
                'SteamAPI_SteamRemoteStorage_v016' => 'mock_self_ptr',
                default => 0,
            };
        }

        public function newCdata(string $type): object
        {
            $value = $this->cdataValues[$this->cdataCallCount] ?? 0;
            $this->cdataCallCount++;

            return (object) ['cdata' => $value];
        }

        public function addr(mixed $cdata): mixed
        {
            return $cdata;
        }

        public function toString(mixed $cdata): string
        {
            return is_string($cdata) ? $cdata : '';
        }

        public function newBuffer(string $bytes): mixed
        {
            $this->buffers[] = $bytes;

            return $bytes;
        }

        public function readBytes(mixed $cdata, int $length): string
        {
            $this->readBytesCalls[] = ['cdata' => $cdata, 'length' => $length];

            return $this->readBytesReturn;
        }

        public function ffi(): object
        {
            return new stdClass;
        }
    };
}

/** @param array<int, array{fn: string, args: array<int, mixed>}> $calls */
function rsCall(array $calls, string $fn): ?array
{
    return array_values(array_filter($calls, fn ($c) => $c['fn'] === $fn))[0] ?? null;
}

describe('RemoteStorage', function () {
    describe('fileWrite()', function () {
        it('passes the byte length (NOT the strlen-to-NUL) and returns true', function () {
            $ffi = makeRemoteStorageFfi(['SteamAPI_ISteamRemoteStorage_FileWrite' => fn () => 1]);
            $rs = new RemoteStorage($ffi);

            // Embedded NUL: a strlen-to-NUL would report 2, the real length is 4.
            $data = "ab\0c";
            expect($rs->fileWrite('save.dat', $data))->toBeTrue();

            $call = rsCall($ffi->calls, 'SteamAPI_ISteamRemoteStorage_FileWrite');
            expect($call['args'][1])->toBe('save.dat')
                ->and($call['args'][3])->toBe(4)
                ->and($ffi->buffers[0])->toBe($data);
        });

        it('returns false when the flat fn fails', function () {
            $ffi = makeRemoteStorageFfi(['SteamAPI_ISteamRemoteStorage_FileWrite' => fn () => 0]);
            $rs = new RemoteStorage($ffi);

            expect($rs->fileWrite('save.dat', 'x'))->toBeFalse();
        });
    });

    describe('fileRead()', function () {
        it('returns null when the file does not exist', function () {
            $ffi = makeRemoteStorageFfi(['SteamAPI_ISteamRemoteStorage_FileExists' => fn () => 0]);
            $rs = new RemoteStorage($ffi);

            expect($rs->fileRead('missing.dat'))->toBeNull();
        });

        it('returns empty string for an existing zero-byte file', function () {
            $ffi = makeRemoteStorageFfi([
                'SteamAPI_ISteamRemoteStorage_FileExists' => fn () => 1,
                'SteamAPI_ISteamRemoteStorage_GetFileSize' => fn () => 0,
            ]);
            $rs = new RemoteStorage($ffi);

            expect($rs->fileRead('empty.dat'))->toBe('');
        });

        it('returns empty string when FileRead reports zero bytes read', function () {
            $ffi = makeRemoteStorageFfi([
                'SteamAPI_ISteamRemoteStorage_FileExists' => fn () => 1,
                'SteamAPI_ISteamRemoteStorage_GetFileSize' => fn () => 16,
                'SteamAPI_ISteamRemoteStorage_FileRead' => fn () => 0,
            ]);
            $rs = new RemoteStorage($ffi);

            expect($rs->fileRead('save.dat'))->toBe('');
        });

        it('reads exactly bytesRead bytes (length-aware, NUL-safe)', function () {
            $payload = "save\0data";
            $ffi = makeRemoteStorageFfi(
                overrides: [
                    'SteamAPI_ISteamRemoteStorage_FileExists' => fn () => 1,
                    'SteamAPI_ISteamRemoteStorage_GetFileSize' => fn () => 9,
                    'SteamAPI_ISteamRemoteStorage_FileRead' => fn () => 9,
                ],
                readBytesReturn: $payload,
            );
            $rs = new RemoteStorage($ffi);

            expect($rs->fileRead('save.dat'))->toBe($payload);
            // The wrapper must hand readBytes the actual bytes-read count, not rely
            // on a NUL-terminated conversion that would truncate at the embedded NUL.
            expect($ffi->readBytesCalls[0]['length'])->toBe(9);
        });
    });

    describe('boolean file ops', function () {
        it('fileExists() maps non-zero to true', function () {
            $ffi = makeRemoteStorageFfi(['SteamAPI_ISteamRemoteStorage_FileExists' => fn () => 1]);
            expect((new RemoteStorage($ffi))->fileExists('a'))->toBeTrue();
        });

        it('filePersisted() maps zero to false', function () {
            $ffi = makeRemoteStorageFfi();
            expect((new RemoteStorage($ffi))->filePersisted('a'))->toBeFalse();
        });

        it('fileDelete() maps non-zero to true', function () {
            $ffi = makeRemoteStorageFfi(['SteamAPI_ISteamRemoteStorage_FileDelete' => fn () => 1]);
            expect((new RemoteStorage($ffi))->fileDelete('a'))->toBeTrue();
        });

        it('fileForget() maps non-zero to true', function () {
            $ffi = makeRemoteStorageFfi(['SteamAPI_ISteamRemoteStorage_FileForget' => fn () => 1]);
            expect((new RemoteStorage($ffi))->fileForget('a'))->toBeTrue();
        });
    });

    describe('integer getters', function () {
        it('getFileSize() returns the size as int', function () {
            $ffi = makeRemoteStorageFfi(['SteamAPI_ISteamRemoteStorage_GetFileSize' => fn () => 1234]);
            expect((new RemoteStorage($ffi))->getFileSize('a'))->toBe(1234);
        });

        it('getFileTimestamp() returns the timestamp as int', function () {
            $ffi = makeRemoteStorageFfi(['SteamAPI_ISteamRemoteStorage_GetFileTimestamp' => fn () => 1700000000]);
            expect((new RemoteStorage($ffi))->getFileTimestamp('a'))->toBe(1700000000);
        });

        it('getFileCount() returns the count as int', function () {
            $ffi = makeRemoteStorageFfi(['SteamAPI_ISteamRemoteStorage_GetFileCount' => fn () => 3]);
            expect((new RemoteStorage($ffi))->getFileCount())->toBe(3);
        });
    });

    describe('getFileNameAndSize()', function () {
        it('returns a RemoteStorageFile DTO with name and size', function () {
            $ffi = makeRemoteStorageFfi(
                overrides: ['SteamAPI_ISteamRemoteStorage_GetFileNameAndSize' => fn () => 'save.dat'],
                cdataValues: [2048], // int32_t size out-param
            );
            $file = (new RemoteStorage($ffi))->getFileNameAndSize(0);

            expect($file)->toBeInstanceOf(RemoteStorageFile::class)
                ->and($file->name)->toBe('save.dat')
                ->and($file->sizeInBytes)->toBe(2048);
        });

        it('returns null when the index is out of range (empty name)', function () {
            $ffi = makeRemoteStorageFfi(['SteamAPI_ISteamRemoteStorage_GetFileNameAndSize' => fn () => '']);
            expect((new RemoteStorage($ffi))->getFileNameAndSize(99))->toBeNull();
        });
    });

    describe('getQuota()', function () {
        it('returns a RemoteStorageQuota DTO and computes usedBytes()', function () {
            $ffi = makeRemoteStorageFfi(
                overrides: ['SteamAPI_ISteamRemoteStorage_GetQuota' => fn () => 1],
                cdataValues: [1048576, 1000000], // total, available
            );
            $quota = (new RemoteStorage($ffi))->getQuota();

            expect($quota)->toBeInstanceOf(RemoteStorageQuota::class)
                ->and($quota->totalBytes)->toBe(1048576)
                ->and($quota->availableBytes)->toBe(1000000)
                ->and($quota->usedBytes())->toBe(48576);
        });
    });

    describe('cloud toggles', function () {
        it('isCloudEnabledForAccount() maps non-zero to true', function () {
            $ffi = makeRemoteStorageFfi(['SteamAPI_ISteamRemoteStorage_IsCloudEnabledForAccount' => fn () => 1]);
            expect((new RemoteStorage($ffi))->isCloudEnabledForAccount())->toBeTrue();
        });

        it('isCloudEnabledForApp() maps zero to false', function () {
            $ffi = makeRemoteStorageFfi();
            expect((new RemoteStorage($ffi))->isCloudEnabledForApp())->toBeFalse();
        });

        it('setCloudEnabledForApp(true) passes 1', function () {
            $ffi = makeRemoteStorageFfi();
            (new RemoteStorage($ffi))->setCloudEnabledForApp(true);

            $call = rsCall($ffi->calls, 'SteamAPI_ISteamRemoteStorage_SetCloudEnabledForApp');
            expect($call['args'][1])->toBe(1);
        });

        it('setCloudEnabledForApp(false) passes 0', function () {
            $ffi = makeRemoteStorageFfi();
            (new RemoteStorage($ffi))->setCloudEnabledForApp(false);

            $call = rsCall($ffi->calls, 'SteamAPI_ISteamRemoteStorage_SetCloudEnabledForApp');
            expect($call['args'][1])->toBe(0);
        });
    });
});
