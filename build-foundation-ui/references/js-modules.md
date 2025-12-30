# JS Behavior Modules

Use small modules with `init`/`destroy`, event delegation, and data attributes. Match the project style (ES modules or IIFE + jQuery).

## Module Pattern (Vanilla)

```js
const modules = new Map();

function initModule(name, root = document) {
  const elements = root.querySelectorAll(`[data-module="${name}"]`);
  elements.forEach((el) => {
    if (modules.has(el)) return;
    const cleanup = window.CWModules[name](el) || (() => {});
    modules.set(el, cleanup);
  });
}

function destroyModule(el) {
  const cleanup = modules.get(el);
  if (cleanup) cleanup();
  modules.delete(el);
}

document.addEventListener("DOMContentLoaded", () => {
  initModule("scanner-flow");
});
```

## Event Delegation

```js
document.addEventListener("click", (event) => {
  const trigger = event.target.closest("[data-action]");
  if (!trigger) return;

  if (trigger.dataset.action === "scan-start") {
    event.preventDefault();
    // handle scan start
  }
});
```

## State Machine Pattern (Scanner Flow)

```js
window.CWModules = window.CWModules || {};

window.CWModules["scanner-flow"] = (root) => {
  const ui = {
    status: root.querySelector("[data-role='status']"),
  };

  const transitions = {
    idle: { SCAN: "scanning" },
    scanning: { SUCCESS: "success", FAIL: "error" },
    success: { RESET: "idle" },
    error: { RESET: "idle" },
  };

  let state = "idle";

  function setState(next) {
    state = next;
    root.dataset.state = state;
    if (ui.status) ui.status.textContent = state;
  }

  function send(event) {
    const next = transitions[state] && transitions[state][event];
    if (next) setState(next);
  }

  const onClick = (event) => {
    const trigger = event.target.closest("[data-action]");
    if (!trigger) return;
    if (trigger.dataset.action === "scan-start") send("SCAN");
    if (trigger.dataset.action === "scan-reset") send("RESET");
  };

  root.addEventListener("click", onClick);

  return () => {
    root.removeEventListener("click", onClick);
  };
};
```

Notes:
- Keep state in `data-state` for styling and testing.
- Use `aria-live` on the status element when updates must be announced.
- If Foundation components are added dynamically, run `$(root).foundation()` or the project-specific init hook.
