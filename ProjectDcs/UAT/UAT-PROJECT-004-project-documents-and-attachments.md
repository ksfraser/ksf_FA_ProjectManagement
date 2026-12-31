# UAT-PROJECT-004 — Project documents and attachments

@BABOK Related: UC-PROJECT-004-001, BR-PROJECT-004, FR-PROJECT-004-001

| | |
|---|---|
| ID | UAT-PROJECT-004 |
| Status | Draft — not executed |
| Module | ksf_FA_ProjectManagement |
| Environment | FA 2.4.19 + ksf_FA_ProjectManagement, MySQL |

## Use Cases

- `ksf_FA_ProjectManagement/ProjectDcs/UC-PROJECT-004-001-attach-project-documents.md`

## Test Cases

### UAT-PROJECT-004-001-fa-native-attachment

**Given** a project, task or milestone,
**When** a file is uploaded through the FA backend,
**Then** it appears in `0_attachments` and the PM file registry with metadata.

### UAT-PROJECT-004-002-crm-documents-feed

**Given** the CRM backend is selected,
**When** a PM document is saved,
**Then** the document hook fires and no hard CRM dependency is required.

### UAT-PROJECT-004-003-delete-cascade

**Given** a stored PM attachment,
**When** it is deleted,
**Then** the backend file is removed and the registry row is cleared with an activity-log entry.

## Relationships

**Parent:** `ksf_FA_ProjectManagement/ProjectDcs/UC-PROJECT-004-001-attach-project-documents.md`
**Requirements covered:** BR-PROJECT-004, FR-PROJECT-004-001
**Tests:** _none_
