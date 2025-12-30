# WP Engine Gotchas Checklist

Use this checklist when shipping changes to WP Engine environments.

## Caching and Redirects

- Account for aggressive page cache; purge after redirect or routing changes.
- Prefer `wp_safe_redirect()` and document temporary redirects for removal.
- Avoid relying on `.htaccess` if the environment is Nginx-based.

## Environment Constraints

- Assume file system writes are restricted outside `wp-content`.
- Avoid plugins that conflict with managed hosting (caching, backups, or security suites).
- Use environment variables or WP Engine config instead of hardcoding secrets.

## Operational Notes

- Plan for staging and production differences (domains, CDN, caching behavior).
- Avoid long-running requests on page load; move to WP-CLI jobs.
