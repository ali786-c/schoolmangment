<?php

namespace Modules\Frontend\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class HeroPeopleController extends Controller
{
    public function index()
    {
        $instituteId = get_institute_id();
        $photos = DB::table('settings')->where('institute_id', $instituteId)
            ->whereIn('name', ['principal_photo', 'organizer_photo'])
            ->pluck('value', 'name');

        return view('frontend::hero-people.index', compact('photos'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'principal_photo' => 'nullable|image|max:4096',
            'organizer_photo' => 'nullable|image|max:4096',
        ]);

        $instituteId = get_institute_id();
        foreach (['principal_photo', 'organizer_photo'] as $field) {
            if (! $request->hasFile($field)) {
                continue;
            }
            $path = $request->file($field)->store('hero-people', 'public');
            DB::table('settings')->updateOrInsert(
                ['institute_id' => $instituteId, 'name' => $field],
                ['value' => basename($path), 'updated_at' => now(), 'created_at' => now()]
            );
        }
        if (function_exists('clear_settings_map')) {
            clear_settings_map();
        }

        return back()->with('success', 'Hero photos updated successfully.');
    }
}
