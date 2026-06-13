<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Dto;

use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;

/**
 * One Workshop item's metadata, decoded from a SteamUGCDetails_t row of a
 * completed catalog query (Ugc::getQueryUgcResult()).
 *
 * uint64 ids/handles ($publishedFileId, $ownerSteamId, $fileHandle,
 * $previewFileHandle, $totalFilesSize) are wraparound ints — opaque, equality
 * only. $result / $fileType / $visibility are the raw int values of EResult /
 * EWorkshopFileType / ERemoteStoragePublishedFileVisibility. $tags is the raw
 * comma-separated tag list (truncated when $tagsTruncated is true).
 * $fileSize / $previewFileSize are int32_t (signed); Steam reports non-negative
 * values — a negative one signals a broken query result.
 */
final readonly class UgcDetails
{
    public function __construct(
        public int $publishedFileId,
        public int $result,
        public int $fileType,
        public int $creatorAppId,
        public int $consumerAppId,
        public string $title,
        public string $description,
        public int $ownerSteamId,
        public int $timeCreated,
        public int $timeUpdated,
        public int $visibility,
        public bool $banned,
        public bool $acceptedForUse,
        public bool $tagsTruncated,
        public string $tags,
        public int $fileHandle,
        public int $previewFileHandle,
        public string $fileName,
        public int $fileSize,
        public int $previewFileSize,
        public string $url,
        public int $votesUp,
        public int $votesDown,
        public float $score,
        public int $numChildren,
        public int $totalFilesSize,
    ) {}

    /**
     * Decode a filled SteamUGCDetails_t struct (a CData, kept `mixed` so the flat
     * struct fields read cleanly — newCdata() returns mixed). $ffi is used only
     * for char[]→string.
     */
    public static function fromCdata(mixed $d, SteamFFIInterface $ffi): self
    {
        return new self(
            (int) $d->m_nPublishedFileId,
            (int) $d->m_eResult,
            (int) $d->m_eFileType,
            (int) $d->m_nCreatorAppID,
            (int) $d->m_nConsumerAppID,
            $ffi->toString($d->m_rgchTitle),
            $ffi->toString($d->m_rgchDescription),
            (int) $d->m_ulSteamIDOwner,
            (int) $d->m_rtimeCreated,
            (int) $d->m_rtimeUpdated,
            (int) $d->m_eVisibility,
            $d->m_bBanned !== 0,
            $d->m_bAcceptedForUse !== 0,
            $d->m_bTagsTruncated !== 0,
            $ffi->toString($d->m_rgchTags),
            (int) $d->m_hFile,
            (int) $d->m_hPreviewFile,
            $ffi->toString($d->m_pchFileName),
            (int) $d->m_nFileSize,
            (int) $d->m_nPreviewFileSize,
            $ffi->toString($d->m_rgchURL),
            (int) $d->m_unVotesUp,
            (int) $d->m_unVotesDown,
            (float) $d->m_flScore,
            (int) $d->m_unNumChildren,
            (int) $d->m_ulTotalFilesSize,
        );
    }
}
