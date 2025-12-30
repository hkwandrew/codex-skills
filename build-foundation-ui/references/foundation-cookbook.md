# Foundation Component Cookbook

Use these patterns as a base. Keep data attributes intact so Foundation JS and Motion UI work.

## Reveal (Modal)

```html
<button class="button" data-open="user-reveal" aria-controls="user-reveal">
  Manage User
</button>

<div class="reveal" id="user-reveal" data-reveal data-animation-in="fade-in" data-animation-out="fade-out">
  <h2 id="user-reveal-title">Manage User</h2>
  <p id="user-reveal-desc">Update permissions and access.</p>

  <div class="grid-x grid-margin-x">
    <div class="cell medium-6">
      <!-- form fields -->
    </div>
    <div class="cell medium-6">
      <!-- form fields -->
    </div>
  </div>

  <button class="close-button" data-close aria-label="Close modal" type="button">
    <span aria-hidden="true">&times;</span>
  </button>
</div>
```

Notes:
- Use `aria-controls` on the trigger when possible.
- Keep `data-reveal` and `data-close` intact for Foundation JS.
- Add `data-animation-in/out` for Motion UI.

## Tabs

```html
<ul class="tabs" data-tabs id="staff-tabs">
  <li class="tabs-title is-active"><a href="#scan" aria-selected="true">Scan</a></li>
  <li class="tabs-title"><a href="#history">History</a></li>
</ul>

<div class="tabs-content" data-tabs-content="staff-tabs">
  <div class="tabs-panel is-active" id="scan" aria-labelledby="scan-tab">
    <!-- scan content -->
  </div>
  <div class="tabs-panel" id="history" aria-labelledby="history-tab">
    <!-- history content -->
  </div>
</div>
```

Notes:
- Keep `data-tabs` and `data-tabs-content` linked by ID.
- If you add explicit IDs for anchors, ensure `aria-labelledby` points to them.

## Card Grid (Admin Dashboard)

```html
<div class="grid-x grid-margin-x">
  <div class="cell small-12 medium-6 large-4">
    <div class="card">
      <div class="card-section">
        <h3 class="h5">Today</h3>
        <p class="stat">128 scans</p>
      </div>
    </div>
  </div>
  <div class="cell small-12 medium-6 large-4">
    <div class="card">
      <div class="card-section">
        <h3 class="h5">This Week</h3>
        <p class="stat">842 scans</p>
      </div>
    </div>
  </div>
</div>
```

## Motion UI

Common animation strings:
- `fade-in`, `fade-out`
- `slide-in-up`, `slide-out-down`
- `scale-in-up`, `scale-out-down`

Use with `data-animation-in` and `data-animation-out` or `data-animate` on supported components.
