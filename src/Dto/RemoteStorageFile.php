<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Dto;

/**
 * Metadata for a single Steam Cloud file, as returned by
 * RemoteStorage::getFileNameAndSize().
 */
final readonly class RemoteStorageFile
{
    public function __construct(
        public string $name,
        public int $sizeInBytes,
    ) {}
}
