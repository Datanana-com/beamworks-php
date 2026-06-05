<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Api;

use DatananaCom\BeamworksPhp\Dto\RemoteStorageFile;
use DatananaCom\BeamworksPhp\Dto\RemoteStorageQuota;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;

/**
 * Typed wrapper for the Steam Cloud (ISteamRemoteStorage) file API.
 *
 * Scope is the local cloud-file subset: read/write/delete plus quota and the
 * per-app cloud toggle. Workshop / UGC publishing lives on the UGC interface and
 * is intentionally out of scope here.
 */
final class RemoteStorage
{
    private mixed $self; // void* interface pointer

    public function __construct(private readonly SteamFFIInterface $ffi)
    {
        $this->self = $this->ffi->call('SteamAPI_SteamRemoteStorage_v016');
    }

    /**
     * Write a file to Steam Cloud, replacing any existing file of the same name.
     * Binary-safe — $data may contain NUL bytes. Returns false on failure (e.g.
     * the write would exceed the quota).
     */
    public function fileWrite(string $file, string $data): bool
    {
        $buffer = $this->ffi->newBuffer($data);

        return $this->ffi->call(
            'SteamAPI_ISteamRemoteStorage_FileWrite',
            $this->self,
            $file,
            $buffer,
            strlen($data),
        ) !== 0;
    }

    /**
     * Read a cloud file's full contents. Binary-safe.
     * Returns null if the file does not exist; '' for an existing empty file.
     */
    public function fileRead(string $file): ?string
    {
        if (! $this->fileExists($file)) {
            return null;
        }

        $size = $this->getFileSize($file);
        if ($size <= 0) {
            return '';
        }

        $buffer = $this->ffi->newCdata("char[{$size}]");
        $bytesRead = (int) $this->ffi->call(
            'SteamAPI_ISteamRemoteStorage_FileRead',
            $this->self,
            $file,
            $buffer,
            $size,
        );

        if ($bytesRead <= 0) {
            return '';
        }

        // Length-aware read: a NUL-terminated conversion would truncate binary saves.
        return $this->ffi->readBytes($buffer, $bytesRead);
    }

    public function fileExists(string $file): bool
    {
        return $this->ffi->call('SteamAPI_ISteamRemoteStorage_FileExists', $this->self, $file) !== 0;
    }

    /** True once the file has been committed to the cloud (not just written locally). */
    public function filePersisted(string $file): bool
    {
        return $this->ffi->call('SteamAPI_ISteamRemoteStorage_FilePersisted', $this->self, $file) !== 0;
    }

    public function fileDelete(string $file): bool
    {
        return $this->ffi->call('SteamAPI_ISteamRemoteStorage_FileDelete', $this->self, $file) !== 0;
    }

    /** Remove the local copy but leave the cloud copy intact (re-downloaded on demand). */
    public function fileForget(string $file): bool
    {
        return $this->ffi->call('SteamAPI_ISteamRemoteStorage_FileForget', $this->self, $file) !== 0;
    }

    public function getFileSize(string $file): int
    {
        return (int) $this->ffi->call('SteamAPI_ISteamRemoteStorage_GetFileSize', $this->self, $file);
    }

    /** File modification time as a Unix epoch timestamp (seconds). */
    public function getFileTimestamp(string $file): int
    {
        return (int) $this->ffi->call('SteamAPI_ISteamRemoteStorage_GetFileTimestamp', $this->self, $file);
    }

    public function getFileCount(): int
    {
        return (int) $this->ffi->call('SteamAPI_ISteamRemoteStorage_GetFileCount', $this->self);
    }

    /**
     * File metadata by index (0 .. getFileCount() - 1).
     * Returns null when the index is out of range.
     */
    public function getFileNameAndSize(int $index): ?RemoteStorageFile
    {
        $size = $this->ffi->newCdata('int32_t');
        $name = $this->ffi->call(
            'SteamAPI_ISteamRemoteStorage_GetFileNameAndSize',
            $this->self,
            $index,
            $this->ffi->addr($size),
        );

        $name = $this->ffi->toString($name);
        if ($name === '') {
            return null;
        }

        return new RemoteStorageFile($name, (int) $size->cdata);
    }

    /** Steam Cloud quota (total / available bytes) for the current app. */
    public function getQuota(): RemoteStorageQuota
    {
        $total = $this->ffi->newCdata('uint64_t');
        $available = $this->ffi->newCdata('uint64_t');

        $this->ffi->call(
            'SteamAPI_ISteamRemoteStorage_GetQuota',
            $this->self,
            $this->ffi->addr($total),
            $this->ffi->addr($available),
        );

        return new RemoteStorageQuota((int) $total->cdata, (int) $available->cdata);
    }

    /** Whether the user has Steam Cloud enabled account-wide. */
    public function isCloudEnabledForAccount(): bool
    {
        return $this->ffi->call('SteamAPI_ISteamRemoteStorage_IsCloudEnabledForAccount', $this->self) !== 0;
    }

    /** Whether Steam Cloud is enabled for this specific app. */
    public function isCloudEnabledForApp(): bool
    {
        return $this->ffi->call('SteamAPI_ISteamRemoteStorage_IsCloudEnabledForApp', $this->self) !== 0;
    }

    public function setCloudEnabledForApp(bool $enabled): void
    {
        $this->ffi->call('SteamAPI_ISteamRemoteStorage_SetCloudEnabledForApp', $this->self, $enabled ? 1 : 0);
    }
}
