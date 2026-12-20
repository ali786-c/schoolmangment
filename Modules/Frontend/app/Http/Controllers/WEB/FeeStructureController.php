<?php
namespace Modules\Frontend\Http\Controllers\WEB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
class FeeStructureController extends Controller {
 public function index(){
  $fees = Schema::hasTable('fee_structures') ? DB::table('fee_structures')->where('institute_id',1)->orderBy('category')->orderBy('sort')->orderBy('id')->get() : collect();
  return view('frontend::fee-structure.index', compact('fees'));
 }
 public function store(Request $request){
  $data=$request->validate(['category'=>'required|in:School,Madrasa,Academy','class_name'=>'required|max:100','amount'=>'required|numeric|min:0','period'=>'required|in:Monthly,Yearly,Admission','note'=>'nullable|max:255','sort'=>'nullable|integer']);
  $data['institute_id']=1; $data['sort']=$data['sort']??0; $data['created_at']=now(); $data['updated_at']=now();
  DB::table('fee_structures')->insert($data);
  return back()->with('success','Fee add ho gayi.');
 }
 public function update(Request $request,$id){
  $data=$request->validate(['category'=>'required|in:School,Madrasa,Academy','class_name'=>'required|max:100','amount'=>'required|numeric|min:0','period'=>'required|in:Monthly,Yearly,Admission','note'=>'nullable|max:255','sort'=>'nullable|integer']);
  $data['updated_at']=now(); DB::table('fee_structures')->where('id',$id)->update($data);
  return back()->with('success','Fee update ho gayi.');
 }
 public function destroy($id){ DB::table('fee_structures')->where('id',$id)->delete(); return back()->with('success','Fee delete ho gayi.'); }
 public function publicPage(){
  $fees = Schema::hasTable('fee_structures') ? DB::table('fee_structures')->where('institute_id',1)->orderBy('sort')->orderBy('id')->get()->groupBy('category') : collect();
  return view('themes.theme-one.pages.fee_structure', compact('fees'));
 }
}
