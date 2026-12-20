@extends('layouts.backend')
@section('page_title_breadcrumb') Holidays Calendar @endsection
@section('content')
<div class="card p-4">
<h3>Holidays Calendar</h3>
<p>Date par click kar ke select karo. <b>Shift + click</b> se ek sath kai din select honge, <b>Ctrl + click</b> se alag alag dates. Phir holiday ka naam likh kar Save kar do. Sunday har haftay khud Holiday hai.</p>
<div class="d-flex align-items-center gap-2 mb-3">
<button type="button" class="btn btn-light" id="prevMonth">&larr;</button>
<h4 id="monthTitle" class="m-0 flex-grow-1 text-center"></h4>
<button type="button" class="btn btn-light" id="nextMonth">&rarr;</button>
</div>
<div id="calendar" style="display:grid;grid-template-columns:repeat(7,1fr);gap:6px"></div>
<div class="row g-2 mt-3">
<div class="col-md-8"><input type="text" id="holidayTitle" class="form-control" placeholder="Holiday name, masalan Eid ul Fitr / Winter Vacation"></div>
<div class="col-md-4"><button type="button" id="saveSelected" class="btn btn-primary w-100">Save Selected Holidays (<span id="selCount">0</span>)</button></div>
</div>
<div id="saveMsg" class="mt-2"></div>
<hr>
<h5>Saved Holidays</h5>
<table class="table"><thead><tr><th>Date</th><th>Day</th><th>Holiday</th><th></th></tr></thead><tbody>
@foreach($holidays as $h)
<tr><td>{{ \Carbon\Carbon::parse($h->date)->format('d M Y') }}</td><td>{{ \Carbon\Carbon::parse($h->date)->format('l') }}</td><td>{{ $h->title }}</td>
<td><form method="post" action="{{ route('holidays.destroy',$h->id) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></td></tr>
@endforeach
</tbody></table>
</div>
<script>
var existing = @json($holidays->pluck('title','date'));
var selected = new Set(); var lastClicked = null;
var view = new Date(); view.setDate(1);
var days=['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
var months=['January','February','March','April','May','June','July','August','September','October','November','December'];
function fmt(d){return d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0')+'-'+String(d.getDate()).padStart(2,'0');}
function render(){
 document.getElementById('monthTitle').textContent = months[view.getMonth()]+' '+view.getFullYear();
 var cal=document.getElementById('calendar'); cal.innerHTML='';
 days.forEach(function(d){var e=document.createElement('div');e.textContent=d;e.style.cssText='text-align:center;font-weight:700;padding:6px;color:#666';cal.appendChild(e);});
 var first=new Date(view.getFullYear(),view.getMonth(),1);
 for(var i=0;i<first.getDay();i++){cal.appendChild(document.createElement('div'));}
 var total=new Date(view.getFullYear(),view.getMonth()+1,0).getDate();
 for(var day=1;day<=total;day++){
  (function(day){
   var d=new Date(view.getFullYear(),view.getMonth(),day); var key=fmt(d);
   var e=document.createElement('button'); e.type='button';
   var isSun=d.getDay()===0, isHol=existing[key], isSel=selected.has(key);
   e.innerHTML='<b>'+day+'</b>'+(isHol?'<div style="font-size:10px">'+isHol+'</div>':(isSun?'<div style="font-size:10px">Sunday</div>':''));
   e.style.cssText='min-height:64px;border-radius:8px;border:1px solid #ddd;cursor:pointer;padding:6px;text-align:left;'
     +(isSel?'background:#123524;color:#fff;':(isHol?'background:#f3e5c3;':(isSun?'background:#f1f1f1;color:#999;':'background:#fff;')));
   e.onclick=function(ev){
     if(ev.shiftKey && lastClicked){
       var a=new Date(lastClicked), b=new Date(key); if(a>b){var t=a;a=b;b=t;}
       for(var x=new Date(a);x<=b;x.setDate(x.getDate()+1)){selected.add(fmt(x));}
     } else if(ev.ctrlKey || ev.metaKey){
       selected.has(key)?selected.delete(key):selected.add(key);
     } else {
       selected.has(key)&&selected.size===1?selected.delete(key):(selected.clear(),selected.add(key));
     }
     lastClicked=key; render();
   };
   cal.appendChild(e);
  })(day);
 }
 document.getElementById('selCount').textContent=selected.size;
}
document.getElementById('prevMonth').onclick=function(){view.setMonth(view.getMonth()-1);render();};
document.getElementById('nextMonth').onclick=function(){view.setMonth(view.getMonth()+1);render();};
document.getElementById('saveSelected').onclick=function(){
 var title=document.getElementById('holidayTitle').value.trim();
 if(!selected.size){alert('Pehle calendar se date select karo');return;}
 if(!title){alert('Holiday ka naam likho');return;}
 fetch('{{ route('holidays.bulk') }}',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
  body:JSON.stringify({dates:Array.from(selected),title:title})})
 .then(function(r){return r.json();})
 .then(function(j){document.getElementById('saveMsg').innerHTML='<div class="alert alert-success">'+j.message+'</div>';setTimeout(function(){location.reload();},800);})
 .catch(function(){alert('Save nahi hua, dobara try karo');});
};
render();
</script>
@endsection
