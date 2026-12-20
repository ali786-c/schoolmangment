@extends('themes.theme-one.layouts.app')
@section('title','Fee Structure — '.$siteName)
@section('content')
@include('themes.theme-one.partials.page-hero',['pageTitle'=>'Fee Structure','pageLede'=>'School, Madrasa aur Academy ki fees.','crumb'=>'Fee Structure'])
<section class="section"><div class="wrap" style="max-width:900px">
@if($fees->isEmpty())
<div class="form-card" style="text-align:center;padding:40px"><h2>Fee details ke liye office se rabta karen</h2>
<p><a href="tel:0512243513">0512243513</a> / <a href="tel:03134072805">03134072805</a></p></div>
@else
@foreach(['School','Madrasa','Academy'] as $category)
@if(!empty($fees[$category]))
<h2 style="margin:28px 0 12px">{{ $category }} Fees</h2>
<div class="form-card" style="padding:0;overflow:hidden"><table style="width:100%;border-collapse:collapse">
<thead><tr style="background:#123524;color:#fff"><th style="text-align:left;padding:12px">Class / Course</th><th style="text-align:left;padding:12px">Fee</th><th style="text-align:left;padding:12px">Period</th><th style="text-align:left;padding:12px">Note</th></tr></thead>
<tbody>@foreach($fees[$category] as $fee)<tr style="border-top:1px solid #e5e0cf"><td style="padding:12px">{{ $fee->class_name }}</td><td style="padding:12px"><b>Rs. {{ number_format($fee->amount) }}</b></td><td style="padding:12px">{{ $fee->period }}</td><td style="padding:12px">{{ $fee->note }}</td></tr>@endforeach</tbody>
</table></div>
@endif
@endforeach
<p style="margin-top:18px">Fee mein riyat ya tafseel ke liye office se rabta karen: <a href="tel:0512243513">0512243513</a> / <a href="tel:03134072805">03134072805</a></p>
@endif
</div></section>
@endsection
