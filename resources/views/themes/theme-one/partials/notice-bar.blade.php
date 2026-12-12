{{-- =========================================================
     NOTICE BAR — only renders when the school posts a notice
========================================================== --}}
@if (!empty($settings['header_notice']))
    <div class="notice-bar">
        <div class="wrap notice-bar__inner">
            <span class="notice-bar__label">
                <i class="fa-solid fa-bullhorn"></i> Notice
            </span>
            <div class="notice-bar__track">
                <span>{{ $settings['header_notice'] }}</span>
            </div>
        </div>
    </div>
@endif
