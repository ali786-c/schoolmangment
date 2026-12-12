<?php

/**
 * Seeds Al Islam Educational Complex details into the database.
 *
 * Run:  php scripts/seed_islam_campus.php
 *
 * It only updates rows for the active institute (branch 1) and is safe to re-run:
 * it updates existing values and inserts the rest. It never touches classes,
 * students, teachers or fees.
 *
 * Some fields do not exist in the current UI yet (they are extra settings rows),
 * so they are stored as regular settings entries.
 */

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$instituteId = (int) (DB::table('institutes')->where('status', 1)->orderBy('id')->value('id') ?: 1);
$branchId = (int) (DB::table('branches')->where('institute_id', $instituteId)->where('status', 1)->orderBy('id')->value('id') ?: 1);

echo "Institute: {$instituteId} / Branch: {$branchId}\n";

$now = now();
$updated = 0;
$inserted = 0;

$alwaysUpdate = ['school_name', 'site_title', 'footer_about', 'footer_about_short', 'copyright_text', 'phone', 'email', 'address'];

$settings = [
    // --- Identity -------------------------------------------------
    // (Update mode, enforced below: overwriting the demo school name would
    // lose the real one, so these keys are always written, never skipped.)

    'school_name' => 'Al Islam Educational Complex',
    'site_title' => 'Al Islam Educational Complex',
    'site_tagline' => 'Sharifabad, Islamabad',
    'institute_code' => 'AIE',
    'admission_no_prefix' => 'AIE',

    // --- Contact --------------------------------------------------
    'email' => 'alislameducationalcomplex@gmail.com',
    'phone' => '0512243513',
    'main_phone' => '03134072805',
    'organizer_phone' => '03134072805',
    'principal_phone' => '03325146697',
    'principal_name' => 'Miss Azra Israr Mughal (M.A Islamiyat)',
    'organizer_name' => 'Israr Mughal',
    'office_timing' => '8:00 AM – 2:00 PM',
    'address' => 'Main Road, Neelam Town, Sharifabad, Islamabad',

    // --- Website content -----------------------------------------
    'footer_about' =>
        'Al Islam Educational Complex is a community school in Sharifabad, Islamabad. ' .
        'We offer quality education from Play Group to Matric, combining strong academics, ' .
        'Islamic values and individual attention so every child leaves confident and disciplined.',
    'footer_about_short' =>
        'Community school in Sharifabad, Islamabad. Play Group to Matric, academics and character together.',
    'copywriting_note' => '',
    'copyright_text' => '&copy; '.date('Y').' Al Islam Educational Complex. All rights reserved.',
    'office_about' => '',
    'academic_office' => 'Office',
    'exam_office' => 'Exam Office',

    // --- Defaults for tabs / features ------------------------------
    'disabled_website' => 'no',
];

$existing = DB::table('settings')
    ->where('institute_id', $instituteId)
    ->where('branch_id', $branchId)
    ->pluck('value', 'name')
    ->all();

foreach ($settings as $name => $value) {
    // Skip fields that are already set (e.g. a real phone/email the user entered earlier)
    // so this script does not overwrite deliberately configured data.
    if (! in_array($name, $alwaysUpdate, true) && array_key_exists($name, $existing) && trim((string) $existing[$name]) !== '') {
        continue;
    }

    if ($existing[$name] ?? null) {
        $updated++;
        DB::table('settings')
            ->where('institute_id', $instituteId)
            ->where('branch_id', $branchId)
            ->where('name', $name)
            ->update(['value' => $value, 'updated_at' => $now]);
        continue;
    }

    $id = (string) ((int) DB::table('settings')->max('id') + 1);
    DB::table('settings')->insert([
        'id' => $id,
        'institute_id' => $instituteId,
        'branch_id' => $branchId,
        'name' => $name,
        'value' => (string) $value,
        'created_at' => $now,
        'updated_at' => $now,
    ]);
    $inserted++;
}

echo "Settings: {$inserted} inserted, {$updated} updated\n";

// --- About page -----------------------------------------------------
$about = DB::table('about_us')
    ->where('institute_id', $instituteId)
    ->first();

$aboutText = '<p>'.e('Al Islam Educational Complex is a community school in the heart of Sharifabad, Islamabad.').'</p>'
    .'<p>'.e('We care for children from Play Group through Matric, giving them a calm, disciplined and well-run campus where academic work and character building go together.').'</p>'
    .'<ul>'
    .'<li>'.e('Small class groups and qualified teachers who know every child.</li>')
    .'<li>'.e('Islamic values, discipline and a strong emphasis on honesty and hard work.</li>')
    .'<li>'.e('Regular communication with parents — written reports, meetings and quick phone contact.</li>')
    .'<li>'.e('Office hours '.e('8:00 AM – 2:00 PM'), false).' at '.e('Main Road, Neelam Town, Sharifabad, Islamabad', false).'.</li>'
    .'</ul>';

if ($about) {
    DB::table('about_us')
        ->where('id', $about->id)
        ->update(['title' => 'Welcome to Al Islam Educational Complex', 'description' => $aboutText, 'updated_at' => $now]);
    echo "About page: updated ({$about->id})\n";
} else {
    $nextId = (string) ((int) DB::table('about_us')->max('id') + 1);
    DB::table('about_us')->insert([
        'id' => $nextId,
        'institute_id' => $instituteId,
        'branch_id' => $branchId,
        'title' => 'Welcome to Al Islam Educational Complex',
        'description' => $aboutText,
        'image' => null,
        'status' => 1,
        'created_at' => $now,
        'updated_at' => $now,
    ]);
    echo "About page: created\n";
}

// --- Contact page form + header notices ------------------------------
$contact = DB::table('contacts')->where('institute_id', $instituteId)->orderBy('id')->first();
if ($contact) {
    DB::table('contacts')->where('id', $contact->id)->update([
        'name' => 'Al Islam Educational Complex',
        'phone' => '0512243513',
        'email' => 'alislameducationalcomplex@gmail.com',
        'updated_at' => $now,
    ]);
    echo "Contacts: updated\n";
} else {
    // $nextId already computed below
    $nextId = (string) ((int) DB::table('contacts')->max('id') + 1);
    DB::table('contacts')->insert([
        'id' => $nextId,
        'institute_id' => $instituteId,
        'branch_id' => $branchId,
        'name' => 'Al Islam Educational Complex',
        'phone' => '0512243513',
        'email' => 'alislameducationalcomplex@gmail.com',
        'message' => 'Contact form',
        'created_at' => $now,
        'updated_at' => $now,
    ]);
    echo "Contacts: created\n";
}

// --- Quick check: show what is now set -------------------------------
$set = DB::table('settings')->where('institute_id', $instituteId)
    ->whereIn('name', ['school_name', 'phone', 'email', 'address', 'principal_name'])
    ->pluck('value', 'name');

echo "\n--- Live settings (institute {$instituteId}) ---\n";
foreach (['school_name', 'site_title', 'phone', 'email', 'address', 'principal_name', 'office_timing', 'footer_about'] as $key) {
    $value = $set[$key] ?? '<not set>';
    echo str_pad($key, 20).': '.mb_substr((string) $value, 0, 110).PHP_EOL;
}
