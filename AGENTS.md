# AGENTS.md — beamworks-php Agent Contract

Universal contract for all AI coding agents (Claude Code, Codex, Gemini, GitHub Copilot).

## Start Here — Reading Order

1. `AGENTS.md` (this file)
2. `.github/copilot-instructions.md` — project conventions, commands, commit format
3. Relevant `.github/instructions/*.instructions.md` — layer-specific rules (read the one matching your working directory)
4. `SESSION_HANDOFF.md` (repo root) — if present, read before touching any code; contains in-progress state

## Core Principles

### Think Before Coding

- Read existing code in the layer you're touching before making changes
- Understand what a function/class does before modifying it
- Check `SESSION_HANDOFF.md` for any WIP or known issues

### Surgical Changes Only

- Modify only what is necessary to fulfill the goal
- Do not refactor or "clean up" unrelated code
- Do not add comments unless the logic genuinely needs clarification

### Goal-Driven, Layer-Aware

- Identify which layer your change lives in (SteamClient / SteamApi\* / SteamFFI / generated/)
- **Never skip a layer**: userland code calls Api wrappers; Api wrappers call SteamFFI; SteamFFI owns all raw FFI
- Codegen addendum: **never hand-edit `generated/`** — modify templates in `src/Codegen/`, then re-run `bin/codegen`

### Every New Flat Function Binding Requires

1. DTO in `src/Dto/` (only when the return is composite)
2. Method in the relevant `src/Api/` class
3. Unit test in `tests/Unit/Api/`
4. Coverage by a round-trip case in the contract suite (single `tests/Contract/SteamFFIContractTest.php`, not one stub per binding)

### Commit Convention

- Format: Conventional Commits — `<type>(<scope>): <summary>` (≤50 chars subject)
- Use `/caveman-commit` Copilot skill to generate messages
- **Always** append Co-authored-by trailer on Copilot commits:
  ```
  Co-authored-by: Copilot <223556219+Copilot@users.noreply.github.com>
  ```

## Quick Command Reference

```bash
composer test                          # full test suite
composer test:unit                     # unit tests only (no FFI)
composer test:contract                 # fake-shim contract tests
composer test -- --filter=TypeMapTest  # single test class
composer lint                          # auto-fix code style
composer lint:check                    # style check only (CI safe)
composer analyse                       # PHPStan level 8
composer ci                            # full CI gate: lint:check + analyse + test:coverage-ci
composer test:coverage                 # coverage (xdebug, ≥80%)
php bin/sync-sdk --sdk-path=/path/to/sdk  # pull SDK artifacts into generated/
php bin/codegen                        # regenerate generated/ from steam_api.json
make -C tests/Fixtures                 # compile fake libsteam shim
php bin/steamworks-smoke 480           # smoke test vs live Steam (Spacewar)
```

## Layer Guide — When to Work Where

| Layer | Path | Responsibility |
|---|---|---|
| Entry point | `src/SteamClient.php` | init/shutdown, Fiber pump, PSR-14 dispatch, exception mapping |
| API wrappers | `src/Api/`, `src/Dto/` | Typed PHP wrappers per Steam interface; returns DTOs; marshals strings/pointers |
| FFI bridge | `src/Ffi/` | Raw FFI::cdef handle; `->call()`, `->ffi()` escape hatch; no business logic |
| Codegen | `src/Codegen/`, `bin/codegen` | Reads `steam_api.json`; emits `generated/` artifacts; never hand-edit output |
| Events | `src/Events/`, `src/CallResult/` | PSR-14 event classes; CallResultHandle for async returns |
| Generated | `generated/` | **Never edit manually**; PHP + cdef artifacts committed to git + shipped in the Composer tarball (only `generated/bin` and `generated/steam_api.json` are gitignored); produced by codegen pipeline |

### Which File to Edit for Common Tasks

- **Add a new Steam interface binding** → `src/Api/`, `src/Dto/`, tests — see `.github/instructions/api-wrappers.instructions.md`
- **Fix codegen output** → `src/Codegen/TypeMap.php` or `src/Codegen/Overrides.php`, then re-run `bin/codegen` — see `.github/instructions/codegen.instructions.md`
- **Fix FFI load/preprocessor** → `src/Ffi/` — see `.github/instructions/ffi.instructions.md`
- **Add a new callback event** → `src/Events/` — see `.github/instructions/callbacks.instructions.md`
- **Bump SDK version** → run `bin/sync-sdk` + `bin/codegen` — see `.github/instructions/sdk-sync.instructions.md`

## Session Continuity

If `SESSION_HANDOFF.md` exists at the repo root:

- Read it **before** making any changes
- It contains: current task, completed steps, next steps, known blockers
- After completing work, update or create `SESSION_HANDOFF.md` with current state

If no handoff file exists, start from the current `git status` and `git log --oneline -10`.
