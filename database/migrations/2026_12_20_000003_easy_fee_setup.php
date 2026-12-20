<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (!Schema::hasTable('easy_fee_setups')) {
   Schema::create('easy_fee_setups', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('institute_id')->default(1);
    $table->unsignedBigInteger('branch_id')->nullable();
    $table->unsignedBigInteger('class_id');
    $table->decimal('tuition_fee',12,2)->default(0);
    $table->decimal('admission_fee',12,2)->default(0);
    $table->decimal('annual_fee',12,2)->default(0);
    $table->decimal('transport_fee',12,2)->default(0);
    $table->decimal('madrasa_fee',12,2)->default(0);
    $table->decimal('academy_fee',12,2)->default(0);
    $table->timestamps();
    $table->unique(['institute_id','class_id'],'easy_fee_class_unique');
   });
  }
  Schema::table('students', function (Blueprint $table) {
   if (!Schema::hasColumn('students','is_orphan')) $table->boolean('is_orphan')->default(false);
   if (!Schema::hasColumn('students','is_disabled')) $table->boolean('is_disabled')->default(false);
  });
 }
 public function down(): void { Schema::dropIfExists('easy_fee_setups'); }
};
