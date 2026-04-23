---
mode: agent
description: Run sync-sdk + codegen locally and summarize the generated diff
---

# Bump SDK

Read `.github/instructions/sdk-sync.instructions.md` first.

Given a local path to the unpacked Steamworks SDK (`{{sdkPath}}`):

1. Run `php bin/sync-sdk --sdk-path={{sdkPath}}`
   - Validates SDK path and `public/steam/steam_api.json` exist
   - Reads version from `Readme.txt`
   - Writes `generated/sdk-version.json`
   - Copies `steam_api.json` and platform libs into `generated/`
2. Run `php bin/codegen`
   - Regenerates `generated/steam_api.cdef.h`, `generated/SteamTypes.php`, `generated/CallbackRegistry.php`
3. Run `git diff --stat generated/` to summarise what changed
4. Report:
   - New SDK version (from `generated/sdk-version.json`)
   - Files changed under `generated/`
   - Any new/removed functions, structs, or enums (scan diff for `+` / `-` lines)
   - Whether `src/Codegen/TypeMap.php` or `src/Codegen/Overrides.php` need updating
5. If TypeMap/Overrides changes required, flag them but do NOT mix into bump commit
6. Commit only `generated/` changes: `chore(sdk): bump to v{{newVersion}}`

## Checklist

- [ ] `bin/sync-sdk` completed without errors
- [ ] `bin/codegen` completed without errors
- [ ] `generated/sdk-version.json` updated to new version
- [ ] Diff summarised; breaking API changes flagged
- [ ] No `src/` changes in this commit
- [ ] Commit message matches convention: `chore(sdk): bump to vX.Y`
