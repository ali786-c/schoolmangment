@if (
    $user->can('fees_management_startup') ||
        $user->can('fees_management_mapping') ||
        $user->can('fees_management_amount_config') ||
        $user->can('fees_management_date_config') ||
        $user->can('fees_management_fine_waiver') ||
        $user->can('fees_management_waiver') ||
        $user->can('fees_management_waiver_config') ||
        $user->can('fees_management_smart_collection') ||
        $user->can('fees_management_paid_info') ||
        $user->can('fees_management_unpaid_info'))

    <!--begin:Menu item-->
    <div data-kt-menu-trigger="click"
        class="menu-item menu-accordion {{ Request::is('fee-setup') ||
        Request::is('fee-setup/*') ||
        Request::is('fee-invoices') ||
        Request::is('fee-invoices/*') ||
        Request::is('fee-collect') ||
        Request::is('fee-collect/*') ||
        Request::is('fee-reports') ||
        Request::is('fee-head') ||
        Request::is('fees-mapping') ||
        Request::is('amount-config') ||
        Request::is('date-config') ||
        Request::is('waiver-config') ||
        Request::is('bank-accounts') ||
        Request::is('waivers') ||
        Request::is('attendance-waiver') ||
        Request::is('quick-collection') ||
        Request::is('quick-collection/*') ||
        Request::is('payment-fee-info') ||
        Request::is('unpaid-info') ||
        Route::is('waiver-config.index')
            ? 'here show'
            : '' }}">
        <!--begin:Menu link-->
        <span class="menu-link">
            <span class="menu-icon">
                <!--begin::Svg Icon | path: icons/duotune/general/gen025.svg-->
                <span class="svg-icon svg-icon-2">
                    <i class="fa-solid fa-money-bill-wave fs-2"></i>
                </span>
                <!--end::Svg Icon-->
            </span>
            <span class="menu-title">{{ _lang('Fees Management') }}</span>
            <span class="menu-arrow"></span>
        </span>
        <!--end:Menu link-->
        <!--begin:Menu sub-->
        <div class="menu-sub menu-sub-accordion">

            {{-- ============ New fee system (4 screens) ============ --}}

            <div class="menu-item"><a class="menu-link {{ Route::is('easy-fee-setup.*') ? 'active' : '' }}" href="{{ route('easy-fee-setup.index') }}"><span class="menu-bullet"><span class="bullet bullet-dot"></span></span><span class="menu-title">{{ _lang('Easy Fee Setup') }}</span></a></div>

            @if ($user->can('fees_management_startup'))
                <!--begin:Menu item-->
                <div class="menu-item">
                    <a class="menu-link {{ Route::is('fee-setup.*') || Request::is('fee-setup/*') ? 'active' : '' }}"
                        href="{{ route('fee-setup.index') }}">
                        <span class="menu-bullet">
                            <span class="bullet bullet-dot"></span>
                        </span>
                        <span class="menu-title">{{ _lang('Fee Setup') }}</span>
                    </a>
                </div>
                <!--end:Menu item-->
            @endif

            @if ($user->can('fees_management_paid_info') || $user->can('fees_management_unpaid_info') || $user->can('fees_management_startup'))
                <!--begin:Menu item-->
                <div class="menu-item">
                    <a class="menu-link {{ Route::is('fee-invoices.*') || Request::is('fee-invoices/*') ? 'active' : '' }}"
                        href="{{ route('fee-invoices.index') }}">
                        <span class="menu-bullet">
                            <span class="bullet bullet-dot"></span>
                        </span>
                        <span class="menu-title">{{ _lang('Fee Invoices') }}</span>
                    </a>
                </div>
                <!--end:Menu item-->
            @endif

            @if ($user->can('fees_management_smart_collection'))
                <!--begin:Menu item-->
                <div class="menu-item">
                    <a class="menu-link {{ Route::is('fee-collect.*') || Request::is('fee-collect/*') ? 'active' : '' }}"
                        href="{{ route('fee-collect.index') }}">
                        <span class="menu-bullet">
                            <span class="bullet bullet-dot"></span>
                        </span>
                        <span class="menu-title">{{ _lang('Collect Payment') }}</span>
                    </a>
                </div>
                <!--end:Menu item-->
            @endif

            @if ($user->can('fees_management_paid_info') || $user->can('fees_management_unpaid_info'))
                <!--begin:Menu item-->
                <div class="menu-item">
                    <a class="menu-link {{ Route::is('fee-reports.*') || Request::is('fee-reports') ? 'active' : '' }}"
                        href="{{ route('fee-reports.index') }}">
                        <span class="menu-bullet">
                            <span class="bullet bullet-dot"></span>
                        </span>
                        <span class="menu-title">{{ _lang('Fee Reports') }}</span>
                    </a>
                </div>
                <!--end:Menu item-->
            @endif

            {{--
            |--------------------------------------------------------------------------
            | HIDDEN on purpose — legacy fee screens.
            |--------------------------------------------------------------------------
            | The routes still work if you type the URL. Only the menu entries are
            | commented out, so nothing is broken and no code was deleted.
            | To bring one back: remove the Blade comment markers around that block.
            | Full notes: docs/FEE_REDESIGN_HIDDEN.md
            |--------------------------------------------------------------------------
            --}}

            {{-- HIDDEN: Fees StartUp (legacy fee heads + sub heads)
            @if ($user->can('fees_management_startup'))
                <div class="menu-item">
                    <a class="menu-link {{ Route::is('fee-head.index') ? 'active' : '' }}"
                        href="{{ route('fee-head.index') }}">
                        <span class="menu-bullet">
                            <span class="bullet bullet-dot"></span>
                        </span>
                        <span class="menu-title">{{ _lang('Fees StartUp') }}</span>
                    </a>
                </div>
            @endif
            --}}

            {{-- HIDDEN: Fees Mapping
            @if ($user->can('fees_management_mapping'))
                <div class="menu-item">
                    <a class="menu-link {{ Route::is('fees-mapping.index') ? 'active' : '' }}"
                        href="{{ route('fees-mapping.index') }}">
                        <span class="menu-bullet">
                            <span class="bullet bullet-dot"></span>
                        </span>
                        <span class="menu-title">{{ _lang('Fees Mapping') }}</span>
                    </a>
                </div>
            @endif
            --}}

            {{-- HIDDEN: Amount Config
            @if ($user->can('fees_management_amount_config'))
                <div class="menu-item">
                    <a class="menu-link {{ Route::is('amount-config.index') ? 'active' : '' }}"
                        href="{{ route('amount-config.index') }}">
                        <span class="menu-bullet">
                            <span class="bullet bullet-dot"></span>
                        </span>
                        <span class="menu-title">{{ _lang('Amount Config') }}</span>
                    </a>
                </div>
            @endif
            --}}

            {{-- HIDDEN: Date Config
            @if ($user->can('fees_management_date_config'))
                <div class="menu-item">
                    <a class="menu-link {{ Request::is('date-config') ? 'active' : '' }}"
                        href="{{ route('date-config.index') }}">
                        <span class="menu-bullet">
                            <span class="bullet bullet-dot"></span>
                        </span>
                        <span class="menu-title">{{ _lang('Date Config') }}</span>
                    </a>
                </div>
            @endif
            --}}

            {{-- HIDDEN: Fine Waiver
            @if ($user->can('fees_management_fine_waiver'))
                <div class="menu-item">
                    <a class="menu-link {{ Route::is('attendance-waiver.index') ? 'active' : '' }}"
                        href="{{ route('attendance-waiver.index') }}">
                        <span class="menu-bullet">
                            <span class="bullet bullet-dot"></span>
                        </span>
                        <span class="menu-title">{{ _lang('Fine Waiver') }}</span>
                    </a>
                </div>
            @endif
            --}}

            {{-- HIDDEN: Waiver
            @if ($user->can('fees_management_waiver'))
                <div class="menu-item">
                    <a class="menu-link {{ Route::is('waivers.index') ? 'active' : '' }}"
                        href="{{ route('waivers.index') }}">
                        <span class="menu-bullet">
                            <span class="bullet bullet-dot"></span>
                        </span>
                        <span class="menu-title">{{ _lang('Waiver') }}</span>
                    </a>
                </div>
            @endif
            --}}

            {{-- HIDDEN: Waiver Config
            @if ($user->can('fees_management_waiver_config'))
                <div class="menu-item">
                    <a class="menu-link {{ Route::is('waiver-config.index') ? 'active' : '' }}"
                        href="{{ route('waiver-config.index') }}">
                        <span class="menu-bullet">
                            <span class="bullet bullet-dot"></span>
                        </span>
                        <span class="menu-title">{{ _lang('Waiver Config') }}</span>
                    </a>
                </div>
            @endif
            --}}

            {{-- HIDDEN: Smart Collection (legacy quick collection)
            @if ($user->can('fees_management_smart_collection'))
                <div class="menu-item">
                    <a class="menu-link {{ Route::is('quick-collection.index') || Request::is('quick-collection/*') ? 'active' : '' }}"
                        href="{{ route('quick-collection.index') }}">
                        <span class="menu-bullet">
                            <span class="bullet bullet-dot"></span>
                        </span>
                        <span class="menu-title">{{ _lang('Smart Collection') }}</span>
                    </a>
                </div>
            @endif
            --}}

            {{-- HIDDEN: Paid Info (legacy)
            @if ($user->can('fees_management_paid_info'))
                <div class="menu-item">
                    <a class="menu-link {{ Request::is('payment-fee-info') ? 'active' : '' }}"
                        href="{{ route('payment-fee-info') }}">
                        <span class="menu-bullet">
                            <span class="bullet bullet-dot"></span>
                        </span>
                        <span class="menu-title">{{ _lang('Paid Info') }}</span>
                    </a>
                </div>
            @endif
            --}}

            {{-- HIDDEN: Unpaid Info (legacy)
            @if ($user->can('fees_management_unpaid_info'))
                <div class="menu-item">
                    <a class="menu-link {{ Request::is('unpaid-info') ? 'active' : '' }}"
                        href="{{ route('unpaid-info') }}">
                        <span class="menu-bullet">
                            <span class="bullet bullet-dot"></span>
                        </span>
                        <span class="menu-title">{{ _lang('Unpaid Info') }}</span>
                    </a>
                </div>
            @endif
            --}}

        </div>
        <!--end:Menu sub-->
    </div>
    <!--end:Menu item-->
@endif
