# UC-PROJECT-002-001 — Create and apply a project template

@BABOK Related: UC-PROJECT-002-001, BR-PROJECT-002, FR-PROJECT-002-001, FR-PROJECT-002-002

Status: Draft — design only
Module: ksf_FA_ProjectManagement

## Summary
An administrator maintains industry activity libraries as templates and a project
manager applies a template to pre-seed a new project's activities.

## Actors
- Administrator (template management)
- Project manager (apply template)

## Preconditions
- An activity library (e.g. software development stages) exists or is created.

## Main flow
1. Create or edit a template with staged activities (FR-PROJECT-002-001).
2. Apply the template to a project, copying activities and codes
   (FR-PROJECT-002-002).
3. The new project opens with the pre-seeded activity set.

## Alternate flows
- **2a. Duplicate apply:** apply is rejected or offers merge so activities are not
  duplicated.

## Postconditions
- Project activities are consistent with the template and consistently coded.

## Acceptance
- Template create/apply per UAT-PROJECT-002; no duplicate activities on re-apply.

## Relationships

**Parent:** `ksf_FA_ProjectManagement/ProjectDcs/BR/BR-PROJECT-002-project-templates.md`
**Children:** _none_
**Requirements covered:** BR-PROJECT-002, FR-PROJECT-002-001, FR-PROJECT-002-002
**Tests:** UAT-PROJECT-002
