@extends('themes.theme-one.layouts.app')

@section('title', 'Gallery — ' . $siteName)

@section('content')
    @include('themes.theme-one.partials.page-hero', [
        'pageTitle' => 'Photo Gallery',
        'pageLede' => 'Photos from classrooms, sports days, fairs and celebrations across the campus.',
        'crumb' => 'Gallery',
    ])

    <section class="section">
        <div class="wrap">
            @if ($academicImages->count())
                <div class="gallery-strip" data-reveal>
                    <i class="fa-regular fa-images"></i>
                    <span>
                        <b>{{ $academicImages->count() }}</b>
                        {{ \Illuminate\Support\Pluralizer::plural('photo', $academicImages->count()) }} from campus life — click any photo to view it full-size.
                    </span>
                </div>

                <div class="gallery" data-reveal>
                    @foreach ($academicImages as $item)
                        @php
                            $file = $item->image;
                            $exists = $file && file_exists(public_path('storage/academic_images/' . $file));
                        @endphp

                        <button type="button" class="gallery__item"
                            data-full="{{ $exists ? asset('storage/academic_images/' . $file) : $crestUrl }}"
                            data-caption="{{ $item->title }}"
                            aria-label="Open photo: {{ $item->title }}">
                            @if ($exists)
                                <img src="{{ asset('storage/academic_images/' . $file) }}" alt="{{ $item->title }}" loading="lazy">
                            @else
                                <span class="gallery__placeholder">
                                    <i class="fa-regular fa-image"></i>
                                </span>
                            @endif
                            @if ($item->title)
                                <span class="gallery__caption">{{ $item->title }}</span>
                            @endif
                        </button>
                    @endforeach
                </div>
            @else
                <div class="empty-state empty-state--card" data-reveal>
                    <i class="fa-regular fa-images"></i>
                    <h3>No photos yet</h3>
                    <p>Check back after your next school event or sports day.</p>
                    <a href="{{ url('/') }}" class="btn btn--navy btn--sm" style="margin-top: 18px;">
                        <i class="fa-solid fa-arrow-left"></i> Back to Home
                    </a>
                </div>
            @endif
        </div>
    </section>

    {{-- Lightbox lives INSIDE the content section so it actually renders.
         Previously it sat after @endsection and Blade discarded it. --}}
    <div class="lightbox" id="galleryLightbox" role="dialog" aria-modal="true" aria-label="Photo viewer">
        <button type="button" class="lightbox__close" id="lightboxClose" aria-label="Close photo">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <figure class="lightbox__figure">
            <img id="lightboxImage" src="" alt="">
            <figcaption class="lightbox__caption" id="lightboxCaption"></figcaption>
        </figure>
    </div>
@endsection

@section('scripts')
<script>
    (function () {
        var lightbox = document.getElementById('galleryLightbox');
        if (!lightbox) return;

        var image = document.getElementById('lightboxImage');
        var caption = document.getElementById('lightboxCaption');
        var closeBtn = document.getElementById('lightboxClose');
        var lastTrigger = null;

        function open(trigger) {
            lastTrigger = trigger;
            image.src = trigger.dataset.full;
            image.alt = trigger.dataset.caption || '';
            caption.textContent = trigger.dataset.caption || '';
            lightbox.classList.add('is-open');
            document.body.style.overflow = 'hidden';
            closeBtn.focus();
        }

        function close() {
            lightbox.classList.remove('is-open');
            document.body.style.overflow = '';
            if (lastTrigger) lastTrigger.focus();
        }

        document.querySelectorAll('.gallery__item').forEach(function (item) {
            item.addEventListener('click', function () { open(item); });
        });

        closeBtn.addEventListener('click', close);
        lightbox.addEventListener('click', function (e) {
            if (e.target === lightbox) close();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && lightbox.classList.contains('is-open')) close();
        });
    })();
</script>
@endsection
