@php $notices = $data['notices'] ?? collect(); @endphp
@if($notices->isNotEmpty())
<section class="section section--cream notices" id="notices">
<div class="wrap">
<div class="section-head section-head--center"><span class="eyebrow">Notice Board</span>
<h2 class="section-title">Latest Notices</h2></div>
<div class="notices__grid">
@foreach($notices as $notice)
<article class="notice-card">
@if($notice->image && file_exists(public_path('storage/notices/'.$notice->image)))<img class="notice-card__img" src="{{ asset('storage/notices/'.$notice->image) }}" alt="{{ $notice->title }}">@endif
<span class="notice-card__date">{{ \Carbon\Carbon::parse($notice->date)->format('d M Y') }}</span>
<h3>{{ $notice->title }}</h3>
<p>{{ strip_tags($notice->notice) }}</p>
</article>
@endforeach
</div>
</div>
</section>
@endif
