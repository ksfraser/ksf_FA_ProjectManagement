# UC-PM-006-001 — Schedule a project with CPM

@BABOK Related: UC-PM-006-001, BR-PM-006, FR-PM-006-001, FR-PM-006-002, FR-PM-006-003

Status: Approved — design only
Module: ksf_FA_ProjectManagement

## Summary

A project schedule is computed from tasks, durations, and precedence edges using
the Critical Path Method (CPM). Given a set of tasks with durations and
precedence edges (edge types FS/SS/FF/SF, optional integer lag), the engine
computes earliest/latest start/finish (ES/EF/LS/LF), total float (slack),
criticality, and the critical path — and returns `project_duration` and the
set of critical task IDs.

## Actors

- Project manager / scheduler
- System (automated recalculation on project change)

## Preconditions

- Tasks with durations and precedence edges exist (loaded from the project's
  task graph by the caller).
- The `ksfraser/ksf-project-management` package is installed.
- The module has injected a `DbConnectionInterface` transport
  (`FaDbAdapter` at FA runtime; `PdoDbAdapter` or stub in tests/CLI).

## Main flow

1. Scheduler (or user) triggers schedule calculation for a project.
2. `SchedulingService` loads tasks and precedence edges from the repository.
3. `CpmEngine::run()` computes ES/EF/LS/LF/slack/criticality for every task
   using the forward/backward CPM passes.
4. On success: `{ok, tasks, project_duration, critical}` is returned and each
   task's ES/EF/LS/LF/slack/critical is persisted.
5. On a precedence cycle: `{ok: false, cycle}` is returned and nothing is
   persisted.
6. On success, `pm_schedule_schedule_after` fires; after persistence,
   `pm_schedule_schedule_saved` fires.

## Alternate flows

- **2a. Precedence cycle detected**: `CpmEngine::run()` returns
  `{ok: false, cycle}` with the closed cycle path; no schedule is persisted.
- **2b. Empty task set**: returns `{ok: true, tasks: [], project_duration:
  0, critical: []}` — no-op, not an error.

## Postconditions

- Every task has ES/EF/LS/LF/slack/criticality computed and persisted.
- The project duration and critical path are persisted.

## Acceptance Criteria

- **UC-PM-006-001-001**: Forward pass computes ES/EF correctly for FS/SS/FF/SF
  chains with integer lag.
- **UC-PM-006-001-002**: Backward pass computes LS/LF/slack correctly.
- **UC-PM-006-001-003**: Critical path is correctly identified
  (`0 <= slack <= 0.5`); milestones have zero duration.
- **UC-PM-006-001-004**: Precedence cycles are detected and the cycle path is
  returned; no schedule is persisted.
- **UC-PM-006-001-005**: Self-dependencies are rejected (no cycle, `ok=false`).

## Relationships

**Parent:** `ksf_FA_ProjectManagement/ProjectDcs/BR-PM-006-standalone-cpm-package.md`
**Children:**
- `ksf_FA_ProjectManagement/ProjectDcs/FR-PM-006-001-cpme-engine-schedule.md`
- `ksf_FA_ProjectManagement/ProjectDcs/FR-PM-006-002-scheduler-persist-hook.md`
- `ksf_FA_ProjectManagement/ProjectDcs/FR-PM-006-003-dependency-cycle-guard.md`
**Requirements covered:** BR-PM-006, FR-PM-006-001, FR-PM-006-002, FR-PM-006-003
**Tests:** UAT-PM-006-cpm-ua, UT-PM-006-cpm-unit
