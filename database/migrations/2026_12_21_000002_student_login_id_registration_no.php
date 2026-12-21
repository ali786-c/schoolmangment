<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (!Schema::hasColumn('users', 'username')) {
            Schema::table('users', function ($table) { $table->string('username', 192)->nullable(); });
        }
        // Backfill: empty registration numbers get STU-xxxx, username = registration number.
        $students = DB::table('students')->whereNull('deleted_at')->orderBy('id')->get(['id','institute_id','user_id','registration_no']);
        $used = [];
        foreach ($students as $st) {
            $reg = trim((string) $st->registration_no);
            if ($reg === '' || isset($used[$st->institute_id.'|'.$reg])) {
                $i = 1;
                do { $reg = 'STU-'.str_pad((string) $i++, 4, '0', STR_PAD_LEFT); }
                while (isset($used[$st->institute_id.'|'.$reg]) || DB::table('students')->where('institute_id', $st->institute_id)->where('registration_no', $reg)->exists());
                DB::table('students')->where('id', $st->id)->update(['registration_no' => $reg]);
            }
            $used[$st->institute_id.'|'.$reg] = true;
            if ($st->user_id) {
                DB::table('users')->where('id', $st->user_id)->update(['username' => $reg]);
            }
        }
        // Unique login ID per institute (siblings share phone, not registration number).
        $dupes = DB::table('users')->whereNotNull('username')->where('username', '!=', '')
            ->select('institute_id', 'username')->groupBy('institute_id', 'username')->havingRaw('COUNT(*) > 1')->exists();
        $indexExists = collect(DB::select("SHOW INDEX FROM users WHERE Key_name = 'users_institute_username_unique'"))->isNotEmpty();
        if (!$dupes && !$indexExists) {
            Schema::table('users', function ($table) { $table->unique(['institute_id', 'username'], 'users_institute_username_unique'); });
        }
    }
    public function down(): void {}
};
