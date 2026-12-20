<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up(): void {
  if (!Schema::hasTable('holidays')) {
   Schema::create('holidays', function (Blueprint $table) {
    $table->id(); $table->unsignedBigInteger('institute_id')->default(1);
    $table->date('date'); $table->string('title'); $table->timestamps();
   });
  }
  $fixed=[['2026-02-05','Kashmir Day'],['2026-03-23','Pakistan Day'],['2026-05-01','Labour Day'],['2026-08-14','Independence Day'],['2026-11-09','Iqbal Day'],['2026-12-25','Quaid Day / Christmas'],['2027-02-05','Kashmir Day'],['2027-03-23','Pakistan Day'],['2027-05-01','Labour Day'],['2027-08-14','Independence Day'],['2027-11-09','Iqbal Day'],['2027-12-25','Quaid Day / Christmas']];
  foreach($fixed as [$d,$t]){ DB::table('holidays')->updateOrInsert(['institute_id'=>1,'date'=>$d],['title'=>$t,'created_at'=>now(),'updated_at'=>now()]); }
 }
 public function down(): void { Schema::dropIfExists('holidays'); }
};
