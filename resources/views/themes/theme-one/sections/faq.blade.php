@php
    $faqs = collect($data['faqs'] ?? []);
@endphp

@if ($faqs->count())
    <section class="section section--cream" id="faq">
        <div class="wrap">
            <div class="section-head section-head--center" data-reveal>
                <span class="eyebrow">Help &amp; Queries</span>
                <h2 class="section-title">Frequently asked questions</h2>
                <p class="section-lede">
                    Still unsure about something? Call the office on {{ $sitePhone ?: 'the number on this page' }}.
                </p>
            </div>

            <div class="faq" data-reveal>
                @foreach ($faqs as $faq)
                    <div class="faq__item" data-faq>
                        <button type="button" class="faq__q" aria-expanded="false">
                            <span>{{ $faq->question }}</span>
                            <i class="fa-solid fa-plus"></i>
                        </button>

                        <div class="faq__a">
                            <div>{{ strip_tags($faq->answer) }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
