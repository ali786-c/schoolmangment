<?php
namespace Modules\Academic\Http\Controllers\WEB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use RealRashid\SweetAlert\Facades\Alert;

class LoginManagerController extends Controller
{
    public function students(Request $r){ return $this->page('student',$r); }
    public function staff(Request $r){ return $this->page('staff',$r); }

    protected function rows(string $type, $classId=null){
        $inst=get_institute_id();
        if($type==='student'){
            $q=DB::table('students as s')->leftJoin('users as u','u.id','=','s.user_id')
              ->leftJoin('student_sessions as ss',function($j){$j->on('ss.student_id','=','s.id')->where('ss.session_id',get_option('academic_year'));})
              ->leftJoin('classes as c','c.id','=','ss.class_id')
              ->where('s.institute_id',$inst)
              ->select('s.id','s.user_id',DB::raw("TRIM(CONCAT(s.first_name,' ',COALESCE(s.last_name,''))) as name"),'c.class_name','ss.roll','u.phone as login','s.access_key as password','s.phone as record_phone','s.registration_no as login_id','u.username');
            if($classId) $q->where('ss.class_id',$classId);
            return $q->orderBy('c.class_name')->orderBy('ss.roll')->get();
        }
        $t=DB::table('teachers as s')->leftJoin('users as u','u.id','=','s.user_id')->where('s.institute_id',$inst)
            ->select('s.id','s.user_id','s.name',DB::raw("'Teacher' as class_name"),DB::raw('NULL as roll'),'u.phone as login','s.access_key as password','s.phone as record_phone',DB::raw("'teachers' as tbl"),DB::raw('u.phone as login_id'),DB::raw('u.username'));
        $st=DB::table('staffs as s')->leftJoin('users as u','u.id','=','s.user_id')->where('s.institute_id',$inst)
            ->select('s.id','s.user_id','s.name',DB::raw("'Staff' as class_name"),DB::raw('NULL as roll'),'u.phone as login','s.access_key as password','s.phone as record_phone',DB::raw("'staffs' as tbl"),DB::raw('u.phone as login_id'),DB::raw('u.username'));
        return $t->unionAll($st)->orderBy('name')->get();
    }

    protected function page(string $type, Request $r){
        $classes = $type==='student' ? DB::table('classes')->where('institute_id',get_institute_id())->orderBy('class_name')->get() : collect();
        return view('academic::logins.index',['type'=>$type,'title'=>$type==='student'?'Student Logins':'Staff Logins',
          'rows'=>$this->rows($type,$r->class_id),'classes'=>$classes,'classId'=>$r->class_id,
          'summary'=>session('login_import_summary')]);
    }

    public function export(Request $r,string $type){
        $rows=$this->rows($type,$r->class_id);
        $ss=new Spreadsheet(); $sh=$ss->getActiveSheet();
        $sh->fromArray([['Name','Class / Type','Roll','Login ID','Login Number','Password']],null,'A1');
        $i=2; foreach($rows as $row){ $sh->fromArray([[$row->name,$row->class_name,$row->roll,$row->login_id ?: $row->username,$row->login ?: $row->record_phone,$row->password]],null,'A'.$i++); }
        foreach(['A','B','C','D','E','F'] as $c) $sh->getColumnDimension($c)->setWidth(22);
        $file=$type.'-logins.xlsx'; $path=storage_path('app/'.$file);
        (new Xlsx($ss))->save($path);
        return response()->download($path,$file)->deleteFileAfterSend(true);
    }

    protected function setPassword($table,$id,$userId,$phone,$password){
        if($userId) DB::table('users')->where('id',$userId)->update(['phone'=>$phone,'password'=>Hash::make($password)]);
        DB::table($table)->where('id',$id)->update(['phone'=>$phone,'access_key'=>$password]);
    }

    public function updateOne(Request $r,string $type){
        $r->validate(['id'=>'required','login'=>'required','password'=>'required|min:4']);
        $table=$type==='student'?'students':($r->tbl==='teachers'?'teachers':'staffs');
        $rec=DB::table($table)->where('institute_id',get_institute_id())->where('id',$r->id)->first();
        if(!$rec){ Alert::error('Record not found.'); return back(); }
        $this->setPassword($table,$rec->id,$rec->user_id,trim($r->login),$r->password);
        Alert::toast('Login updated for '.$rec->name,'success'); return back();
    }

    public function setAll(Request $r,string $type){
        $r->validate(['password'=>'required|min:4']);
        $n=0;
        foreach($this->rows($type,$r->class_id) as $row){
            $table=$type==='student'?'students':$row->tbl;
            $this->setPassword($table,$row->id,$row->user_id,$row->login ?: $row->record_phone,$r->password); $n++;
        }
        Alert::toast($n.' logins updated with the default password.','success'); return back();
    }

    public function import(Request $r,string $type){
        $r->validate(['file'=>'required|mimes:xlsx,csv|max:5120']);
        $import=new class implements ToCollection,WithHeadingRow{ public $data=[]; public function collection($rows){ foreach($rows as $row) $this->data[]=$row->toArray(); } };
        try{ Excel::import($import,$r->file('file')); }catch(\Exception $e){ Alert::error('File could not be read. Use the exported Excel file.'); return back(); }
        $summary=['imported'=>0,'skipped'=>0,'failed'=>0,'details'=>[]];
        $all=$this->rows($type);
        foreach($import->data as $i=>$row){
            $row=array_change_key_case(array_filter($row,fn($v)=>$v!==null),CASE_LOWER);
            $login=trim((string)($row['login_number']??$row['login']??$row['phone']??$row['mobile']??$row['mobile_no']??''));
            $password=trim((string)($row['password']??''));
            $name=trim((string)($row['name']??''));
            if($login===''&&$password===''&&$name==='') continue;
            if($password===''){ $summary['failed']++; $summary['details'][]='Row '.($i+2).': password missing'; continue; }
            $match=$all->first(fn($x)=>($x->login && $x->login===$login)||($x->record_phone && $x->record_phone===$login)||($name!==''&&strcasecmp(trim($x->name),$name)===0));
            if(!$match){ $summary['skipped']++; $summary['details'][]='Row '.($i+2).': no matching '.($type==='student'?'student':'staff').' for '.($login?:$name); continue; }
            $table=$type==='student'?'students':$match->tbl;
            $this->setPassword($table,$match->id,$match->user_id,$login!==''?$login:($match->login?:$match->record_phone),$password);
            $summary['imported']++;
        }
        session()->flash('login_import_summary',$summary);
        Alert::toast('Imported '.$summary['imported'].', skipped '.$summary['skipped'].', failed '.$summary['failed'],$summary['failed']||$summary['skipped']?'warning':'success');
        return back();
    }
}
