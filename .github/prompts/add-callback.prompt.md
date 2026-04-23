---
mode: agent
description: Add a new PSR-14 event class for a Steamworks callback struct
---

# Add Callback Event: {{callbackStructName}}

Read `.github/instructions/callbacks.instructions.md` first.

Given callback struct name `{{callbackStructName}}` (e.g. `PersonaStateChange_t`):

1. Find the struct in `steam_api.json` under `callback_structs[]`
   - Note the `id` (callback ID) and `fields[]`
2. Create `src/Events/{{callbackStructName}}Event.php`:
   - `final readonly class` implementing PSR-14 `object` (optionally `StoppableEventInterface`)
   - Constructor fields match struct fields; use PHP scalar types (no FFI\CData)
   - Static `fromCdata(\FFI\CData $data): static` factory method
3. Register in pump dispatcher logic in `SteamClient` to dispatch the typed event alongside `SteamCallbackEvent`
4. Add unit test in `tests/Unit/Events/{{callbackStructName}}EventTest.php`:
   - Test `fromCdata` factory with mocked CData values
5. Verify `CallbackRegistry::MAP` contains the ID (it is generated — do NOT add manually)
6. Run `composer test:unit` to verify
7. Commit: `feat(events): add {{callbackStructName}}Event`

## Checklist

- [ ] Struct found in `callback_structs[]`; ID noted
- [ ] Event class created; all fields are PHP scalars
- [ ] `fromCdata()` factory correctly reads each field
- [ ] Pump dispatcher updated to dispatch typed event
- [ ] Unit test covers `fromCdata` factory
- [ ] `CallbackRegistry::MAP` already has ID (generated — do not hardcode)
- [ ] `composer test:unit` passes
