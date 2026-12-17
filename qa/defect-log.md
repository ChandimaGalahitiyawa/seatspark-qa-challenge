# Defect log

Two reports were filed before hand-over. Use them as reference points:
**DEF-001** shows what *not* to do (rewrite it properly as part of the challenge);
**DEF-002** is well written but was **rejected**. Understand why before you file
anything similar.

---

## DEF-001: booking broken!!!
**Reporter:** dev intern · **Severity:** Critical · **Priority:** ?

booking doesnt work sometimes, got an error. pls fix asap

---

## DEF-002: Service fee does not scale with number of tickets
| Field | Value |
|---|---|
| Reporter | R.K. (QA) |
| Build | 1.0-rc1, local |
| Environment | macOS 15, Chrome 131 |
| Violates | REQ-13 |
| Severity | Major |
| Priority | Medium |
| Status | **Rejected: works as designed** |

**Preconditions:** logged in as `bob@example.com`, seed data.

**Steps to reproduce**
1. Open *Tech Meetup*.
2. Enter quantity `1`, continue, and note the service fee.
3. Repeat with quantity `5`.

**Expected:** fee is multiplied by the number of tickets ($7.50 for 5).
**Actual:** fee is $1.50 in both cases.

**Evidence:** screenshots `def-002-a.png`, `def-002-b.png`.

> **Triage note (Product):** REQ-13 states the fee is flat *per order*. The
> tester's expected result came from experience with other ticket sites, not from
> the test basis. Rejected.
