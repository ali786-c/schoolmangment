@php
    $stats = [
        [
            'value' => (int) ($data['student_count'] ?? 0),
            'label' => 'Students Enrolled',
            'icon' => 'fa-solid fa-users',
        ],
        [
            'value' => (int) ($data['teachers']->count() ?? 0),
            'label' => 'Faculty Members',
            'icon' => 'fa-solid fa-chalkboard-user',
        ],
        [
            'value' => (int) ($data['events']->count() ?? 0),
            'label' => 'Campus Events',
            'icon' => 'fa-solid fa-calendar-days',
        ],
        [
            'value' => (int) ($data['testimonials']->count() ?? 0),
            'label' => 'Parent Reviews',
            'icon' => 'fa-solid fa-star',
        ],
    ];
@endphp

<section class="section section--navy section--tight" id="school-at-a-glance">
    <div class="wrap">
        <div class="section-head section-head--center" data-reveal style="margin-bottom: 40px;">
            <span class="eyebrow">School at a Glance</span>
            <h2 class="section-title">Numbers that keep growing</h2>
        </div>

        <div class="stats">
            @foreach ($stats as $stat)
                <div class="stat">
                    <div style="color: var(--gold-400); font-size: 18px; margin-bottom: 14px;">
                        <i class="{{ $stat['icon'] }}"></i>
                    </div>
                    <div class="stat__num" data-count="{{ $stat['value'] }}">{{ $stat['value'] }}</div>
                    <div class="stat__label">{{ $stat['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>
