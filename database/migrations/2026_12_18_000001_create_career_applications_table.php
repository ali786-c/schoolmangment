<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('career_applications')) {
            Schema::create('career_applications', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('institute_id')->nullable();
                $table->string('name');
                $table->string('email');
                $table->string('phone');
                $table->string('position')->nullable();
                $table->text('message')->nullable();
                $table->string('cv_path')->nullable();
                $table->string('cv_name')->nullable();
                $table->boolean('is_seen')->default(false);
                $table->timestamps();
            });
        }
    }
    public function down(): void { Schema::dropIfExists('career_applications'); }
};
