<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('currencies')) {
            return;
        }

        DB::table('currencies')->updateOrInsert(
            ['code' => 'PKR'],
            [
                'name' => 'Pakistani Rupee',
                'symbol' => 'Rs.',
                'country_code' => 'PK',
                'status' => 1,
                'updated_at' => now(),
            ]
        );
    }

    public function down(): void
    {
        if (Schema::hasTable('currencies')) {
            DB::table('currencies')->where('code', 'PKR')->delete();
        }
    }
};
