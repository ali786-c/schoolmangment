<?php
namespace Modules\Academic\Http\Controllers\WEB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class HolidayController extends Controller {
 public function index(){ $holidays=DB::table('holidays')->where('institute_id',1)->orderBy('date')->get(); return view('academic::holidays.index',compact('holidays')); }
 public function store(Request $request){ $request->validate(['date'=>'required|date','title'=>'required|max:150']);
  DB::table('holidays')->updateOrInsert(['institute_id'=>1,'date'=>$request->date],['title'=>$request->title,'created_at'=>now(),'updated_at'=>now()]);
  return back()->with('success','Holiday added successfully.'); }
 public function bulk(Request $request){ $request->validate(['dates'=>'required|array','title'=>'required|max:150']);
  foreach($request->dates as $d){ DB::table('holidays')->updateOrInsert(['institute_id'=>1,'date'=>$d],['title'=>$request->title,'created_at'=>now(),'updated_at'=>now()]); }
  return response()->json(['message'=>count($request->dates).' holidays save ho gayin: '.$request->title]); }
 public function destroy($id){ DB::table('holidays')->where('id',$id)->delete(); return back()->with('success','Holiday deleted successfully.'); }
}
