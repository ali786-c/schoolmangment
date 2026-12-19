{{-- =========================================================
     FOOTER
========================================================== --}}
<footer class="site-footer footer" id="contact-footer">
    <div class="wrap">
        <div class="footer-grid">

            {{-- BRAND --}}
            <div>
                <div class="footer-brand">
                    <span class="brand__mark">
                        <img src="{{ $hasFooterLogo ? asset('storage/institute_image_settings/' . $footerLogoFile) : $crestUrl }}"
                            alt="{{ $siteName }}">
                    </span>
                    <span class="footer-brand__name">{{ $siteName }}</span>
                </div>

                <p>
                    {{ $settings['footer_about'] ?? ($siteName . ' is a community school in Sharifabad, Islamabad, offering quality education from Play Group to Matric with a focus on character, discipline and academic excellence.') }}
                </p>

                <div class="footer-social">
                    @if (!empty($settings['facebook_link']))
                        <a href="{{ $settings['facebook_link'] }}" target="_blank" rel="noopener" aria-label="Facebook">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                    @endif
                    @if (!empty($settings['youtube_link']))
                        <a href="{{ $settings['youtube_link'] }}" target="_blank" rel="noopener" aria-label="YouTube">
                            <i class="fa-brands fa-youtube"></i>
                        </a>
                    @endif
                    {{-- Hidden from public theme (code kept, do not delete — see docs/HIDDEN_MENU_OPTIONS.md):
                    @if (!empty($settings['whats_app_link']))
                        <a href="{{ $settings['whats_app_link'] }}" target="_blank" rel="noopener" aria-label="WhatsApp">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                    @endif
                    --}}
                    @if (!empty($settings['linkedin_link']))
                        <a href="{{ $settings['linkedin_link'] }}" target="_blank" rel="noopener" aria-label="LinkedIn">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                    @endif
                </div>
            </div>

            {{-- QUICK LINKS --}}
            <div>
                <h3>Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ url('/') }}#about">About Us</a></li>
                    <li><a href="{{ url('/') }}#academics">Academics</a></li>
                    <li><a href="{{ route('academic-images') }}">Photo Gallery</a></li>
                    <li><a href="{{ route('contact') }}">Contact Us</a></li>
                    <li><a href="{{ route('careers') }}">Careers</a></li>
                </ul>
            </div>

            {{-- ADMISSIONS --}}
            <div>
                <h3>Admissions</h3>
                <ul class="footer-links">
                    @if ($admissionEnabled)
                        <li><a href="{{ route('admission-form-page') }}">Apply Online</a></li>
                    @endif
                    @if ($resultEnabled)
                        <li><a href="{{ route('result-page') }}">Exam Result</a></li>
                    @endif
                    <li><a href="{{ route('privacy-policy') }}">Privacy Policy</a></li>
                    <li><a href="{{ route('terms-conditions') }}">Terms &amp; Conditions</a></li>
                    <li><a href="{{ url('/login') }}">Portal Login</a></li>
                </ul>
            </div>

            {{-- CONTACT --}}
            <div>
                <h3>Reach Us</h3>
                <ul class="footer-contact">
                    <li>
                        <i class="fa-solid fa-location-dot"></i>
                        <span>{{ $siteAddress }}</span>
                    </li>

                    @if ($sitePhone)
                        <li>
                            <i class="fa-solid fa-phone"></i>
                            <span>
                                <b>Office (PTCL)</b>
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $sitePhone) }}">{{ $sitePhone }}</a>
                                <br><b>Mobile</b>
                                <a href="tel:03134072805">03134072805</a>
                            </span>
                        </li>
                    @endif

                    @if (!empty($settings['principal_phone']))
                        <li>
                            <i class="fa-solid fa-user-tie"></i>
                            <span>
                                <b>Principal</b>
                                {{ $settings['principal_name'] ?? 'Principal' }}
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings['principal_phone']) }}">
                                    {{ $settings['principal_phone'] }}
                                </a>
                            </span>
                        </li>
                    @endif

                    @if ($siteEmail)
                        <li>
                            <i class="fa-solid fa-envelope"></i>
                            <a href="mailto:{{ $siteEmail }}">{{ $siteEmail }}</a>
                        </li>
                    @endif

                    <li>
                        <i class="fa-regular fa-clock"></i>
                        <span>
                            <b>Office Hours</b>
                            {{ $siteOfficeHours }}
                        </span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <span>
                {!! $settings['copyright_text'] ?? '&copy; ' . date('Y') . ' ' . e($siteName) . '. All rights reserved.' !!}
            </span>
            <span>
                Powered by <a href="https://zedgehost.com" target="_blank" rel="noopener">ZedgeHost</a> ·
                <a href="{{ route('privacy-policy') }}">Privacy</a> ·
                <a href="{{ route('terms-conditions') }}">Terms</a> ·
                <a href="{{ route('refund-policy') }}">Refunds</a>
            </span>
        </div>
    </div>
</footer>

{{-- Hidden from public theme (code kept, do not delete — see docs/HIDDEN_MENU_OPTIONS.md):
@if (!empty($settings['whats_app_link']))
    <a href="{{ $settings['whats_app_link'] }}" class="whatsapp-fab" target="_blank" rel="noopener"
        aria-label="Chat on WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
    </a>
@endif
--}}
