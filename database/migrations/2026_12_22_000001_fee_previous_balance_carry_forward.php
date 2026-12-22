<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Partial fee carry-forward: when a new monthly invoice is generated, the
 * remaining balance of older unpaid/partial invoices is added to it as
 * "Previous Balance" lines (source_invoice_id points back to the old bill),
 * and the old bill is marked status=carried with carried_to_invoice_id set,
 * so its due is never counted twice.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('student_invoices')) {
            Schema::table('student_invoices', function (Blueprint $table) {
                if (! Schema::hasColumn('student_invoices', 'previous_balance_total')) {
                    $table->decimal('previous_balance_total', 12, 2)->default(0);
                }
                if (! Schema::hasColumn('student_invoices', 'carried_to_invoice_id')) {
                    $table->unsignedBigInteger('carried_to_invoice_id')->nullable()->index();
                }
            });
        }

        if (Schema::hasTable('student_invoice_items') && ! Schema::hasColumn('student_invoice_items', 'source_invoice_id')) {
            Schema::table('student_invoice_items', function (Blueprint $table) {
                $table->unsignedBigInteger('source_invoice_id')->nullable()->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('student_invoice_items') && Schema::hasColumn('student_invoice_items', 'source_invoice_id')) {
            Schema::table('student_invoice_items', function (Blueprint $table) {
                $table->dropColumn('source_invoice_id');
            });
        }

        if (Schema::hasTable('student_invoices')) {
            Schema::table('student_invoices', function (Blueprint $table) {
                foreach (['previous_balance_total', 'carried_to_invoice_id'] as $column) {
                    if (Schema::hasColumn('student_invoices', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
