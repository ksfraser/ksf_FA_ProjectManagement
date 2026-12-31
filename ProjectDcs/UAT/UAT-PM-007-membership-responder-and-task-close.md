# UAT-PM-007 — Membership responder and task time-close

@BABOK Related: UC-PM-007-001, BR-007, FR-PM-007-001, FR-PM-007-002

| | |
|---|---|
| ID | UAT-PM-007 |
| Status | Draft — not executed |
| Module | ksf_FA_ProjectManagement |
| Environment | FA 2.4.19 + ksf_FA_ProjectManagement, MySQL |

## Use Cases

- `ksf_FA_ProjectManagement/ProjectDcs/UC-PM-007-001-pm-closes-task-meeting.md`

## Test Cases

### UAT-PM-007-001-members-auto-timed

**Given** a closed task meeting with 3 assignees and 2 contractors,
**When** the PM membership responder runs,
**Then** Timesheets pre-checks exactly the 3 assignee emails and no contractor.

### UAT-PM-007-002-mismatched-attendee-excluded

**Given** an attendee whose email is not in `users` or the assignment list,
**When** membership is resolved,
**Then** that attendee is unclassified and excluded, and task time still closes.

### UAT-PM-007-003-repeat-close-noop

**Given** a task whose time window is already sealed,
**When** the close event fires again,
**Then** the subscriber is a no-op (no duplicate writes, no exception).

## Relationships

**Parent:** `ksf_FA_ProjectManagement/ProjectDcs/UC-PM-007-001-pm-closes-task-meeting.md`
**Requirements covered:** BR-007, FR-PM-007-001, FR-PM-007-002
**Tests:** _none_
