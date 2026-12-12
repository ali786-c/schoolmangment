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
                                <img src="{{ asset('storage/academic_images/' . $file) }}" alt="{{ $item->title }}">
                            @else
                                <div style="width:100%;height:100%;display:grid;place-items:center;color:var(--gold-300);">
                                    <i class="fa-regular fa-image" style="font-size: 2.4rem;"></i>
                                </div>
                            @endif
                        </button>
                    @endforeach
                </div>
            @else
                <div class="empty-state" style="background: var(--white); border: 1px solid var(--line); border-radius: var(--radius);">
                    <i class="fa-regular fa-images"></i>
                    <h3>No photos yet</h3>
                    <p>Check back after your next school event or sports day.</p>
                </div>
            @endif
        </div>
    </section>
@endsection

<div class="lightbox" id="galleryLightbox" role="dialog" aria-modal="true" aria-label="Photo viewer">
    <button type="button" class="lightbox__close" id="lightboxClose" aria-label="Close photo">
        <i class="fa-solid fa-xmark"></i>
    </button>
    <img id="lightboxImage" src="" alt="">
    <div class="lightbox__caption" id="lightboxCaption"></div>
</div>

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
