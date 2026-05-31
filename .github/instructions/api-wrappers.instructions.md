---
applyTo: "src/Api/**,src/Dto/**"
---

# Api Wrappers + DTOs

## Api class pattern

```php
class User {
    private \FFI\CData $self;

    public function __construct(private SteamFFIInterface $ffi) {
        $this->self = $ffi->call('SteamAPI_SteamUser_v023');
    }
}
```

- Constructor calls accessor (e.g. `SteamAPI_SteamUser_v023()`) → store in `$this->self`
- All method calls pass `$this->self` as first arg
- Accessor name from `interfaces[].accessors[].name_flat` in `steam_api.json`

## Return type marshalling

- `bool` result: `!== 0` (FFI returns uint8_t, not PHP bool)
- `string`: `$this->ffi->toString($ptr)` — never cast CData to string directly
- `uint64_t` → `(int)` cast — PHP int is 64-bit on supported platforms; safe
- Struct out-params: `newCdata` → `addr` → read `.cdata` field after call

## DTOs (`src/Dto/`)

- `final readonly class`; constructor promotion; no setters
- `fromX()` static factory (e.g. `fromCdata`, `fromArray`)
- No FFI types in DTO fields; only PHP scalars + other DTOs

## SteamAPICall_t returns

Methods returning `SteamAPICall_t` → return `CallResultHandle`, never await inline.
Caller decides when/whether to await. `await()` only valid from within Fiber context.

## Interface priority

Add wrappers in this order:
1. `User` — identity, auth tickets
2. `Friends` — persona names
3. `UserStats` — achievements, stats
4. `Apps` / `Utils` — DLC, overlay, language
5. `RemoteStorage` — cloud saves
6. `Inventory` — item-based
7. `UGC` — Workshop
8. `Input` — controller (lowest)

## New binding checklist

- [ ] DTO in `src/Dto/` if new return type needed
- [ ] Method in `src/Api/{Name}.php`
- [ ] Unit test in `tests/Unit/Api/{Name}Test.php` (mock SteamFFIInterface; no real FFI)
- [ ] A round-trip case added to the single contract suite in `tests/Contract/` (skip gracefully if shim absent)
- [ ] Run `composer test:unit` before committing
