# Test Plan: SeatSpark release 1.0 (DRAFT)

> Started by the previous QA engineer, who left mid-project. Sections marked
> **TODO** are yours to complete. ISTQB® CTFL v4.0 terminology is used throughout.

## 1. Scope
**In scope:** registration, login/lockout, event listing & search, booking &
pricing, order lifecycle, accessibility of forms, basic security (OWASP Top 10
smoke checks).

**Out of scope:** payment gateway (stubbed: "Pay now" simply marks an order paid),
email delivery, load testing.

## 2. Test basis
* `SPEC.md` (SS-SRS-001 v1.3): REQ-01 … REQ-19
* Running application (`php -S 127.0.0.1:8000 router.php`)
* Unit test suite `tests/unit.php` (dev-owned)

## 3. Approach
| Test level | Owner | Status |
|---|---|---|
| Component (unit) | Dev | Done: 20/20 passing |
| Component integration | Dev | Not planned |
| System (black-box, this plan) | QA | **In progress** |
| Acceptance (UAT) | Product | After QA exit |

Techniques to apply (map each to REQs in §5):
* Equivalence partitioning & boundary value analysis (2-value and 3-value)
* Decision table testing
* State transition testing (aim for **0-switch / valid-transition coverage** and invalid-transition tests)
* Error guessing & exploratory testing (time-boxed charters)
* Checklist-based: WCAG 2.1 AA forms checklist, OWASP smoke list
* Static testing: review of `SPEC.md` **before** dynamic testing

## 4. Risks (product)
| ID | Risk | Likelihood | Impact | Level |
|---|---|---|---|---|
| R1 | Customer is charged the wrong price | Medium | High | **TODO** |
| R2 | Event is oversold | Medium | High | **TODO** |
| R3 | One customer sees another's data | **TODO** | **TODO** | **TODO** |
| R4 | **TODO**: add at least two more | | | |

## 5. Traceability matrix
| REQ | Technique | Test cases | Result |
|---|---|---|---|
| REQ-02 | BVA | TC-03, TC-04 | Pass |
| REQ-10 | BVA | TC-08 | Pass |
| REQ-12 | Decision table | TC-10 | Pass |
| … | **TODO**: complete for every REQ | | |

## 6. Entry / exit criteria
* **Entry:** build deployed locally, seed data loaded (`php tools/reset.php`). (met)
* **Exit:** **TODO**: define measurable exit criteria (coverage, open defects by severity …)

## 7. Environment & test data
* PHP 8.2+, any modern browser, DevTools enabled
* Accounts: `alice@example.com` (member) / `bob@example.com` (non-member), password `Password123`
* Reset between runs: `php tools/reset.php`
