# UAT-PM-009 — Front controller and tab surface

@BABOK Related: UC-PM-009-001, BR-PM-010, FR-PM-010-001

| | |
|---|---|
| ID | UAT-PM-009 |
| Status | Draft — not executed |
| Module | ksf_FA_ProjectManagement |
| Environment | FA 2.4.19 + ksf_FA_ProjectManagement, MySQL |

## Use Cases

- `ksf_FA_ProjectManagement/ProjectDcs/UC-PM-009-001-consolidate-pm-front-controller.md`

## Test Cases

### UAT-PM-009-001-contributed-tab-reachable

**Given** another module contributes a tab via `pm_register_tabs`,
**When** a user opens that tab,
**Then** the controller finalizes routing and enforces the tab's own security area.

### UAT-PM-009-002-security-before-boot

**Given** a request to a restricted tab,
**When** `run()` executes,
**Then** `$page_security` is resolved before session boot and re-checked after the hook.

### UAT-PM-009-003-default-dashboard

**Given** no `view` parameter,
**When** the PM entry point is hit,
**Then** the dashboard tab renders under the shared AbstractFrontController.

## Relationships

**Parent:** `ksf_FA_ProjectManagement/ProjectDcs/UC-PM-009-001-consolidate-pm-front-controller.md`
**Requirements covered:** BR-PM-010, FR-PM-010-001
**Tests:** _none_
