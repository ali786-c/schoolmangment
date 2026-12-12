<section class="section section--tight">
    <div class="wrap">
        <div class="cta" data-reveal>
            <div>
                <span class="eyebrow" style="color: var(--gold-300);">Admissions</span>
                <h2>Give your child a strong start this session</h2>
                <p>
                    Submit the online admission form in a few minutes, or visit the campus during
                    office hours ({{ $siteOfficeHours }}) to meet the principal and see the
                    classrooms for yourself.
                </p>
            </div>

            <div class="cta__actions">
                @if ($admissionEnabled)
                    <a href="{{ route('admission-form-page') }}" class="btn btn--gold">
                        <i class="fa-solid fa-pen-to-square"></i> Apply Online
                    </a>
                @endif

                @if ($sitePhone)
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $sitePhone) }}" class="btn btn--outline">
                        <i class="fa-solid fa-phone"></i> {{ $sitePhone }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>
