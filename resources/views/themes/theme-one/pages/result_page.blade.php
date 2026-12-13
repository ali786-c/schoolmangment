@extends('themes.theme-one.layouts.app')

@section('title', 'Exam Result — ' . $siteName)

@section('content')
    @include('themes.theme-one.partials.page-hero', [
        'pageTitle' => 'Exam Result',
        'pageLede' => 'Search your result by class and roll number (or scan the QR code on the slip) to see your full report.',
        'crumb' => 'Exam Result',
    ])

    <section class="section">
        <div class="wrap" style="max-width: 940px;">

            {{-- SEARCH FORM --}}
            <div class="form-card" data-reveal>
                <span class="eyebrow">Result Search</span>
                <h2 class="section-title" style="font-size: 1.9rem;">Find your result</h2>
                <p class="section-lede" style="margin: 10px 0 24px;">
                    Use the class and roll number you were given at admission, or enter the QR code.
                </p>

                <form method="GET" action="{{ request()->url() }}" class="form-grid">
                    <div class="field">
                        <label for="result-class">Class <span class="req">*</span></label>
                        <select id="result-class" name="class_id" required>
                            <option value="">Select Class</option>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}"
                                    {{ (string) request('class_id') === (string) $class->id ? 'selected' : '' }}>
                                    {{ $class->class_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="result-roll">Roll Number</label>
                        <input id="result-roll" type="text" name="roll_no" value="{{ request('roll_no') }}"
                            placeholder="e.g. 1">
                    </div>

                    <div class="field">
                        <label for="result-qr">QR Code</label>
                        <input id="result-qr" type="text" name="qr_code" value="{{ request('qr_code') }}"
                            placeholder="Scan or paste QR">
                    </div>

                    <div class="field">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn--navy btn--block">
                            <i class="fa-solid fa-magnifying-glass"></i> Search Result
                        </button>
                    </div>
                </form>
            </div>

            @if (!empty($student))

                @php
                    $resultImage =
                        $institute?->logo && file_exists(public_path('storage/institute/' . $institute->logo))
                            ? asset('storage/institute/' . $institute->logo)
                            : $crestUrl;
                @endphp

                <div class="result-slip" style="margin-top: 34px;" data-reveal>
                    <div class="result-slip__head">
                        <div>
                            <h2>{{ $siteName }}</h2>
                            <p>Academic Transcript &amp; Result Sheet</p>
                        </div>
                        <div style="width: 74px; height: 74px; flex: 0 0 74px;">
                            <img src="{{ $resultImage }}" alt="{{ $siteName }}"
                                style="width: 100%; height: 100%; object-fit: contain;">
                        </div>
                    </div>

                    <div class="result-slip__body" style="padding: 28px 30px 30px;">
                        <div class="form-grid result-meta" style="margin-bottom: 24px;">
                            <div class="info-tile" style="margin: 0;">
                                <i class="fa-solid fa-user"></i>
                                <div>
                                    <h4>Student</h4>
                                    <p>
                                        {{ $student->first_name ?? '' }} {{ $student->last_name ?? '' }}
                                    </p>
                                </div>
                            </div>

                            <div class="info-tile" style="margin: 0;">
                                <i class="fa-solid fa-id-card"></i>
                                <div>
                                    <h4>Admission No</h4>
                                    <p>{{ $student->admission_no ?? '—' }}</p>
                                </div>
                            </div>

                            <div class="info-tile" style="margin: 0;">
                                <i class="fa-solid fa-chalkboard-user"></i>
                                <div>
                                    <h4>Class / Section</h4>
                                    <p>
                                        {{ $student->studentSession?->class?->class_name ?? '—' }}
                                        / {{ $student->studentSession?->section?->section_name ?? '—' }}
                                    </p>
                                </div>
                            </div>

                            <div class="info-tile" style="margin: 0;">
                                <i class="fa-solid fa-list-ol"></i>
                                <div>
                                    <h4>Roll No</h4>
                                    <p>{{ $student->studentSession?->roll ?? '—' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="table-scroll">                            <table class="data-table">
                            <colgroup><col><col><col><col><col></colgroup>
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Subject</th>
                                    <th>Total</th>
                                    <th>Grade</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($results as $mark)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $mark->subject?->subject_name ?? 'Subject' }}</td>
                                        <td>{{ number_format((float) ($mark->total_marks ?? 0), 2) }}@if (!empty($mark->max_marks)) <span class="marks-max">/ {{ $mark->max_marks }}</span>@endif</td>
                                        <td>{{ $mark->grade ?? '—' }}</td>
                                        <td>
                                            @if ((int) ($mark->total_marks ?? 0) >= 33)
                                                <span class="badge badge--ok">PASSED</span>
                                            @else
                                                <span class="badge badge--bad">FAILED</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" style="text-align: center; color: var(--ink-400);">
                                            No marks are recorded for this student yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        </div>

                        <div class="form-grid result-summary" style="margin-top: 24px;">
                            <div class="info-tile" style="margin: 0;">
                                <i class="fa-solid fa-calculator"></i>
                                <div>
                                    <h4>Total Marks</h4>
                                    <p>{{ $summary['total_marks'] ?? 0 }}</p>
                                </div>
                            </div>

                            <div class="info-tile" style="margin: 0;">
                                <i class="fa-solid fa-chart-line"></i>
                                <div>
                                    <h4>Average</h4>
                                    <p>{{ number_format((float) ($summary['average'] ?? 0), 2) }}%</p>
                                </div>
                            </div>

                            <div class="info-tile" style="margin: 0;">
                                <i class="fa-solid fa-graduation-cap"></i>
                                <div>
                                    <h4>Final Grade</h4>
                                    <p>{{ $summary['grade'] ?? '—' }} · GPA {{ $summary['gpa'] ?? '—' }}</p>
                                </div>
                            </div>

                            <div class="info-tile" style="margin: 0;">
                                <i class="fa-solid fa-circle-check"></i>
                                <div>
                                    <h4>Result</h4>
                                    <p><span class="badge {{ strtoupper($summary['status'] ?? '') === 'PASSED' ? 'badge--ok' : 'badge--bad' }}">{{ strtoupper($summary['status'] ?? '—') }}</span></p>
                                </div>
                            </div>
                        </div>

                        <div style="margin-top: 28px; display: flex; flex-wrap: wrap; gap: 12px;">
                            <a href="{{ route('result.pdf', $student->id) }}" class="btn btn--gold">
                                <i class="fa-solid fa-file-pdf"></i> Download PDF
                            </a>
                            <a href="{{ route('result-page') }}" class="btn btn--outline-dark btn--sm">
                                <i class="fa-solid fa-rotate-right"></i> Search Another
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <div class="empty-state" style="background: var(--white); border: 1px solid var(--line); border-radius: var(--radius); margin-top: 34px;">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <h3>No result found</h3>
                    <p>
                        Please check the class and roll number, or ask the office to confirm your
                        roll number. If you were searching with a QR code, make sure it was entered
                        completely.
                    </p>
                </div>
            @endif

            <div style="margin-top: 28px; text-align: center;">
                <a href="{{ url('/') }}" class="btn btn--outline-dark btn--sm">
                    <i class="fa-solid fa-home"></i> Back to Home
                </a>
            </div>
        </div>
    </section>
@endsection
