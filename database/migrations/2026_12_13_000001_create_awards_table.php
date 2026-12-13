<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('awards', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('institute_id')->nullable();
            $table->unsignedBigInteger('branch_id')->nullable();
            // student_of_month | student_of_year | teacher_of_month | teacher_of_year
            $table->string('category', 30);
            $table->string('name');
            $table->string('subtitle')->nullable();   // e.g. "Class 5 · A" or "English Teacher"
            $table->string('photo')->nullable();
            $table->text('description')->nullable();
            $table->string('period_label')->nullable(); // e.g. "November 2026" or "Session 2025-26"
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['institute_id', 'category', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('awards');
    }
};
