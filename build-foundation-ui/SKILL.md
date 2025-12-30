---
name: build-foundation-ui
description: Implement or refactor WordPress plugin/admin UIs using Foundation 6 + Motion UI with accessible markup, SCSS token usage, and pragmatic modern JS (vanilla/jQuery). Use when asked to build or refactor components into Foundation Reveal/Tabs/Grids, create responsive admin dashboard card grids, fix sticky/overflow behavior across breakpoints, or implement scanner-style/state-machine UI flows. Prefer Foundation + vanilla/jQuery; use React only when it clearly fits; never Tailwind.
---

# Build Foundation UI

## Overview

Implement or refactor WordPress UI with Foundation 6 and Motion UI, keep markup accessible, style through SCSS tokens, and add behavior with small JS modules.

## Workflow

1. Inspect the current stack (Foundation version, SCSS token files, existing JS module patterns, and any React presence).
2. Choose the smallest viable tool: Foundation components + Motion UI by default; use React only if the UI is complex, state-heavy, or already React-based.
3. Build markup with Foundation patterns and data attributes; add or preserve ARIA and keyboard behavior. See `references/foundation-cookbook.md` and `references/accessibility.md`.
4. Style with existing SCSS tokens and Foundation mixins; avoid new tokens unless needed and keep them consistent. See `references/scss-tokens.md`.
5. Implement behavior with a JS module pattern (init/destroy + event delegation). Use Foundation JS initialization if needed. See `references/js-modules.md`.
6. Validate breakpoints, Motion UI preferences (reduced motion), focus traps in Reveal, and sticky/overflow behavior. See `references/sticky-overflow.md` for fixes.

## References

- `references/foundation-cookbook.md` for copy/paste Foundation 6 component patterns and Motion UI usage.
- `references/accessibility.md` for ARIA and keyboard interaction conventions in Foundation components.
- `references/scss-tokens.md` for token naming and Foundation-friendly SCSS patterns.
- `references/js-modules.md` for JS module structure, delegation, and state-machine flows.
- `references/sticky-overflow.md` for cross-breakpoint sticky and overflow fixes.
