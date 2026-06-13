<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\Api\Input;
use DatananaCom\BeamworksPhp\Dto\AnalogActionData;
use DatananaCom\BeamworksPhp\Dto\DigitalActionData;
use DatananaCom\BeamworksPhp\Exception\SteamException;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;
use DatananaCom\BeamworksPhp\Generated\ESteamInputType;

/**
 * @param  array<string, callable>  $overrides  flat-fn name => closure(...args)
 * @param  list<mixed>  $cdataValues  values handed out by newCdata() in call order
 */
function makeInputFfi(array $overrides = [], array $cdataValues = []): SteamFFIInterface
{
    return new class($overrides, $cdataValues) implements SteamFFIInterface
    {
        public array $calls = [];

        private int $cdataCallCount = 0;

        public function __construct(private array $overrides, private array $cdataValues) {}

        public function call(string $fn, mixed ...$args): mixed
        {
            $this->calls[] = ['fn' => $fn, 'args' => $args];
            if (isset($this->overrides[$fn])) {
                return ($this->overrides[$fn])(...$args);
            }

            return match ($fn) {
                'SteamAPI_SteamInput_v006' => 'mock_self_ptr',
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
            return $bytes;
        }

        public function readBytes(mixed $cdata, int $length): string
        {
            return '';
        }

        public function ffi(): object
        {
            return new stdClass;
        }
    };
}

describe('Input', function () {
    describe('init()', function () {
        it('maps non-zero return to true', function () {
            $ffi = makeInputFfi(['SteamAPI_ISteamInput_Init' => fn () => 1]);
            expect((new Input($ffi))->init())->toBeTrue();
        });

        it('maps zero return to false', function () {
            $ffi = makeInputFfi(['SteamAPI_ISteamInput_Init' => fn () => 0]);
            expect((new Input($ffi))->init())->toBeFalse();
        });

        it('forwards the explicitlyCallRunFrame flag', function () {
            $ffi = makeInputFfi();
            (new Input($ffi))->init(true);

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamInput_Init'))[0];
            expect($call['args'][1])->toBe(1);
        });
    });

    describe('shutdown()', function () {
        it('maps non-zero return to true', function () {
            $ffi = makeInputFfi(['SteamAPI_ISteamInput_Shutdown' => fn () => 1]);
            expect((new Input($ffi))->shutdown())->toBeTrue();
        });

        it('maps zero return to false', function () {
            $ffi = makeInputFfi(['SteamAPI_ISteamInput_Shutdown' => fn () => 0]);
            expect((new Input($ffi))->shutdown())->toBeFalse();
        });
    });

    describe('runFrame()', function () {
        it('forwards the reservedValue flag and does not throw', function () {
            $ffi = makeInputFfi();
            (new Input($ffi))->runFrame(false);

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamInput_RunFrame'))[0];
            expect($call['args'][1])->toBe(0);
        });
    });

    describe('setInputActionManifestFilePath()', function () {
        it('forwards the path and maps non-zero to true', function () {
            $ffi = makeInputFfi(['SteamAPI_ISteamInput_SetInputActionManifestFilePath' => fn () => 1]);
            expect((new Input($ffi))->setInputActionManifestFilePath('/x.vdf'))->toBeTrue();

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamInput_SetInputActionManifestFilePath'))[0];
            expect($call['args'][1])->toBe('/x.vdf');
        });

        it('maps zero to false', function () {
            $ffi = makeInputFfi();
            expect((new Input($ffi))->setInputActionManifestFilePath('/x.vdf'))->toBeFalse();
        });
    });

    describe('hasNewData()', function () {
        it('maps non-zero to true', function () {
            $ffi = makeInputFfi(['SteamAPI_ISteamInput_BNewDataAvailable' => fn () => 1]);
            expect((new Input($ffi))->hasNewData())->toBeTrue();
        });

        it('maps zero to false', function () {
            $ffi = makeInputFfi();
            expect((new Input($ffi))->hasNewData())->toBeFalse();
        });
    });

    describe('getConnectedControllers()', function () {
        it('returns empty array when count is zero', function () {
            $ffi = makeInputFfi(['SteamAPI_ISteamInput_GetConnectedControllers' => fn () => 0]);
            expect((new Input($ffi))->getConnectedControllers())->toBe([]);
        });
    });

    describe('getActionSetHandle()', function () {
        it('returns the cast int handle', function () {
            $ffi = makeInputFfi(['SteamAPI_ISteamInput_GetActionSetHandle' => fn () => 1001]);
            expect((new Input($ffi))->getActionSetHandle('InGame'))->toBe(1001);
        });

        it('forwards the action set name', function () {
            $ffi = makeInputFfi();
            (new Input($ffi))->getActionSetHandle('InGame');

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamInput_GetActionSetHandle'))[0];
            expect($call['args'][1])->toBe('InGame');
        });
    });

    describe('activateActionSet()', function () {
        it('forwards both handles', function () {
            $ffi = makeInputFfi();
            (new Input($ffi))->activateActionSet(5, 1001);

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamInput_ActivateActionSet'))[0];
            expect($call['args'][1])->toBe(5)
                ->and($call['args'][2])->toBe(1001);
        });
    });

    describe('getCurrentActionSet()', function () {
        it('returns the cast int handle', function () {
            $ffi = makeInputFfi(['SteamAPI_ISteamInput_GetCurrentActionSet' => fn () => 1001]);
            expect((new Input($ffi))->getCurrentActionSet(5))->toBe(1001);
        });
    });

    describe('getDigitalActionHandle()', function () {
        it('returns the cast int handle', function () {
            $ffi = makeInputFfi(['SteamAPI_ISteamInput_GetDigitalActionHandle' => fn () => 2002]);
            expect((new Input($ffi))->getDigitalActionHandle('jump'))->toBe(2002);
        });
    });

    describe('getDigitalActionData()', function () {
        it('maps bState=1 bActive=1 to state=true active=true', function () {
            $ffi = makeInputFfi([
                'SteamAPI_ISteamInput_GetDigitalActionData' => fn () => (object) ['bState' => 1, 'bActive' => 1],
            ]);
            $data = (new Input($ffi))->getDigitalActionData(5, 2002);

            expect($data)->toBeInstanceOf(DigitalActionData::class)
                ->and($data->state)->toBeTrue()
                ->and($data->active)->toBeTrue();
        });

        it('maps bState=0 bActive=0 to state=false active=false', function () {
            $ffi = makeInputFfi([
                'SteamAPI_ISteamInput_GetDigitalActionData' => fn () => (object) ['bState' => 0, 'bActive' => 0],
            ]);
            $data = (new Input($ffi))->getDigitalActionData(5, 2002);

            expect($data->state)->toBeFalse()
                ->and($data->active)->toBeFalse();
        });
    });

    describe('getAnalogActionHandle()', function () {
        it('returns the cast int handle', function () {
            $ffi = makeInputFfi(['SteamAPI_ISteamInput_GetAnalogActionHandle' => fn () => 3003]);
            expect((new Input($ffi))->getAnalogActionHandle('move'))->toBe(3003);
        });
    });

    describe('getAnalogActionData()', function () {
        it('maps struct fields to AnalogActionData', function () {
            $ffi = makeInputFfi([
                'SteamAPI_ISteamInput_GetAnalogActionData' => fn () => (object) [
                    'eMode' => 1,
                    'x' => 0.5,
                    'y' => -0.25,
                    'bActive' => 1,
                ],
            ]);
            $data = (new Input($ffi))->getAnalogActionData(5, 3003);

            expect($data)->toBeInstanceOf(AnalogActionData::class)
                ->and($data->mode)->toBe(1)
                ->and($data->x)->toBe(0.5)
                ->and($data->y)->toBe(-0.25)
                ->and($data->active)->toBeTrue();
        });

        it('maps bActive=0 to active=false', function () {
            $ffi = makeInputFfi([
                'SteamAPI_ISteamInput_GetAnalogActionData' => fn () => (object) [
                    'eMode' => 0,
                    'x' => 0.0,
                    'y' => 0.0,
                    'bActive' => 0,
                ],
            ]);
            $data = (new Input($ffi))->getAnalogActionData(5, 3003);

            expect($data->active)->toBeFalse();
        });
    });

    describe('triggerVibration()', function () {
        it('forwards all three args', function () {
            $ffi = makeInputFfi();
            (new Input($ffi))->triggerVibration(5, 100, 200);

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamInput_TriggerVibration'))[0];
            expect($call['args'][1])->toBe(5)
                ->and($call['args'][2])->toBe(100)
                ->and($call['args'][3])->toBe(200);
        });
    });

    describe('setLEDColor()', function () {
        it('forwards all five args', function () {
            $ffi = makeInputFfi();
            (new Input($ffi))->setLEDColor(5, 255, 0, 128, 0);

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamInput_SetLEDColor'))[0];
            expect($call['args'][1])->toBe(5)
                ->and($call['args'][2])->toBe(255)
                ->and($call['args'][3])->toBe(0)
                ->and($call['args'][4])->toBe(128)
                ->and($call['args'][5])->toBe(0);
        });
    });

    describe('getInputTypeForHandle()', function () {
        it('returns the matching ESteamInputType case', function () {
            $ffi = makeInputFfi(['SteamAPI_ISteamInput_GetInputTypeForHandle' => fn () => 1]);
            expect((new Input($ffi))->getInputTypeForHandle(5))->toBe(ESteamInputType::_SteamController);
        });

        it('throws SteamException for an unknown value', function () {
            $ffi = makeInputFfi(['SteamAPI_ISteamInput_GetInputTypeForHandle' => fn () => 99]);
            expect(fn () => (new Input($ffi))->getInputTypeForHandle(5))->toThrow(SteamException::class);
        });
    });

    describe('showBindingPanel()', function () {
        it('maps non-zero to true', function () {
            $ffi = makeInputFfi(['SteamAPI_ISteamInput_ShowBindingPanel' => fn () => 1]);
            expect((new Input($ffi))->showBindingPanel(5))->toBeTrue();
        });

        it('maps zero to false', function () {
            $ffi = makeInputFfi();
            expect((new Input($ffi))->showBindingPanel(5))->toBeFalse();
        });
    });

    describe('getActiveActionSetLayers()', function () {
        it('returns an empty array when no layers are active', function () {
            $ffi = makeInputFfi(['SteamAPI_ISteamInput_GetActiveActionSetLayers' => fn () => 0]);
            expect((new Input($ffi))->getActiveActionSetLayers(5))->toBe([]);
        });
    });

    describe('stopAnalogActionMomentum()', function () {
        it('forwards the controller + analog action handle', function () {
            $ffi = makeInputFfi();
            (new Input($ffi))->stopAnalogActionMomentum(5, 99);

            $call = array_values(array_filter($ffi->calls, fn ($c) => $c['fn'] === 'SteamAPI_ISteamInput_StopAnalogActionMomentum'))[0];
            expect($call['args'][1])->toBe(5)
                ->and($call['args'][2])->toBe(99);
        });
    });
});
