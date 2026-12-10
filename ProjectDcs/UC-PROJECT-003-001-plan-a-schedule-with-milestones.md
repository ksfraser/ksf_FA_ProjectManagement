# UC-PROJECT-003-001 — Plan a schedule with milestones and dependencies

@BABOK Related: UC-PROJECT-003-001, BR-PROJECT-003, FR-PROJECT-003-001, FR-PROJECT-003-002-001

Status: Draft — design only
Module: ksf_FA_ProjectManagement

## Summary
A planner adds milestones, typed dependencies, lag and date constraints, then
generates a CPM schedule that shows ES/EF/LS/LF, slack and the critical path.

## Actors
- Project planner / manager

## Preconditions
- Tasks exist with durations; the CPM engine is available.

## Main flow
1. Flag milestone tasks and set target dates (FR-PROJECT-003-001).
2. Add FS/SS/FF/SF dependencies with optional lag.
3. Set per-task date constraints where needed.
4. Run the CPM pass; critical path and slack are surfaced.
5. Invalid dependencies (cycles/self-refs) are rejected
   (FR-PROJECT-003-002-001).

## Alternate flows
- **5a. Cycle:** no write; the UI shows the cycle path.
- **3a. Constraint conflict:** the pinned date overrides natural ES/EF and slack is
  recomputed.

## Postconditions
- Persisted start/end dates reflect the constraint-aware CPM result.

## Acceptance
- Milestones, dependencies and cycle rejection per UAT-PROJECT-003; engine passes
  per UT-PROJECT-003-001-001.

## Relationships

**Parent:** `ksf_FA_ProjectManagement/ProjectDcs/BR/BR-PROJECT-003-scheduling-milestones-dependencies.md`
**Children:** _none_
**Requirements covered:** BR-PROJECT-003, FR-PROJECT-003-001, FR-PROJECT-003-002-001
**Tests:** UAT-PROJECT-003, UT-PROJECT-003-001-001
