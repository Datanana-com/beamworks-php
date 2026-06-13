<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Api;

use DatananaCom\BeamworksPhp\Dto\AnalogActionData;
use DatananaCom\BeamworksPhp\Dto\DigitalActionData;
use DatananaCom\BeamworksPhp\Exception\SteamException;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;
use DatananaCom\BeamworksPhp\Generated\ESteamInputType;

/**
 * Typed wrapper for ISteamInput v006 — the modern Steam Input API.
 *
 * ISteamController v008 is the deprecated alias; it is intentionally excluded.
 * InputHandle_t values are uint64 surfaced as wraparound (possibly negative)
 * ints — treat them as opaque handles (equality / pass-through only, no math).
 */
final class Input
{
    private mixed $self; // void* interface pointer

    public function __construct(private readonly SteamFFIInterface $ffi)
    {
        $this->self = $this->ffi->call('SteamAPI_SteamInput_v006');
    }

    public function init(bool $explicitlyCallRunFrame = false): bool
    {
        return $this->ffi->call('SteamAPI_ISteamInput_Init', $this->self, $explicitlyCallRunFrame ? 1 : 0) !== 0;
    }

    public function shutdown(): bool
    {
        return $this->ffi->call('SteamAPI_ISteamInput_Shutdown', $this->self) !== 0;
    }

    public function runFrame(bool $reservedValue = true): void
    {
        $this->ffi->call('SteamAPI_ISteamInput_RunFrame', $this->self, $reservedValue ? 1 : 0);
    }

    public function setInputActionManifestFilePath(string $absolutePath): bool
    {
        return $this->ffi->call('SteamAPI_ISteamInput_SetInputActionManifestFilePath', $this->self, $absolutePath) !== 0;
    }

    public function hasNewData(): bool
    {
        return $this->ffi->call('SteamAPI_ISteamInput_BNewDataAvailable', $this->self) !== 0;
    }

    /**
     * Returns the InputHandle_t values for all currently connected controllers.
     * The buffer is fixed at STEAM_INPUT_MAX_COUNT (16) — no separate count call needed.
     *
     * @return list<int>
     */
    public function getConnectedControllers(): array
    {
        $arr = $this->ffi->newCdata('InputHandle_t[16]');
        $n = (int) $this->ffi->call('SteamAPI_ISteamInput_GetConnectedControllers', $this->self, $arr);

        $handles = [];
        for ($i = 0; $i < $n; $i++) {
            $handles[] = (int) $arr[$i];
        }

        return $handles;
    }

    /** Returns the InputActionSetHandle_t for the named action set. */
    public function getActionSetHandle(string $actionSetName): int
    {
        return (int) $this->ffi->call('SteamAPI_ISteamInput_GetActionSetHandle', $this->self, $actionSetName);
    }

    public function activateActionSet(int $inputHandle, int $actionSetHandle): void
    {
        $this->ffi->call('SteamAPI_ISteamInput_ActivateActionSet', $this->self, $inputHandle, $actionSetHandle);
    }

    /** Returns the currently active InputActionSetHandle_t for the given controller. */
    public function getCurrentActionSet(int $inputHandle): int
    {
        return (int) $this->ffi->call('SteamAPI_ISteamInput_GetCurrentActionSet', $this->self, $inputHandle);
    }

    public function activateActionSetLayer(int $inputHandle, int $actionSetLayerHandle): void
    {
        $this->ffi->call('SteamAPI_ISteamInput_ActivateActionSetLayer', $this->self, $inputHandle, $actionSetLayerHandle);
    }

    public function deactivateActionSetLayer(int $inputHandle, int $actionSetLayerHandle): void
    {
        $this->ffi->call('SteamAPI_ISteamInput_DeactivateActionSetLayer', $this->self, $inputHandle, $actionSetLayerHandle);
    }

    public function deactivateAllActionSetLayers(int $inputHandle): void
    {
        $this->ffi->call('SteamAPI_ISteamInput_DeactivateAllActionSetLayers', $this->self, $inputHandle);
    }

    /**
     * InputActionSetHandle_t values for the action-set layers currently active on
     * a controller. Buffer fixed at STEAM_INPUT_MAX_ACTIVE_LAYERS (16).
     *
     * @return list<int>
     */
    public function getActiveActionSetLayers(int $inputHandle): array
    {
        $arr = $this->ffi->newCdata('InputActionSetHandle_t[16]');
        $n = (int) $this->ffi->call('SteamAPI_ISteamInput_GetActiveActionSetLayers', $this->self, $inputHandle, $arr);

        $handles = [];
        for ($i = 0; $i < $n; $i++) {
            $handles[] = (int) $arr[$i];
        }

        return $handles;
    }

    /** Returns the InputDigitalActionHandle_t for the named digital action. */
    public function getDigitalActionHandle(string $actionName): int
    {
        return (int) $this->ffi->call('SteamAPI_ISteamInput_GetDigitalActionHandle', $this->self, $actionName);
    }

    /** Returns the current state of a digital action for the given controller. */
    public function getDigitalActionData(int $inputHandle, int $digitalActionHandle): DigitalActionData
    {
        $d = $this->ffi->call('SteamAPI_ISteamInput_GetDigitalActionData', $this->self, $inputHandle, $digitalActionHandle);

        return new DigitalActionData(
            (bool) ((int) $d->bState !== 0),
            (bool) ((int) $d->bActive !== 0),
        );
    }

    /** Returns the InputAnalogActionHandle_t for the named analog action. */
    public function getAnalogActionHandle(string $actionName): int
    {
        return (int) $this->ffi->call('SteamAPI_ISteamInput_GetAnalogActionHandle', $this->self, $actionName);
    }

    /** Returns the current state of an analog action for the given controller. */
    public function getAnalogActionData(int $inputHandle, int $analogActionHandle): AnalogActionData
    {
        $d = $this->ffi->call('SteamAPI_ISteamInput_GetAnalogActionData', $this->self, $inputHandle, $analogActionHandle);

        return new AnalogActionData(
            (int) $d->eMode,
            (float) $d->x,
            (float) $d->y,
            (bool) ((int) $d->bActive !== 0),
        );
    }

    /** Stop an analog action's residual momentum (e.g. a flick-stick spin) on a controller. */
    public function stopAnalogActionMomentum(int $inputHandle, int $analogActionHandle): void
    {
        $this->ffi->call('SteamAPI_ISteamInput_StopAnalogActionMomentum', $this->self, $inputHandle, $analogActionHandle);
    }

    /** Send a haptic pulse to the controller's left and right motors (0–65535). */
    public function triggerVibration(int $inputHandle, int $leftSpeed, int $rightSpeed): void
    {
        $this->ffi->call('SteamAPI_ISteamInput_TriggerVibration', $this->self, $inputHandle, $leftSpeed, $rightSpeed);
    }

    /** Set the LED color (each channel 0–255) on controllers that support it. $flags: 0 = set color, 1 = restore user default. */
    public function setLEDColor(int $inputHandle, int $r, int $g, int $b, int $flags): void
    {
        $this->ffi->call('SteamAPI_ISteamInput_SetLEDColor', $this->self, $inputHandle, $r, $g, $b, $flags);
    }

    /** Returns the ESteamInputType for the given controller handle. */
    public function getInputTypeForHandle(int $inputHandle): ESteamInputType
    {
        $raw = (int) $this->ffi->call('SteamAPI_ISteamInput_GetInputTypeForHandle', $this->self, $inputHandle);

        return ESteamInputType::tryFrom($raw) ?? throw new SteamException("GetInputTypeForHandle returned unknown ESteamInputType: {$raw}");
    }

    /** Opens the Steam Input binding panel for the given controller. */
    public function showBindingPanel(int $inputHandle): bool
    {
        return $this->ffi->call('SteamAPI_ISteamInput_ShowBindingPanel', $this->self, $inputHandle) !== 0;
    }
}
