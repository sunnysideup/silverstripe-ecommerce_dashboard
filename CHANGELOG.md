# Changelog

## [Unreleased] — from b88fcc1 to 01b3f4e (2026-11-29)

### Added
- The dashboard now has its own access check: it is only viewable by users who can use the CMS and hold the `CMS_ACCESS_Dashboard` permission.
- The maximum number of orders the panels will loop over when calculating totals is now configurable (`max_orders_for_looping`, default 500) instead of being hard-coded.

### Changed
- Panels for order counts and incomplete payments now render their figures as tidy tables (with right-aligned numbers) instead of definition lists, and headings were bumped from h4 to h3.
- The "incomplete payments" panel's longest period is now labelled "Last few years" rather than "From the beginning of time".
- Submitted and archived order lists now use the Ecommerce module's shared submitted-order query and are sorted by most recent submission first.
- Open, submitted and archived order queries no longer do their own manual joins on order status logs; the list of excluded members (admins/assistants) is now provided by the Ecommerce module's role helper.
- The base dashboard's default view permission is switched off in config so that the Ecommerce dashboard's own permission check applies.
- Composer requirements for `sunnysideup/ecommerce`, `dashboard` and `dashboardmods` now point at `5.x-dev` rather than `*`, aligning the module with Silverstripe 5. Extra package keywords were added.
- Minor code tidying (simplified conditionals, import ordering).

### Removed
- The old `client/src/package-lock.json` contents were emptied, and several vulnerable front-end dependency bumps (lodash, cross-spawn, brace-expansion, tough-cookie/node-sass) were made along the way in the client build.

### Dependencies
- `sunnysideup/ecommerce`: `*` -> `5.x-dev`
- `sunnysideup/dashboard`: `*` -> `5.x-dev`
- `sunnysideup/dashboardmods`: `*` -> `5.x-dev`
- Front-end (client/src): lodash 4.17.21 -> 4.17.23, cross-spawn 7.0.3 -> 7.0.6, brace-expansion 1.1.11 -> 1.1.12. No major bumps.

### ⚠️ Review carefully
- Permissions: dashboard access now requires `CMS_ACCESS_Dashboard`; users who previously saw the dashboard without it will lose access.
- The dashboard now depends on `5.x-dev` branches (unstable) and on newer Ecommerce module APIs (`Order::get_datalist_of_orders_with_submit_record` with extra arguments, `EcommerceRole::get_excluded_members_array`); older Ecommerce versions will break.
- Order queries were rewritten (submitted/archived/open), so panel figures may differ from before; check them against real data.
- `client/src/package-lock.json` was emptied; regenerate it before building front-end assets.

To save time and speed up development, we do not maintain a change log.

Please see commit log on github for changes or contact Sunny Side Up for more information.
