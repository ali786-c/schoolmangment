<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { foreach(['admission_forms','students'] as $t){ if(Schema::hasTable($t)&&!Schema::hasColumn($t,'admission_date')) Schema::table($t,fn(Blueprint $x)=>$x->date('admission_date')->nullable()); } }
 public function down(): void { foreach(['admission_forms','students'] as $t){ if(Schema::hasColumn($t,'admission_date')) Schema::table($t,fn(Blueprint $x)=>$x->dropColumn('admission_date')); } }
};
