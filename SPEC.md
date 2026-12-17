# SeatSpark: Software Requirements Specification

| Doc ID | SS-SRS-001 | Version | 1.3 (approved for release 1.0) |
|---|---|---|---|
| Owner | Product (N. Fernando) | Reviewers | Dev lead, QA lead |

SeatSpark is a small web shop for buying event tickets. Users register, log in,
browse events, book tickets and manage their orders.

> **Test oracle rule:** the numbered requirements (REQ-xx) are the test oracle.
> The FAQ and Glossary are informative only. If they contradict a REQ, that
> contradiction is itself a defect in this document.

---

## 1. Accounts

**REQ-01 Registration fields.** Registration collects full name (1–40 characters,
after trimming), email, age and password. New accounts are standard (non-member)
accounts.

**REQ-02 Age limit.** Users must be **16 to 120 years old, inclusive**. Any other
value, and any non-integer value, is rejected with a clear message.

**REQ-03 Email.** Any syntactically valid address is accepted, **including
plus-addressing** (for example `name+events@example.com`) and subdomains.
Email uniqueness is checked case-insensitively.

**REQ-04 Password.** Passwords are **8 to 64 characters**, inclusive. Any
character, including spaces, is allowed. No other composition rules apply.

**REQ-05 Anti-bot honeypot.** The registration form includes a field that is
hidden from people (and from assistive technology). If a submission fills that field,
the server must **not create the account**, but it must still show the normal success
message, so the bot gets no signal.

**REQ-06 Login error message.** A failed login always shows the same generic
message, `Invalid email or password.`, whether or not the email exists.

**REQ-07 Account lockout.** After **3 consecutive failed** login attempts for an
email, that email is locked for **5 minutes**. While it is locked, **every** attempt is
refused, even with the correct password. A successful login resets the counter.

## 2. Events

**REQ-08 Event listing.** The home page lists all events sorted by date
(soonest first). Sold-out events **remain listed**, are labelled `Sold out` and
cannot be booked.

**REQ-09 Search.** Search matches a **case-insensitive, partial** string against
the event **title or city**. Example: `colombo` finds every Colombo event.

## 3. Booking & pricing

**REQ-10 Quantity.** An order contains **1 to 6 tickets, inclusive**.

**REQ-11 No overbooking.** An order may not exceed the event's **remaining**
seats. Remaining seats are never shown as negative.

**REQ-12 Discounts.** Two discounts exist:

* **Member discount:** 10% for accounts flagged as members.
* **Promo code `SPARK20`:** 20%. Codes are **case-insensitive**. An unknown code is rejected.

Discounts **do not combine**. When both apply, only the **larger single discount** is used.

| Rule | R1 | R2 | R3 | R4 |
|---|---|---|---|---|
| Member? | N | Y | N | Y |
| Valid promo? | N | N | Y | Y |
| **Discount** | 0% | 10% | 20% | 20% |

**REQ-13 Service fee.** A flat **$1.50 per order** (not per ticket) is added after
the discount. The fee itself is never discounted.

**REQ-14 Rounding.** The discount amount is rounded **half-up to the nearest
cent**. All prices are shown in USD with two decimals.

## 4. Orders

**REQ-15 Order lifecycle.** New orders start as `Pending`. Allowed transitions:

```
Pending ──pay──▶ Paid ──check in──▶ Checked In   (final)
   │               │
 cancel          refund
   ▼               ▼
Cancelled       Refunded                          (both final)
```

Any transition not drawn above is invalid and must not be offered or accepted.

**REQ-16 Order privacy.** A user can only view and change **their own** orders.

**REQ-19 Seat release.** Cancelling or refunding an order returns its seats to the
event's remaining seats.

## 5. Quality requirements

**REQ-17 Output encoding.** All user-supplied text is HTML-encoded wherever it
is displayed, so markup or script in a name is shown as plain text.

**REQ-18 Accessibility.** The UI meets WCAG 2.1 AA. In particular, every form
control has a **programmatically associated label**.

---

## FAQ (informative)

**How many tickets can I buy?** Up to 8 tickets per order.

**Are promo codes case-sensitive?** Yes. Enter the code exactly as shown.

**How do I become a member?** Membership is offered to selected customers.

**I got locked out. What now?** Wait for the lockout period to end (see Glossary).

## Glossary (informative)

* **Lockout period:** 15 minutes after the last failed attempt.
* **Remaining seats:** capacity minus seats in non-cancelled, non-refunded orders.
