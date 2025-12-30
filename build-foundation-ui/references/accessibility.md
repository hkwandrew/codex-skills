# Accessibility Conventions

Follow Foundation markup first, then add ARIA to cover customizations.

## General

- Use semantic headings in order (`h2` -> `h3`) and avoid skipping levels.
- Label all form controls with `<label for>` or `aria-label`.
- Keep clickable elements as `<button type="button">` or `<a>` with `href`.
- Provide visible focus styles; do not remove focus outlines without a replacement.

## Reveal (Modal)

- Ensure the modal content has a clear heading.
- Keep `data-reveal` so Foundation manages focus.
- Use a close button with `aria-label`.
- Return focus to the trigger after close when custom behavior is added.

## Tabs

- Ensure tab labels are clear and unique.
- If you customize the tab JS, maintain `aria-selected` and `aria-controls`.
- Keep panels focusable if content is interactive.

## Status and Errors

- Use `aria-live="polite"` for scan results or async updates.
- Mark invalid fields with `aria-invalid="true"` and connect to error text via `aria-describedby`.

## Icons

- Decorative icons: `aria-hidden="true"`.
- Action icons: add `aria-label` to the button.
