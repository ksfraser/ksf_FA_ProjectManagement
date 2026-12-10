# UAT-PROJECT-003 — Scheduling, milestones and dependencies

@BABOK Related: UC-PROJECT-003-001, BR-PROJECT-003, FR-PROJECT-003-001, FR-PROJECT-003-002-001

| | |
|---|---|
| ID | UAT-PROJECT-003 |
| Status | Draft — not executed |
| Module | ksf_FA_ProjectManagement |
| Environment | FA 2.4.19 + ksf_FA_ProjectManagement, MySQL |

## Use Cases

- `ksf_FA_ProjectManagement/ProjectDcs/UC-PROJECT-003-001-plan-a-schedule-with-milestones.md`

## Test Cases

### UAT-PROJECT-003-001-milestone-zero-duration

**Given** a task flagged as a milestone with a target date,
**When** the schedule is generated,
**Then** duration is 0 and ES equals EF at the anchor date.

### UAT-PROJECT-003-002-fs-dependency-and-lag

**Given** A→B with FS and +2d lag,
**When** the forward pass runs,
**Then** B starts two days after A finishes and the critical path is marked.

### UAT-PROJECT-003-003-cycle-rejected

**Given** a dependency that closes a cycle,
**When** it is saved,
**Then** the write is rejected with the cycle path and no schedule mutation.

### UAT-PROJECT-003-004-constraint-pins-date

**Given** a task with "start no earlier than" set,
**When** the schedule recomputes,
**Then** the pinned ES is honoured and slack is recalculated.

## Relationships

**Parent:** `ksf_FA_ProjectManagement/ProjectDcs/UC-PROJECT-003-001-plan-a-schedule-with-milestones.md`
**Requirements covered:** BR-PROJECT-003, FR-PROJECT-003-001, FR-PROJECT-003-002-001
**Tests:** _none_
