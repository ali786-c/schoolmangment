@extends('themes.theme-one.layouts.app')

@section('title', 'Create Your Institute — ' . $siteName)

@section('content')
    @include('themes.theme-one.partials.page-hero', [
        'pageTitle' => 'Create Your Institute',
        'pageLede' => 'Set up your school in minutes — institute details first, then your admin account. Our office will verify and activate your panel.',
        'crumb' => 'Onboarding',
    ])

    <section class="section">
        <div class="wrap" style="max-width: 880px;">

            @if (session('success'))
                <div class="alert alert--success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert--error"><i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert--error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <div>Please fix the following: {{ $errors->first() }}</div>
                </div>
            @endif

            <form action="{{ route('onboarding.submit') }}" method="POST" enctype="multipart/form-data" class="form-card">
                @csrf

                <div class="form-section">
                    <h2 class="form-section__title"><span>1</span> Institute Information</h2>
                    <div class="form-grid">
                        <div class="field">
                            <label for="institute_name">Institute Name <span class="req">*</span></label>
                            <input id="institute_name" type="text" name="institute_name" value="{{ old('institute_name') }}" required placeholder="e.g. Al Islam Educational Complex">
                            @error('institute_name')<span class="field__error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="institute_email">Institute Email <span class="req">*</span></label>
                            <input id="institute_email" type="email" name="institute_email" value="{{ old('institute_email') }}" required placeholder="office@school.edu.pk">
                            @error('institute_email')<span class="field__error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="institute_phone">Institute Phone <span class="req">*</span></label>
                            <input id="institute_phone" type="tel" name="institute_phone" value="{{ old('institute_phone') }}" required placeholder="03xx xxxxxxx">
                            @error('institute_phone')<span class="field__error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="institute_domain">Domain / Subdomain <span class="req">*</span></label>
                            <input id="institute_domain" type="text" name="institute_domain" value="{{ old('institute_domain') }}" required placeholder="yourschool.example.com">
                            @error('institute_domain')<span class="field__error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="institute_type">Institute Type</label>
                            <select id="institute_type" name="institute_type">
                                <option value="">Select type</option>
                                @foreach (['School', 'College', 'University', 'Madrasa', 'Academy', 'Other'] as $t)
                                    <option value="{{ $t }}" @selected(old('institute_type') === $t)>{{ $t }}</option>
                                @endforeach
                            </select>
                            @error('institute_type')<span class="field__error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field field--full">
                            <label for="institute_address">Institute Address</label>
                            <textarea id="institute_address" name="institute_address" rows="3" placeholder="Main Road, Town, City">{{ old('institute_address') }}</textarea>
                            @error('institute_address')<span class="field__error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field field--full">
                            <label for="institute_logo">Institute Logo (optional)</label>
                            <input id="institute_logo" type="file" name="institute_logo" accept="image/*" onchange="previewImage(event,'logoPreview')">
                            <span style="font-size:12.5px;color:var(--ink-400);">JPG or PNG, up to 2 MB.</span>
                            <img id="logoPreview" class="hidden" style="margin-top:14px;width:128px;height:128px;border-radius:18px;object-fit:cover;box-shadow:var(--shadow-md);" alt="">
                            @error('institute_logo')<span class="field__error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h2 class="form-section__title"><span>2</span> Admin Account</h2>
                    <div class="form-grid">
                        <div class="field">
                            <label for="user_name">Admin Name <span class="req">*</span></label>
                            <input id="user_name" type="text" name="user_name" value="{{ old('user_name') }}" required placeholder="Full name">
                            @error('user_name')<span class="field__error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="user_email">Admin Email <span class="req">*</span></label>
                            <input id="user_email" type="email" name="user_email" value="{{ old('user_email') }}" required placeholder="admin@school.edu.pk">
                            @error('user_email')<span class="field__error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="user_phone">Admin Phone <span class="req">*</span></label>
                            <input id="user_phone" type="tel" name="user_phone" value="{{ old('user_phone') }}" required placeholder="03xx xxxxxxx">
                            @error('user_phone')<span class="field__error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field field--full" style="visibility:hidden;height:0;margin:0;padding:0;" aria-hidden="true"></div>
                        <div class="field">
                            <label for="password">Password <span class="req">*</span></label>
                            <input id="password" type="password" name="password" required placeholder="Minimum 6 characters" autocomplete="new-password">
                            @error('password')<span class="field__error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="password_confirmation">Confirm Password <span class="req">*</span></label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Repeat password" autocomplete="new-password">
                        </div>
                        <div class="field field--full">
                            <label for="user_avatar">Admin Photo (optional)</label>
                            <input id="user_avatar" type="file" name="user_avatar" accept="image/*" onchange="previewImage(event,'avatarPreview')">
                            <img id="avatarPreview" class="hidden" style="margin-top:14px;width:96px;height:96px;border-radius:50%;object-fit:cover;box-shadow:var(--shadow-md);" alt="">
                            @error('user_avatar')<span class="field__error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>

                <div style="margin-top:34px;display:flex;flex-wrap:wrap;gap:12px;align-items:center;">
                    <button type="submit" class="btn btn--gold"><i class="fa-solid fa-rocket"></i> Create Institute</button>
                    <span style="font-size:13px;color:var(--ink-400);">Fields marked * are required. Use a password you will remember — you can change it later.</span>
                </div>
            </form>
        </div>
    </section>

    <script>
        function previewImage(event, id) {
            var file = event.target.files[0];
            var preview = document.getElementById(id);
            if (file && preview) {
                preview.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
            }
        }
    </script>
@endsection
