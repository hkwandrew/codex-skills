# SCSS Token Usage

Prefer existing tokens in the codebase. Add new tokens only when necessary and keep naming consistent.

## Token Naming (example)

```scss
$color-surface: #ffffff;
$color-ink: #1b1b1b;
$color-brand-600: #1b5ef0;

$space-1: 0.25rem;
$space-2: 0.5rem;
$space-3: 0.75rem;
$space-4: 1rem;
$space-5: 1.5rem;

$radius-sm: 4px;
$radius-md: 8px;

$duration-fast: 150ms;
$duration-base: 250ms;
$ease-standard: cubic-bezier(0.2, 0.0, 0.2, 1);
```

## Foundation-Friendly Patterns

```scss
.card {
  padding: $space-4;
  border-radius: $radius-md;
  background: $color-surface;
  color: $color-ink;
  transition: box-shadow $duration-base $ease-standard;

  @include breakpoint(medium) {
    padding: $space-5;
  }

  @media (prefers-reduced-motion: reduce) {
    transition: none;
  }
}
```

Notes:
- Use Foundation mixins like `breakpoint()` and `rem-calc()` if the project uses them.
- Keep motion tokens aligned with Motion UI timings when possible.
