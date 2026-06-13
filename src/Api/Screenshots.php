<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Api;

use DatananaCom\BeamworksPhp\Dto\ScreenshotHandle;
use DatananaCom\BeamworksPhp\Dto\SteamId;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;

final class Screenshots
{
    private mixed $self; // void* interface pointer

    public function __construct(private readonly SteamFFIInterface $ffi)
    {
        $this->self = $this->ffi->call('SteamAPI_SteamScreenshots_v003');
    }

    /**
     * Submit a raw RGB screenshot buffer directly to Steam.
     *
     * @param  string  $rgb  Raw RGB pixel data (width * height * 3 bytes).
     */
    public function writeScreenshot(string $rgb, int $width, int $height): ScreenshotHandle
    {
        $buf = $this->ffi->newBuffer($rgb);
        $raw = $this->ffi->call(
            'SteamAPI_ISteamScreenshots_WriteScreenshot',
            $this->self,
            $buf,
            strlen($rgb),
            $width,
            $height,
        );

        return new ScreenshotHandle((int) $raw);
    }

    /**
     * Add an existing image file on disk to the Steam screenshot library.
     *
     * @param  string|null  $thumbnailFilename  Path to thumbnail image, or null for none.
     */
    public function addScreenshotToLibrary(
        string $filename,
        ?string $thumbnailFilename,
        int $width,
        int $height,
    ): ScreenshotHandle {
        $raw = $this->ffi->call(
            'SteamAPI_ISteamScreenshots_AddScreenshotToLibrary',
            $this->self,
            $filename,
            $thumbnailFilename,
            $width,
            $height,
        );

        return new ScreenshotHandle((int) $raw);
    }

    /** Request Steam to take a screenshot (fires ScreenshotRequested_t callback). */
    public function triggerScreenshot(): void
    {
        $this->ffi->call('SteamAPI_ISteamScreenshots_TriggerScreenshot', $this->self);
    }

    /**
     * Enable or disable hooking screenshots.
     *
     * When hooked, Steam fires ScreenshotRequested_t instead of capturing
     * automatically; the app must then call writeScreenshot() or
     * addScreenshotToLibrary() manually.
     */
    public function hookScreenshots(bool $hook): void
    {
        $this->ffi->call(
            'SteamAPI_ISteamScreenshots_HookScreenshots',
            $this->self,
            $hook ? 1 : 0,
        );
    }

    public function isScreenshotsHooked(): bool
    {
        return $this->ffi->call('SteamAPI_ISteamScreenshots_IsScreenshotsHooked', $this->self) !== 0;
    }

    /**
     * Tag a screenshot with a location string (e.g. level name).
     *
     * Returns false if the handle is invalid or the location could not be set.
     */
    public function setLocation(ScreenshotHandle $handle, string $location): bool
    {
        return $this->ffi->call(
            'SteamAPI_ISteamScreenshots_SetLocation',
            $this->self,
            $handle->handle,
            $location,
        ) !== 0;
    }

    /**
     * Tag a screenshot with a Steam user who appeared in it.
     *
     * Returns false if the handle or user is invalid.
     */
    public function tagUser(ScreenshotHandle $handle, SteamId $user): bool
    {
        return $this->ffi->call(
            'SteamAPI_ISteamScreenshots_TagUser',
            $this->self,
            $handle->handle,
            $user->value,
        ) !== 0;
    }

    /**
     * Tag a screenshot with a published Workshop item.
     *
     * Returns false if the handle or published file id is invalid.
     */
    public function tagPublishedFile(ScreenshotHandle $handle, int $publishedFileId): bool
    {
        return $this->ffi->call(
            'SteamAPI_ISteamScreenshots_TagPublishedFile',
            $this->self,
            $handle->handle,
            $publishedFileId,
        ) !== 0;
    }

    /**
     * Add a VR screenshot pair (flat + stereo/equirectangular) to the library.
     *
     * @param  int  $type  EVRScreenshotType value (pass as raw int).
     */
    public function addVRScreenshotToLibrary(
        int $type,
        string $filename,
        string $vrFilename,
    ): ScreenshotHandle {
        $raw = $this->ffi->call(
            'SteamAPI_ISteamScreenshots_AddVRScreenshotToLibrary',
            $this->self,
            $type,
            $filename,
            $vrFilename,
        );

        return new ScreenshotHandle((int) $raw);
    }
}
