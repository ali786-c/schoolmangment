# Fee redesign — what was hidden, and how to bring it back

> **ZedgeHost School ERP** · Developed by **ZedgeHost**
> This guide is maintained by ZedgeHost. If you change a hidden entry,
> update this file in the same commit.

This file explains the new fee system and lists **every menu entry that was
hidden**. Nothing was deleted. All old routes still work if you type the URL.

Last updated: 2026-12-15

---

## 1. What the new system is

Four screens replace eight old ones.

| Screen | URL | What it does |
|---|---|---|
| Fee Setup | `/fee-setup` | Fee items, class plans, student waivers |
| Fee Invoices | `/fee-invoices` | Bills, month filter, "Generate now", print |
| Collect Payment | `/fee-collect` | Search a student, tick bills, take money, print receipt |
| Fee Reports | `/fee-reports` | Total due, month-wise billing, month-wise collection |

### Order of work

1. **Fee Setup → 1. Fee Items** — make the charge. Choose `Monthly` or
   `One time`. Set the amount, the due day (e.g. 10), and the fine.
2. **Fee Setup → 2. Class Plans** — pick a class, then press **Set amounts**
   and fill the amount for each item. Leave an amount empty to skip that item.
3. **Fee Setup → 3. Student Waivers** — optional discount, for one item or for
   all items, as an amount or a percent.
4. **Fee Invoices → Generate now** — pick the month and class, press the
   button. Each student gets one bill for that month.
5. **Collect Payment** — choose class and section, open a student, tick the
   bills, enter the amount, save. The receipt is ready to print.

### Automatic billing

`php artisan fee:generate-invoices` creates the bills. It is also scheduled to
run on the **1st of every month at 00:30** (`app/Console/Kernel.php`).

It is safe to run twice: a student who already has a bill for that month is
skipped, never duplicated.

Options:

```bash
php artisan fee:generate-invoices                          # this month
php artisan fee:generate-invoices --month=2027-01          # a chosen month
php artisan fee:generate-invoices --class=5                # one class only
php artisan fee:generate-invoices --one-time               # include one-time items
```

The scheduler needs cron on the server:

```
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

Without cron, press **Generate now** on the Fee Invoices screen each month.

### Where the numbers come from

- Each month is its own fee item, so each month can have a different amount.
- The fine is a flat amount. It is stored on the bill line once the due date
  has passed, so an old bill never changes.
- A payment is stored with a receipt number. Every rupee/dollar is written to
  `student_payment_allocations`, so the receipt shows which month was paid.

### New tables (all new, no legacy table was touched)

`fee_items`, `fee_plans`, `fee_plan_items`, `fee_waivers`, `student_invoices`,
`student_invoice_items`, `student_payments`, `student_payment_allocations`.

Migration: `database/migrations/2026_12_14_000001_create_fee_billing_tables.php`

Roll back with:

```bash
php artisan migrate:rollback --step=1
```

Only the new tables are dropped. Legacy data is never dropped.

---

## 2. Hidden menu entries — Admin and Staff

File: `resources/views/layouts/menus/partials/fees_module.blade.php`

Each old entry is wrapped in a Blade comment and marked `HIDDEN:`. The routes
are unchanged.

| Hidden entry | URL still works | Re-enable |
|---|---|---|
| Fees StartUp | `/fee-head` | Remove the `{{-- HIDDEN: Fees StartUp` … `--}}` markers |
| Fees Mapping | `/fees-mapping` | Remove the `{{-- HIDDEN: Fees Mapping` … `--}}` markers |
| Amount Config | `/amount-config` | Remove the `{{-- HIDDEN: Amount Config` … `--}}` markers |
| Date Config | `/date-config` | Remove the `{{-- HIDDEN: Date Config` … `--}}` markers |
| Fine Waiver | `/attendance-waiver` | Remove the `{{-- HIDDEN: Fine Waiver` … `--}}` markers |
| Waiver | `/waivers` | Remove the `{{-- HIDDEN: Waiver` … `--}}` markers |
| Waiver Config | `/waiver-config` | Remove the `{{-- HIDDEN: Waiver Config` … `--}}` markers |
| Smart Collection | `/quick-collection` | Remove the `{{-- HIDDEN: Smart Collection` … `--}}` markers |
| Paid Info | `/payment-fee-info` | Remove the `{{-- HIDDEN: Paid Info` … `--}}` markers |
| Unpaid Info | `/unpaid-info` | Remove the `{{-- HIDDEN: Unpaid Info` … `--}}` markers |

**How to re-enable one entry:** open the file, delete the `{{-- HIDDEN: ...`
line and the closing `--}}` line around that block. The `@if` and the `<a>`
inside are already written correctly.

**To hide it again:** put the comment markers back around the same block.

---

## 3. Hidden menu entries — Student panel

File: `resources/views/layouts/menus/student_sidebar.blade.php`

Inside the **My Invoice** accordion.

| Hidden entry | URL still works | Re-enable |
|---|---|---|
| Unpaid Invoice | `/student/unpaid-info` | Remove the `{{-- HIDDEN on purpose` … `--}}` markers |
| Paid Invoice | `/student/payment-fee-info` | Same comment block |

New entry shown instead: **My Fee Invoices** → `/student/invoices`.

The student sees:

- every bill, with month, due date, total, paid, due and a status badge
- the full invoice page with the school header, item table and totals
- **Print / Save PDF** button

The old pages still work and still read the old `student_collections` table, so
old receipts stay visible.

---

## 4. Hidden menu entries — Parent panel

File: `resources/views/layouts/menus/parent_sidebar.blade.php`

Inside **Fees**.

| Hidden entry | File and marker | URL still works | Re-enable |
|---|---|---|---|
| Unpaid Invoice | menu: `parent_sidebar.blade.php`, `{{-- HIDDEN on purpose` … `--}}` | `/parent/fees/unpaid` | Remove the comment markers |
| Payment History | menu: same comment block | `/parent/fees/history` | Same comment block |
| Attendance Fine | menu: same comment block | `/parent/fees/attendance-fine` | Same comment block |
| Unpaid Fees (dashboard quick link) | `Modules/ParentModule/resources/views/dashboard.blade.php`, line in the `$links` array marked `// HIDDEN (legacy fee page, route still works):` | `/parent/fees/unpaid` | Uncomment that array line and remove the `parent.fees.invoices` line above it |

New entry shown instead: **Fee Invoices** → `/parent/fees/invoices`. The parent dashboard
quick link was changed the same way: **Fee Invoices** replaces **Unpaid Fees**.

The parent always sees only the active child. The child id is resolved with
`get_authenticated_parent_student_id()`, so changing the id in the URL cannot
open another family's invoice.

---

## 5. Teacher panel and Staff panel

No fee menu entries exist in the teacher sidebar, so nothing had to be hidden
there.

Staff users use the admin sidebar (`resources/views/layouts/menus/sidebar.blade.php`),
which includes the same `fees_module` partial. The hiding described in section 2
therefore applies to them too.

---

## 6. Permissions used by the new menu

The new entries reuse the existing fee permissions, so no new role setup is
needed:

| New menu entry | Existing permission |
|---|---|
| Fee Setup | `fees_management_startup` |
| Fee Invoices | `fees_management_paid_info` or `fees_management_unpaid_info` or `fees_management_startup` |
| Collect Payment | `fees_management_smart_collection` |
| Fee Reports | `fees_management_paid_info` or `fees_management_unpaid_info` |

If a role cannot see a new entry, grant the permission above in
**Role & Permission**.

---

## 7. If something looks wrong

| Symptom | Cause | Fix |
|---|---|---|
| No bill after Generate now | No active class plan | Fee Setup → Class Plans → Set amounts |
| Bill amount is 0 | Plan amount left empty | Fill the amount for that item |
| Student missing from bills | Student is inactive, or class/section does not match the plan | Check the student session |
| Fine not added | Item fine rule is `No fine`, or due date has not passed | Change the fine rule, or wait for the due date |
| Menu entry missing | Role lacks the permission | Grant the permission in section 6 |
| Bill page blank | The `finance` module view cache is old | `php artisan view:clear` |

---

## 8. Old data

Old receipts in `student_collections` are **not** copied into the new tables.
They remain readable in the old screens (URLs above) and in the old reports.

If you later want the old receipts inside the new invoice list, that is a
separate one-time import. It was deliberately left out so that no historical
number is ever rewritten.

---

## 9. Mobile app (API) fee endpoints

These four endpoints now read the new invoice tables. They no longer read
`fees`, `fee_sub_heads` or `student_collections`.

| Endpoint | File | Method |
|---|---|---|
| `GET /api/student/unpaid-info` | `Modules/Student/app/Http/Controllers/API/StudentDashboardController.php` | `getUnpaidFeeInfoStudent` |
| `GET /api/student/payment-fee-info` | same file | `getPaymentInfoStudent` |
| `GET /api/parent/my-children/unpaid-info` | `Modules/ParentModule/app/Http/Controllers/API/ParentModuleController.php` | `getUnpaidFeeInfoStudent` |
| `GET /api/parent/my-children/payment-fee-info` | same file | `getPaymentInfoStudent` |

The mapping lives in `Modules/Finance/app/Services/PortalFeePresenter.php`.
Per bill it builds:

- `feeHeads` / `fee_heads` — old keys, one entry per bill. Each entry holds the
  period name, `invoice_no`, the due date, and the bill lines as sub heads.
  This keeps older app builds working.
- `invoices` — new key, the full bill: number, period, issue date, due date,
  status, subtotal, waiver, fine, total, paid, due, and the lines.
- `payment_history` / `collection_history` — receipts from `student_payments`
  with their allocations.

`total_paid_amount` and `total_due_amount` now count the new tables.
Cancelled bills are left out of every response.

To change the pay load shape later, edit only `PortalFeePresenter`. No fee
controller needs to change.
