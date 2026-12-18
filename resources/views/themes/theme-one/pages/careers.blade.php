@extends('themes.theme-one.layouts.app')
@section('title', 'Careers — ' . $siteName)
@section('content')
@include('themes.theme-one.partials.page-hero', ['pageTitle' => 'Careers', 'pageLede' => 'Join our team. Fill in the form and attach your CV, we will contact shortlisted candidates.', 'crumb' => 'Careers'])
<section class="section"><div class="wrap">
<div class="form-card">
@if(session('success'))<div class="alert alert--success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert--error">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('careers.submit') }}" enctype="multipart/form-data">
@csrf
<label>Full Name *</label><input type="text" name="name" required value="{{ old('name') }}">
<label>Email *</label><input type="email" name="email" required value="{{ old('email') }}">
<label>Phone / WhatsApp *</label><input type="text" name="phone" required value="{{ old('phone') }}">
<label>Position Applying For</label><input type="text" name="position" placeholder="e.g. English Teacher" value="{{ old('position') }}">
<label>Message</label><textarea name="message" rows="4">{{ old('message') }}</textarea>
<label>Attach CV (PDF, DOC, DOCX, max 5 MB) *</label><input type="file" name="cv" required accept=".pdf,.doc,.docx">
<button type="submit" class="btn btn--gold">Submit Application</button>
</form>
</div>
</div></section>
@endsection
