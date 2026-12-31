# UC-PM-009-001 — Consolidate the PM app shell onto the shared front controller

@BABOK Related: UC-PM-009-001, BR-PM-010, FR-PM-010-001

Status: Draft — design only
Module: ksf_FA_ProjectManagement

## Summary
PM's six tab controllers and `PmAppShell` are routed through the shared
`AbstractFrontController` so contributed tabs and their security areas cannot be
bypassed by a hand-rolled `index.php` preamble.

## Actors
- PM user
- Tab-contributing module

## Preconditions
- `PmAppShell` registers tabs and fires `pm_register_tabs`.

## Main flow
1. Every PM request enters `AbstractFrontController::run()`.
2. The controller resolves the tab, sets `$page_security` before `session.inc`,
   boots the session, fires `pm_register_tabs`, then re-resolves the tab.
3. `enforceSecurity()` (final) checks the resolved tab's own security area.
4. The tab controller renders.

## Alternate flows
- **2a. Contributed tab:** the post-hook re-resolution makes it reachable and its
  own security area is enforced.
- **3a. Restricted tab:** access is denied before any controller render.

## Postconditions
- No PM path renders without the final security check; the dashboard remains the
  default tab.

## Acceptance
- Contributed and built-in tabs behave per UAT-PM-009; the hand-rolled preamble
  is gone.

## Relationships

**Parent:** `ksf_FA_ProjectManagement/ProjectDcs/BR/BR-PM-010-front-controller-and-tab-surface.md`
**Children:** _none_
**Requirements covered:** BR-PM-010, FR-PM-010-001
**Tests:** UAT-PM-009
