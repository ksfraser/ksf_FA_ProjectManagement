# UC-PROJECT-004-001 — Attach documents to projects, tasks and milestones

@BABOK Related: UC-PROJECT-004-001, BR-PROJECT-004, FR-PROJECT-004-001

Status: Draft — design only
Module: ksf_FA_ProjectManagement

## Summary
A user attaches files to a project, task or milestone; the file is stored through
a pluggable backend (FA-native, CRM documents feed, or local) and recorded in the
PM registry.

## Actors
- Project manager / team member
- Storage backend (FA, CRM, local)

## Preconditions
- The entity exists; the selected backend is configured.

## Main flow
1. Upload a file for an entity; metadata is captured (type/id, name, mime, size,
   backend, path, uploader, date, description).
2. The service delegates to the backend: FA `0_attachments`, CRM document hook,
   or local disk.
3. A registry row and activity-log entry are written.
4. Delete removes both the backend file and the registry row.

## Alternate flows
- **2a. CRM backend unavailable:** the emitter is best-effort and does not break
  the upload.
- **4a. Backend delete fails:** the service returns false and logs the failure.

## Postconditions
- Documents are referenced once and visible wherever the backend exposes them.

## Acceptance
- FA/CRM/local backends and delete cascade per UAT-PROJECT-004 and
  UT-PROJECT-004-001-001.

## Relationships

**Parent:** `ksf_FA_ProjectManagement/ProjectDcs/BR/BR-PROJECT-004-documents-attachments.md`
**Children:** _none_
**Requirements covered:** BR-PROJECT-004, FR-PROJECT-004-001
**Tests:** UAT-PROJECT-004, UT-PROJECT-004-001-001
