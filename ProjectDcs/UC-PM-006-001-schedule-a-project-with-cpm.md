# UC-PM-006-001 — Schedule a project with the standalone CPM engine

@BABOK Related: UC-PM-006-001, BR-PM-006, FR-PM-006-001, FR-PM-006-002, FR-PM-006-003

Status: Draft — design only
Module: ksf_FA_ProjectManagement

## Summary
A project manager turns a task list with durations and typed dependencies into a
computed schedule using the pure CPM package, then persists the schedule through
the transport-agnostic service.

## Actors
- Project manager (schedule editing)
- Module/CLI/test host (consumes the package directly)

## Preconditions
- Tasks carry durations; milestones have duration 0.
- Dependencies are typed FS/SS/FF/SF with optional lag.

## Main flow
1. Host builds `TaskNode` / `DependencyEdge` values and calls `CpmEngine`.
2. Engine returns deterministic topological order, ES/EF/LS/LF, slack, critical
   path and project duration.
3. `SchedulingService` persists the scheduled rows through a host-provided
   transport (FR-PM-006-002).
4. Any cycle or self-reference is rejected with `ok=false` and the offending path
   (FR-PM-006-003).

## Alternate flows
- **2a. Constraint anchor present:** no-earlier/no-later dates pin ES/EF and the
  backward pass recomputes slack.
- **4a. Cycle detected:** no rows are persisted; the caller receives a clear
  message.

## Postconditions
- Schedule rows reflect the computed pass; the critical path is available to the
  UI, Calendar feed and Gantt.

## Acceptance
- Engine is FA-free and PHP 7.3-compatible; forward/backward passes match
  UAT-PM-006 and UT-PM-006.

## Relationships

**Parent:** `ksf_FA_ProjectManagement/ProjectDcs/003-Scheduling/BR-PM-006-standalone-cpm-package.md`
**Children:** _none_
**Requirements covered:** BR-PM-006, FR-PM-006-001, FR-PM-006-002, FR-PM-006-003
**Tests:** UAT-PM-006, UT-PM-006
