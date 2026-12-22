<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { if (!Schema::hasColumn('students','b_form_no')) Schema::table('students', fn(Blueprint $t)=>$t->string('b_form_no',30)->nullable()); }
 public function down(): void { if (Schema::hasColumn('students','b_form_no')) Schema::table('students', fn(Blueprint $t)=>$t->dropColumn('b_form_no')); }
};
