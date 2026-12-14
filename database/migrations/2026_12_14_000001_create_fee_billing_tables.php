<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Fee billing tables (redesign, phase 0)
|--------------------------------------------------------------------------
|
| These tables are new. No legacy fee table (fee_heads, fee_sub_heads, fees,
| fee_maps, fee_date_configs, student_collections, ...) is altered or dropped,
| so the old screens and old receipts keep working exactly as before.
|
| The only link back to the legacy structure is the nullable fee_head_id on
| fee_items / student_invoice_items, used for accounting reports.
|
*/
return new class extends Migration
{
    public function up(): void
    {
        // What can be charged: a monthly fee, or a one-time fee.
        Schema::create('fee_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('institute_id')->nullable();
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->string('name');
            // monthly | one_time
            $table->string('type', 20)->default('monthly');
            $table->decimal('amount', 12, 2)->default(0);
            // Day of the month the bill becomes payable (1-31).
            $table->unsignedTinyInteger('due_day')->default(10);
            $table->decimal('fine_amount', 12, 2)->default(0);
            // none | flat
            $table->string('fine_type', 20)->default('flat');
            $table->unsignedBigInteger('fee_head_id')->nullable();
            $table->unsignedBigInteger('ledger_id')->nullable();
            $table->unsignedBigInteger('fund_id')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();

            $table->index(['institute_id', 'branch_id', 'status'], 'fee_items_tenant_status_idx');
        });

        // A class-wise fee structure for one academic session.
        Schema::create('fee_plans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('institute_id')->nullable();
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->string('name');
            $table->unsignedBigInteger('session_id');
            $table->unsignedBigInteger('class_id');
            $table->unsignedBigInteger('section_id')->nullable();
            $table->unsignedBigInteger('group_id')->nullable();
            $table->unsignedBigInteger('student_category_id')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();

            $table->index(['institute_id', 'branch_id', 'session_id', 'class_id'], 'fee_plans_lookup_idx');
        });

        // Which fee items a plan charges, and the amount for each.
        Schema::create('fee_plan_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('institute_id')->nullable();
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->unsignedBigInteger('fee_plan_id');
            $table->unsignedBigInteger('fee_item_id');
            $table->decimal('amount', 12, 2)->default(0);
            $table->boolean('is_optional')->default(false);
            $table->timestamps();

            $table->unique(['fee_plan_id', 'fee_item_id'], 'fee_plan_items_unique');
        });

        // A discount for one student, either for one fee item or for every item.
        Schema::create('fee_waivers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('institute_id')->nullable();
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('session_id')->nullable();
            $table->unsignedBigInteger('fee_item_id')->nullable();
            // amount | percent
            $table->string('type', 20)->default('amount');
            $table->decimal('value', 12, 2)->default(0);
            $table->string('reason')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();

            $table->index(['student_id', 'session_id'], 'fee_waivers_student_idx');
        });

        // The bill itself.
        Schema::create('student_invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('institute_id')->nullable();
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('session_id');
            $table->unsignedBigInteger('class_id')->nullable();
            $table->unsignedBigInteger('section_id')->nullable();
            $table->string('invoice_no', 60)->unique();
            // "2026-12" for a monthly bill, "one_time" for an occasional bill.
            $table->string('period', 20);
            $table->date('issue_date');
            $table->date('due_date')->nullable();
            // unpaid | partial | paid | cancelled
            $table->string('status', 20)->default('unpaid');
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('waiver_total', 12, 2)->default(0);
            $table->decimal('fine_total', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->decimal('paid_total', 12, 2)->default(0);
            $table->decimal('due_total', 12, 2)->default(0);
            $table->text('note')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'session_id', 'period'], 'student_invoices_period_unique');
            $table->index(['institute_id', 'branch_id', 'status'], 'student_invoices_tenant_status_idx');
            $table->index(['period', 'status'], 'student_invoices_period_status_idx');
        });

        // One line on a bill.
        Schema::create('student_invoice_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('institute_id')->nullable();
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->unsignedBigInteger('student_invoice_id');
            $table->unsignedBigInteger('fee_item_id')->nullable();
            $table->unsignedBigInteger('fee_head_id')->nullable();
            $table->string('name');
            $table->decimal('amount', 12, 2)->default(0);
            $table->decimal('waiver', 12, 2)->default(0);
            $table->decimal('fine', 12, 2)->default(0);
            $table->decimal('paid', 12, 2)->default(0);
            $table->decimal('due', 12, 2)->default(0);
            $table->timestamps();

            $table->index(['student_invoice_id'], 'student_invoice_items_invoice_idx');
        });

        // Money received. A receipt is separate from the bill.
        Schema::create('student_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('institute_id')->nullable();
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->unsignedBigInteger('student_id');
            $table->string('receipt_no', 60)->unique();
            $table->date('payment_date');
            $table->unsignedBigInteger('ledger_id')->nullable();
            $table->unsignedBigInteger('fund_id')->nullable();
            $table->decimal('amount', 12, 2)->default(0);
            $table->text('note')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index(['student_id', 'payment_date'], 'student_payments_student_idx');
        });

        // Which bill line a payment paid for.
        Schema::create('student_payment_allocations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('institute_id')->nullable();
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->unsignedBigInteger('student_payment_id');
            $table->unsignedBigInteger('student_invoice_id');
            $table->unsignedBigInteger('student_invoice_item_id')->nullable();
            $table->decimal('amount', 12, 2)->default(0);
            $table->timestamps();

            $table->index(['student_payment_id'], 'student_payment_alloc_payment_idx');
            $table->index(['student_invoice_id'], 'student_payment_alloc_invoice_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_payment_allocations');
        Schema::dropIfExists('student_payments');
        Schema::dropIfExists('student_invoice_items');
        Schema::dropIfExists('student_invoices');
        Schema::dropIfExists('fee_waivers');
        Schema::dropIfExists('fee_plan_items');
        Schema::dropIfExists('fee_plans');
        Schema::dropIfExists('fee_items');
    }
};
