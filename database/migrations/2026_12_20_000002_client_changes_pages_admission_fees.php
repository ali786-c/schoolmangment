<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (Schema::hasTable('admission_forms')) {
   Schema::table('admission_forms', function (Blueprint $table) {
    if (!Schema::hasColumn('admission_forms','guardian_occupation')) $table->string('guardian_occupation')->nullable();
    if (!Schema::hasColumn('admission_forms','guardian_monthly_income')) $table->decimal('guardian_monthly_income',12,2)->nullable();
    if (!Schema::hasColumn('admission_forms','is_orphan')) $table->boolean('is_orphan')->default(false);
    if (!Schema::hasColumn('admission_forms','is_disabled')) $table->boolean('is_disabled')->default(false);
   });
  }
  if (!Schema::hasTable('fee_structures')) {
   Schema::create('fee_structures', function (Blueprint $table) {
    $table->id(); $table->unsignedBigInteger('institute_id')->default(1);
    $table->string('category'); $table->string('class_name');
    $table->decimal('amount',12,2)->default(0); $table->string('period')->default('Monthly');
    $table->string('note')->nullable(); $table->integer('sort')->default(0); $table->timestamps();
   });
  }
  $contact='<p><b>Contact:</b> 0512243513, 03134072805<br><b>Address:</b> Main Road, Neelam Town, Sharifabad, Islamabad</p>';
  $pages=[
   ['Madrasa Jamia Amna','madrasa-details','<h2>Madrasa Jamia Amna</h2><p>Madrasa sirf larkiyon ke liye hai.</p><ul><li>Hifz</li><li>Nazra</li><li>Dars e Nizami</li></ul>'.$contact],
   ['English Medium School','school-details','<h2>English Medium School</h2><p>Play Group se SSC tak taleem di jati hai.</p><ul><li>Play Group to Class 5: co-education</li><li>Class 6 to 10th: Girls Only</li></ul>'.$contact],
   ['Computer Academy','academy-details','<h2>Computer Academy</h2><p>Basic Computer Courses karwaye jate hain.</p>'.$contact],
  ];
  foreach($pages as [$title,$slug,$content]){
   DB::table('pages')->updateOrInsert(
    ['institute_id'=>1,'slug'=>$slug],
    ['branch_id'=>1,'title'=>$title,'type'=>null,'content'=>$content,'author_id'=>1,'created_at'=>now(),'updated_at'=>now(),'deleted_at'=>null]
   );
  }
 }
 public function down(): void { Schema::dropIfExists('fee_structures'); }
};
