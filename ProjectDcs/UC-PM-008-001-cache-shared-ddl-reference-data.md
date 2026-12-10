# UC-PM-008-001 — Serve shared DDL reference data from a cross-module cache

@BABOK Related: UC-PM-008-001, BR-006, FR-006-001, FR-006-002, FR-006-003, FR-006-004, FR-006-005, FR-006-006, FR-006-007

Status: Draft — design only
Module: ksf_FA_ProjectManagement

## Summary
The module that owns a reference entity (e.g. HRM departments, CRM territories)
exposes its dropdown list through a cached, hook-based contract so other modules
reuse it without direct DB access.

## Actors
- Owning module (cache owner)
- Consuming module (requests options via hook)
- User selecting an option on a form

## Preconditions
- The owning module has registered its DDL provider hook.

## Main flow
1. A consumer requests options for an entity through the documented hook
   (FR-006-005).
2. The owner returns a cached three-layer representation: entities, serializable
   `HtmlOption` set, rendered HTML (FR-006-001/002).
3. The consumer renders the HTML, applying the caller's selected value at render
   time (FR-006-006).
4. On create/update/delete of the entity the owner invalidates the cache
   (FR-006-004).

## Alternate flows
- **2a. Cache miss:** the owner reads the DB once and serializes the option set
  for portability across session/requests (FR-006-003).
- **2b. Field metadata requested:** the response follows the hybrid metadata
  structure (FR-006-007).

## Postconditions
- One DB read per entity per invalidation cycle; selection state never stored in
  the cache.

## Acceptance
- Consumers get identical options regardless of selection; invalidation is
  observable in UAT-PM-008.

## Relationships

**Parent:** `ksf_FA_ProjectManagement/ProjectDcs/BR-006_cross-module-ddl-caching.md`
**Children:** _none_
**Requirements covered:** BR-006, FR-006-001, FR-006-002, FR-006-003, FR-006-004, FR-006-005, FR-006-006, FR-006-007
**Tests:** UAT-PM-008
