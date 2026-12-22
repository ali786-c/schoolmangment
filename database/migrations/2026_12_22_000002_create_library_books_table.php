<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('library_books')) {
            Schema::create('library_books', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('institute_id')->default(1)->index();
                $table->string('title');
                $table->string('author')->nullable();
                $table->string('category')->nullable()->index();
                $table->text('description')->nullable();
                $table->string('cover_path')->nullable();
                $table->string('pdf_path');
                $table->string('pdf_name')->nullable();
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
        }
    }
    public function down(): void { Schema::dropIfExists('library_books'); }
};
