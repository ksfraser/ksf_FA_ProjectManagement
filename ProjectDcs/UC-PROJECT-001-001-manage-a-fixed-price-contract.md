# UC-PROJECT-001-001 — Manage a fixed-price contract through its lifecycle

@BABOK Related: UC-PROJECT-001-001, BR-PROJECT-001, FR-PROJECT-001-001, FR-PROJECT-001-002, FR-PROJECT-001-003, FR-PROJECT-001-004, FR-PROJECT-001-005, FR-PROJECT-001-006

Status: Draft — design only
Module: ksf_FA_ProjectManagement

## Summary
A contract administrator creates a fixed-price contract, defines billing
milestones, tracks progress, approves change orders, bills achieved milestones
and watches actual cost against contract value.

## Actors
- Contract administrator
- Project manager
- Finance (billing/cost)

## Preconditions
- Customer exists; contract value and dates are known.

## Main flow
1. Create the contract header tied to a customer (FR-PROJECT-001-001).
2. Define milestones with % complete and payment amount (FR-PROJECT-001-002).
3. Record progress against milestones (FR-PROJECT-001-003).
4. Approve change orders that adjust scope/value (FR-PROJECT-001-004).
5. Generate an invoice from an achieved milestone (FR-PROJECT-001-005).
6. Compare actual cost to contract value (FR-PROJECT-001-006).

## Alternate flows
- **3a. Over-billing guard:** milestone cannot be billed above its amount.
- **4a. Change order rejected:** contract value is unchanged and the reason is
  logged.

## Postconditions
- Contract value, billed amount and cost-to-date are consistent and auditable.

## Acceptance
- Milestone billing and change orders behave per UAT-PROJECT-001; contract
  creation is unit-covered by UT-PROJECT-001-001-001.

## Relationships

**Parent:** `ksf_FA_ProjectManagement/ProjectDcs/BR/BR-PROJECT-001-fixed-price-contracts.md`
**Children:** _none_
**Requirements covered:** BR-PROJECT-001, FR-PROJECT-001-001, FR-PROJECT-001-002, FR-PROJECT-001-003, FR-PROJECT-001-004, FR-PROJECT-001-005, FR-PROJECT-001-006
**Tests:** UAT-PROJECT-001, UT-PROJECT-001-001-001
