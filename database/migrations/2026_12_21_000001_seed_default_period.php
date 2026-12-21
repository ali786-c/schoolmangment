<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up(): void {
        if (!DB::table('periods')->where('id', 1)->exists()) {
            DB::table('periods')->insert(['id'=>1,'institute_id'=>1,'branch_id'=>1,'serial_no'=>1,'period'=>'Period 1','created_at'=>now(),'updated_at'=>now()]);
        }
    }
    public function down(): void {}
};
