@extends('themes.theme-one.layouts.app')

@section('title', 'Admission — ' . $siteName)

@section('content')
    @include('themes.theme-one.partials.page-hero', [
        'pageTitle' => 'Admission Form',
        'pageLede' => 'Tell us a little about your child and we will call you to complete the admission and collect the documents.',
        'crumb' => 'Admission',
    ])

    <section class="section">
        <div class="wrap" style="max-width: 860px;">

            @if (session('success'))
                <div class="alert alert--success">
                    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert--error">
                    <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
                </div>
            @endif

            <form id="admissionForm" action="{{ route('admission-form-submit') }}" method="POST"
                enctype="multipart/form-data" class="form-card">
                @csrf

                <div class="form-section">
                    <h2 class="form-section__title">
                        <span>1</span> Student Information
                    </h2>

                    <div class="form-grid">
                        <div class="field">
                            <label for="first_name">First Name <span class="req">*</span></label>
                            <input id="first_name" type="text" name="first_name" value="{{ old('first_name') }}"
                                required placeholder="Child's first name">
                            @error('first_name')
                                <span class="field__error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="last_name">Last Name</label>
                            <input id="last_name" type="text" name="last_name" value="{{ old('last_name') }}"
                                placeholder="Child's last name">
                            @error('last_name')
                                <span class="field__error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="email">Email</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}"
                                placeholder="parent@example.com">
                            @error('email')
                                <span class="field__error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="phone">Mobile <span class="req">*</span></label>
                            <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required
                                placeholder="03xx xxxxxxx">
                            @error('phone')
                                <span class="field__error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="birthday">Date of Birth</label>
                            <input id="birthday" type="date" name="birthday" value="{{ old('birthday') }}">
                            @error('birthday')
                                <span class="field__error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="gender">Gender</label>
                            <select id="gender" name="gender">
                                <option value="">Select</option>
                                <option value="Male" @if (old('gender') == 'Male') selected @endif>Male</option>
                                <option value="Female" @if (old('gender') == 'Female') selected @endif>Female</option>
                            </select>
                            @error('gender')
                                <span class="field__error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h2 class="form-section__title">
                        <span>2</span> Academic Information
                    </h2>

                    <div class="form-grid">
                        <div class="field">
                            <label for="class_id">Applying Class <span class="req">*</span></label>
                            <select id="class_id" name="class_id" required>
                                <option value="">Select Class</option>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}"
                                        @if ((string) old('class_id') === (string) $class->id) selected @endif>
                                        {{ $class->class_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('class_id')
                                <span class="field__error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="previous_school">Previous School</label>
                            <input id="previous_school" type="text" name="previous_school"
                                value="{{ old('previous_school') }}" placeholder="Name of previous school">
                        </div>

                        <div class="field">
                            <label for="previous_class">Previous Class</label>
                            <input id="previous_class" type="text" name="previous_class"
                                value="{{ old('previous_class') }}" placeholder="e.g. Class 4">
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h2 class="form-section__title">
                        <span>3</span> Guardian / Parent
                    </h2>

                    <div class="form-grid">
                        <div class="field">
                            <label for="guardian_name">Guardian Name</label>
                            <input id="guardian_name" type="text" name="guardian_name"
                                value="{{ old('guardian_name') }}" placeholder="Full name">
                        </div>

                        <div class="field">
                            <label for="guardian_phone">Guardian Mobile</label>
                            <input id="guardian_phone" type="text" name="guardian_phone"
                                value="{{ old('guardian_phone') }}" placeholder="03xx xxxxxxx">
                        </div>

                        <div class="field">
                            <label for="guardian_email">Guardian Email</label>
                            <input id="guardian_email" type="email" name="guardian_email"
                                value="{{ old('guardian_email') }}" placeholder="parent@example.com">
                        </div>

                        <div class="field">
                            <label for="guardian_relation">Relation to Student</label>
                            <input id="guardian_relation" type="text" name="guardian_relation"
                                value="{{ old('guardian_relation') }}" placeholder="Father / Mother / Guardian">
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h2 class="form-section__title">
                        <span>4</span> Address &amp; Documents
                    </h2>

                    <div class="form-grid">
                        <div class="field field--full">
                            <label for="address">Address</label>
                            <textarea id="address" name="address"
                                placeholder="House, road, town, city">{{ old('address') }}</textarea>
                        </div>

                        <div class="field field--full">
                            <label for="message">Anything the office should know?</label>
                            <textarea id="message" name="message"
                                placeholder="Allergies, transport needs, previous records…">{{ old('message') }}</textarea>
                        </div>

                        <div class="field field--full">
                            <label for="image">Student Photo (optional)</label>
                            <input id="image" type="file" name="image" accept="image/*">
                            <span style="font-size: 12.5px; color: var(--ink-400);">
                                JPG or PNG, ideally 400 × 400.
                            </span>
                            @error('image')
                                <span class="field__error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div style="margin-top: 30px; display: flex; flex-wrap: wrap; gap: 12px; align-items: center;">
                    <button type="submit" class="btn btn--gold">
                        <i class="fa-solid fa-paper-plane"></i> Submit Admission Request
                    </button>
                    <span style="font-size: 13px; color: var(--ink-400);">
                        Fields marked * are required. The office usually replies within one working day.
                    </span>
                </div>
            </form>
        </div>
    </section>
@endsection
