# Sticky and Overflow Fixes

Use these checks when sticky elements break across breakpoints or inside scroll containers.

## Common Causes

- A parent has `overflow: hidden/auto/scroll` and clips the sticky element.
- A parent has `transform` or `filter`, creating a new containing block.
- The sticky element is inside a flex container without an explicit height.

## Fix Checklist

1. Ensure ancestors of the sticky element use `overflow: visible` when possible.
2. Remove `transform` on parents or move sticky outside that stacking context.
3. Give the scroll container an explicit height if sticky is scoped to it.
4. Set a `top` value and reset to `position: static` at small breakpoints.

## Foundation Sticky Pattern

```html
<div data-sticky-container>
  <div class="sticky" data-sticky data-margin-top="1" data-sticky-on="medium">
    <!-- sticky content -->
  </div>
</div>
```

## CSS Fallback

```scss
.sidebar {
  position: sticky;
  top: 1rem;

  @include breakpoint(small only) {
    position: static;
  }
}
```

Notes:
- If sticky is inside a grid cell, ensure the cell is not `overflow: hidden`.
- Verify behavior at each breakpoint when layout switches from stacked to columns.
