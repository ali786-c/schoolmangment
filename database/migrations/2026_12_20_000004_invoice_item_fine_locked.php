<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { if (!Schema::hasColumn('student_invoice_items','fine_locked')) Schema::table('student_invoice_items', fn(Blueprint $t)=>$t->boolean('fine_locked')->default(false)); }
 public function down(): void { if (Schema::hasColumn('student_invoice_items','fine_locked')) Schema::table('student_invoice_items', fn(Blueprint $t)=>$t->dropColumn('fine_locked')); }
};
