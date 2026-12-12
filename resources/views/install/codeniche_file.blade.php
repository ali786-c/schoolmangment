@extends('install.layouts.master')

@section('title', _lang('install_purchase_key'))
@section('step_key', 'license')

@section('container')
    <div class="p-6 sm:p-10"
        x-data="purchaseKeyStep({{ $next ? 'true' : 'false' }})">

        <h1 class="text-xl font-bold text-slate-900 mb-1">{{ _lang('Purchase Key Verification') }}</h1>
        <p class="text-sm text-slate-500 mb-6">{{ _lang('Enter your Envato purchase code to activate this installation.') }}</p>

        <div class="space-y-5 mb-8">
            <div>
                <label for="username" class="block text-sm font-medium text-slate-700 mb-1.5">{{ _lang('Envato Username') }}</label>
                <input type="text" id="username" x-model="username" :disabled="verified"
                    placeholder="Envato username"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition disabled:bg-slate-50 disabled:text-slate-400">
            </div>

            <div>
                <label for="purchase_key" class="block text-sm font-medium text-slate-700 mb-1.5">{{ _lang('Purchase Key') }}</label>
                <input type="text" id="purchase_key" x-model="purchaseKey" @input="reset()" :disabled="verified"
                    placeholder="Envato Item Purchase Code"
                    :class="error ? 'border-red-400 focus:border-red-500 focus:ring-red-100' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-100'"
                    class="w-full rounded-xl border px-3.5 py-2.5 text-sm focus:ring-2 outline-none transition disabled:bg-slate-50 disabled:text-slate-400">

                <p x-show="error" x-text="error" x-cloak class="mt-1.5 text-sm text-red-600"></p>

                <div x-show="verified" x-cloak class="mt-2 inline-flex items-center gap-1.5 text-sm font-medium text-emerald-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-7.5 7.5a1 1 0 01-1.4 0l-3.5-3.5a1 1 0 111.4-1.4l2.8 2.8 6.8-6.8a1 1 0 011.4 0z" clip-rule="evenodd" />
                    </svg>
                    {{ _lang('Purchase key is valid.') }}
                </div>

                <button type="button" x-show="!verified" x-cloak @click="checkKey()" :disabled="checking"
                    class="mt-3 inline-flex items-center gap-2 rounded-lg border border-slate-300 hover:bg-slate-50 disabled:opacity-60 transition-colors text-slate-700 text-xs font-semibold px-3.5 py-2">
                    <svg x-show="checking" class="h-3.5 w-3.5 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <span x-text="checking ? '{{ _lang('Checking...') }}' : '{{ _lang('Check Purchase Key') }}'"></span>
                </button>
            </div>
        </div>

        <div class="flex justify-end">
            <a href="{{ url('install/database') }}" x-show="verified" x-cloak
                class="inline-flex items-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-700 transition-colors text-white text-sm font-semibold px-5 py-2.5 shadow-sm">
                {{ _lang('install_next') }}
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10.3 3.3a1 1 0 011.4 0l5 5a1 1 0 010 1.4l-5 5a1 1 0 01-1.4-1.4L13.6 10l-3.3-3.3a1 1 0 010-1.4z" clip-rule="evenodd" />
                </svg>
            </a>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function purchaseKeyStep(alreadyVerified) {
            return {
                username: '',
                purchaseKey: '',
                checking: false,
                verified: alreadyVerified,
                error: '',

                reset() {
                    if (this.verified) {
                        return;
                    }
                    this.error = '';
                },

                async checkKey() {
                    this.error = '';

                    const purchaseKey = this.purchaseKey.trim();
                    const username = this.username.trim();

                    if (purchaseKey.length !== 36) {
                        this.error = '{{ _lang('Purchase key must be exactly 36 characters.') }}';
                        return;
                    }

                    if (!username) {
                        this.error = '{{ _lang('Envato username is required.') }}';
                        return;
                    }

                    this.checking = true;

                    try {
                        const response = await fetch('{{ route('install.validate') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: JSON.stringify({ purchase_key: purchaseKey, username }),
                        });

                        const data = await response.json();

                        if (response.ok && data.status === 'success') {
                            this.verified = true;
                        } else {
                            this.error = data.message || '{{ _lang('Invalid purchase key.') }}';
                        }
                    } catch (e) {
                        this.error = '{{ _lang('Server error occurred.') }}';
                    } finally {
                        this.checking = false;
                    }
                },
            };
        }
    </script>
@endpush
