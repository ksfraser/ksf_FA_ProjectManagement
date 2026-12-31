# UAT-PM-008 — Shared DDL reference-data cache

@BABOK Related: UC-PM-008-001, BR-006, FR-006-001, FR-006-002, FR-006-003, FR-006-004, FR-006-005, FR-006-006, FR-006-007

| | |
|---|---|
| ID | UAT-PM-008 |
| Status | Draft — not executed |
| Module | ksf_FA_ProjectManagement |
| Environment | FA 2.4.19 + ksf_FA_ProjectManagement, MySQL |

## Use Cases

- `ksf_FA_ProjectManagement/ProjectDcs/UC-PM-008-001-cache-shared-ddl-reference-data.md`

## Test Cases

### UAT-PM-008-001-three-layer-cache

**Given** two modules request the same department list on one page,
**When** the second module asks the owner via hook,
**Then** the cached options are reused with one DB read (FR-006-001/002).

### UAT-PM-008-002-portable-blob

**Given** a serialized HtmlOption set,
**When** it is stored in the session and re-rendered by another module,
**Then** selection state is applied at render time only (FR-006-003/006).

### UAT-PM-008-003-invalidation-on-save

**Given** a department is renamed,
**When** it is saved,
**Then** the owner invalidates the cache entry and the next request recomputes (FR-006-004).

### UAT-PM-008-004-hook-contract-and-metadata

**Given** a module without direct DB access,
**When** it requests field metadata through the documented hook,
**Then** the response matches the contract and blank/mandatory rules apply (FR-006-005/007).

## Relationships

**Parent:** `ksf_FA_ProjectManagement/ProjectDcs/UC-PM-008-001-cache-shared-ddl-reference-data.md`
**Requirements covered:** BR-006, FR-006-001, FR-006-002, FR-006-003, FR-006-004, FR-006-005, FR-006-006, FR-006-007
**Tests:** _none_
