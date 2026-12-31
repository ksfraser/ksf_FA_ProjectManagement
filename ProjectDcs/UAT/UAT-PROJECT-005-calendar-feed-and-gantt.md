# UAT-PROJECT-005 — Calendar feed and Gantt visualization

@BABOK Related: UC-PROJECT-005-001, BR-PROJECT-005, FR-PROJECT-005-001, FR-PROJECT-005-002

| | |
|---|---|
| ID | UAT-PROJECT-005 |
| Status | Draft — not executed |
| Module | ksf_FA_ProjectManagement |
| Environment | FA 2.4.19 + ksf_FA_ProjectManagement, MySQL |

## Use Cases

- `ksf_FA_ProjectManagement/ProjectDcs/UC-PROJECT-005-001-publish-dates-to-calendar-and-gantt.md`

## Test Cases

### UAT-PROJECT-005-001-calendar-entry-created

**Given** a project with task and milestone dates,
**When** the schedule is published,
**Then** `calendar_entry_create` fires and stakeholders see the entries in Calendar.

### UAT-PROJECT-005-002-calendar-update-delete

**Given** a previously published PM date,
**When** it changes or is removed,
**Then** the update/delete hooks fire and the Calendar entry follows.

### UAT-PROJECT-005-003-gantt-rolls-up-cpm

**Given** computed ES/EF/LS/LF rows,
**When** the Reports-tab Gantt renders,
**Then** bars, dependency arrows and milestone diamonds match the CPM output and critical tasks are highlighted.

## Relationships

**Parent:** `ksf_FA_ProjectManagement/ProjectDcs/UC-PROJECT-005-001-publish-dates-to-calendar-and-gantt.md`
**Requirements covered:** BR-PROJECT-005, FR-PROJECT-005-001, FR-PROJECT-005-002
**Tests:** _none_
