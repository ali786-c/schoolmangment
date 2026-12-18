<?php
namespace Modules\Frontend\Http\Controllers\WEB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
class CareerController extends Controller
{
    public function page()
    {
        $institute = DB::table('institutes')->first();
        $settings = DB::table('settings')->where('institute_id', $institute->id ?? 1)->pluck('value','name')->toArray();
        return view('themes.theme-one.pages.careers', [
            'siteName' => $settings['site_name'] ?? ($institute->name ?? 'Al Islam Educational Complex'),
            'settings' => $settings,
        ]);
    }
    public function submit(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'phone' => 'required|string|max:30',
            'position' => 'nullable|string|max:150',
            'message' => 'nullable|string|max:3000',
            'cv' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);
        $path = $request->file('cv')->store('career-cvs', 'local');
        DB::table('career_applications')->insert([
            'institute_id' => 1,
            'name' => $data['name'], 'email' => $data['email'], 'phone' => $data['phone'],
            'position' => $data['position'] ?? null, 'message' => $data['message'] ?? null,
            'cv_path' => $path, 'cv_name' => $request->file('cv')->getClientOriginalName(),
            'created_at' => now(), 'updated_at' => now(),
        ]);
        return back()->with('success', 'Your application has been submitted successfully. We will contact you if you are shortlisted.');
    }
    public function index()
    {
        $applications = DB::table('career_applications')->orderByDesc('id')->get();
        return view('frontend::careers.index', compact('applications'));
    }
    public function downloadCv($id)
    {
        $app = DB::table('career_applications')->where('id', $id)->first();
        abort_if(! $app || ! $app->cv_path || ! Storage::disk('local')->exists($app->cv_path), 404);
        return Storage::disk('local')->download($app->cv_path, $app->cv_name ?: 'cv.pdf');
    }
    public function seen($id)
    {
        DB::table('career_applications')->where('id', $id)->update(['is_seen' => true]);
        return back()->with('success', 'Marked as seen.');
    }
}
