# UC-PROJECT-005-001 — Publish PM dates to Calendar and render the Gantt

@BABOK Related: UC-PROJECT-005-001, BR-PROJECT-005, FR-PROJECT-005-001, FR-PROJECT-005-002

Status: Draft — design only
Module: ksf_FA_ProjectManagement

## Summary
PM emits project, task, milestone and assignment dates as Calendar entries via
the shared hook protocol and renders a server-side Gantt from the CPM output.

## Actors
- Stakeholder (calendar viewer)
- Project manager (Gantt viewer)

## Preconditions
- A CPM schedule exists for the project.

## Main flow
1. `PmCalendarEmitter` builds entry payloads and fires
   `calendar_entry_create` for new dates (FR-PROJECT-005-001).
2. On date change or removal it fires `calendar_entry_update` /
   `calendar_entry_delete`.
3. `GanttTimelineService` + `GanttRenderer` lay out ES/EF/LS/LF into bars,
   dependency arrows and milestone diamonds (FR-PROJECT-005-002).
4. The Gantt renders in the Reports tab and prints.

## Alternate flows
- **1a. Calendar module absent:** the hook is a no-op; PM still renders the Gantt.
- **3a. Critical tasks:** zero-slack tasks are visually highlighted.

## Postconditions
- Calendar and Gantt dates agree because both consume the same CPM output.

## Acceptance
- Create/update/delete hooks and Gantt layout per UAT-PROJECT-005.

## Relationships

**Parent:** `ksf_FA_ProjectManagement/ProjectDcs/BR/BR-PROJECT-005-calendar-gantt-visualization.md`
**Children:** _none_
**Requirements covered:** BR-PROJECT-005, FR-PROJECT-005-001, FR-PROJECT-005-002
**Tests:** UAT-PROJECT-005
