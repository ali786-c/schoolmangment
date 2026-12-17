<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Fresh handover: remove demo content, keep institute setup,
        // classes, sections, subjects, roles, settings and real pages.
        $deleteAll = ['events', 'notices', 'mobile_app_sections', 'our_histories',
            'fee_sub_heads', 'fee_heads', 'waivers'];
        foreach ($deleteAll as $table) {
            if (Schema::hasTable($table)) {
                $query = DB::table($table);
                if (Schema::hasColumn($table, 'institute_id')) {
                    $query->where('institute_id', 1);
                }
                $query->delete();
            }
        }

        if (Schema::hasTable('testimonials')) {
            DB::table('testimonials')
                ->where('institute_id', 1)
                ->where('name', 'not like', '%Azra%')
                ->delete();
        }

        if (Schema::hasTable('banners')) {
            // Keep only the installed hero banner.
            DB::table('banners')
                ->where('institute_id', 1)
                ->where(function ($q) {
                    $q->whereNull('image')->orWhere('image', 'not like', '%01-hero-banner%');
                })
                ->delete();
        }
    }

    public function down(): void
    {
        // Demo data removal is not reverted.
    }
};
