---
mode: agent
description: Scaffold a new Steam interface wrapper
---

# New Steam Interface: {{interfaceName}}

Read `.github/instructions/api-wrappers.instructions.md` first.

Given interface name `{{interfaceName}}` (e.g. `ISteamApps`):

1. Find its accessor in `steam_api.json` (`interfaces[].accessors[].name_flat`)
2. Find its method list in `steam_api.json` (`interfaces[].methods[]`)
3. For each method the user wants:
   - Add DTO to `src/Dto/` if new return type needed
   - Add method to `src/Api/{{Name}}.php`
   - Add unit test to `tests/Unit/Api/{{Name}}Test.php`
   - Add contract test stub to `tests/Contract/` (skip if shim not compiled)
4. Run `composer test:unit` to verify
5. Commit: `feat(api): add {{Name}} wrapper`

## Checklist

- [ ] Accessor name resolved from JSON
- [ ] `src/Api/{{Name}}.php` created; constructor stores `$this->self`
- [ ] All requested methods implemented; return types marshalled per instructions
- [ ] DTOs in `src/Dto/` are `final readonly`; no FFI types exposed
- [ ] Unit tests mock `SteamFFIInterface`; no real FFI
- [ ] Contract stub skips gracefully when shim absent
- [ ] `composer test:unit` passes
