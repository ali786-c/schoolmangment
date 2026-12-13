<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Academic Transcript &amp; Result Sheet</title>

    <style>
        @page {
            size: A4;
            margin: 14mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            background: #fff;
            color: #1a2433;
            margin: 0;
            font-size: 13px;
            line-height: 1.45;
        }

        .sheet {
            border: 1px solid #d9dee3;
            border-radius: 10px;
            overflow: hidden;
        }

        /* ---------- Header band (navy) ---------- */
        table.head-band {
            width: 100%;
            border-collapse: collapse;
            background: #0b2138;
            color: #fff;
        }

        table.head-band td {
            padding: 18px 22px;
            vertical-align: middle;
        }

        .brand-cell { width: 68%; }
        .doc-cell { width: 32%; text-align: right; }

        .brand-logo {
            width: 52px;
            height: 52px;
            vertical-align: middle;
        }

        .brand-name {
            display: inline-block;
            vertical-align: middle;
            margin-left: 12px;
        }

        .brand-name .name {
            font-size: 19px;
            font-weight: bold;
            letter-spacing: .01em;
            display: block;
        }

        .brand-name .tag {
            font-size: 10px;
            letter-spacing: .22em;
            color: #d8b64a;
            text-transform: uppercase;
            display: block;
            margin-top: 3px;
        }

        .doc-title {
            font-size: 13px;
            font-weight: bold;
            letter-spacing: .16em;
            text-transform: uppercase;
            color: #fff;
            display: block;
        }

        .doc-sub {
            font-size: 11px;
            color: rgba(255, 255, 255, .65);
            display: block;
            margin-top: 4px;
        }

        /* ---------- Body ---------- */
        .body { padding: 22px 22px 6px; }

        .section-label {
            font-size: 10.5px;
            font-weight: bold;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: #b08a1e;
            margin: 0 0 10px;
        }

        /* ---------- Student info ---------- */
        table.info {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            border: 1px solid #d9dee3;
            border-radius: 8px;
            margin-bottom: 24px;
        }

        table.info th,
        table.info td {
            padding: 10px 14px;
            font-size: 13px;
            vertical-align: middle;
            border-bottom: 1px solid #eef0f2;
            text-align: left;
        }

        table.info tr:last-child th,
        table.info tr:last-child td { border-bottom: 0; }

        table.info th {
            width: 17%;
            background: #f8f6f0;
            color: #5b6672;
            font-size: 10.5px;
            letter-spacing: .1em;
            text-transform: uppercase;
            font-weight: bold;
        }

        table.info td { width: 33%; font-weight: bold; color: #16222f; }
        table.info td.muted { font-weight: normal; color: #5b6672; }

        .photo-cell { width: 92px; text-align: center; }

        .photo {
            width: 76px;
            height: 92px;
            border: 1px solid #d9dee3;
            border-radius: 8px;
            object-fit: cover;
        }

        .photo-initials {
            width: 76px;
            height: 92px;
            border: 1px solid #e3d3a1;
            border-radius: 8px;
            background: #f8f6f0;
            color: #0b2138;
            font-size: 22px;
            font-weight: bold;
            line-height: 92px;
            text-align: center;
        }

        /* ---------- Marks ---------- */
        table.marks {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            border: 1px solid #d9dee3;
            border-radius: 8px;
            margin-bottom: 24px;
        }

        table.marks th,
        table.marks td {
            padding: 10px 12px;
            font-size: 13px;
            border-bottom: 1px solid #eef0f2;
            vertical-align: middle;
        }

        table.marks thead th {
            background: #0b2138;
            color: #fff;
            font-size: 10.5px;
            letter-spacing: .12em;
            text-transform: uppercase;
            font-weight: bold;
            text-align: center;
            border-bottom: 0;
        }

        table.marks thead th.subject-col { text-align: left; }

        table.marks td { text-align: center; }
        table.marks td.subject { text-align: left; font-weight: bold; color: #16222f; }
        table.marks tbody tr.alt td { background: #faf9f6; }
        table.marks tbody tr:last-child td { border-bottom: 0; }

        .marks-max { color: #8a94a0; font-size: 11px; font-weight: normal; }

        .pill {
            display: inline-block;
            min-width: 74px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: bold;
            letter-spacing: .08em;
            text-align: center;
        }

        .pill--pass { background: #e6f4ea; color: #1f6b31; border: 1px solid #bfe3c4; }
        .pill--fail { background: #fdeeee; color: #97231f; border: 1px solid #f3c9c9; }

        .empty-row td {
            text-align: center;
            color: #8a94a0;
            padding: 18px 12px;
        }

        /* ---------- Summary ---------- */
        table.summary {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 8px;
        }

        table.summary td {
            width: 25%;
            border: 1px solid #d9dee3;
            border-radius: 8px;
            background: #fbfaf7;
            padding: 14px 10px;
            text-align: center;
            vertical-align: middle;
        }

        .summary-label {
            font-size: 10px;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: #8a94a0;
            font-weight: bold;
            display: block;
            margin-bottom: 6px;
        }

        .summary-value {
            font-size: 17px;
            font-weight: bold;
            color: #0b2138;
            display: block;
        }

        /* ---------- Signatures ---------- */
        table.signatures {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-top: 44px;
        }

        table.signatures td {
            width: 33.33%;
            padding: 0 18px;
            text-align: center;
            vertical-align: bottom;
        }

        .sig-line {
            border-top: 1px solid #16222f;
            padding-top: 8px;
            font-size: 11.5px;
            color: #5b6672;
            font-weight: bold;
            letter-spacing: .04em;
        }

        /* ---------- Footer ---------- */
        .foot {
            margin-top: 26px;
            background: #0b2138;
            color: rgba(255, 255, 255, .75);
            text-align: center;
            font-size: 10.5px;
            padding: 12px 16px;
            letter-spacing: .04em;
        }
    </style>
</head>

<body>

    @php
        $schoolName = $institute->institute_name ?? 'Al Islam Educational Complex';
        $schoolTagline = $institute->address ?? 'Sharifabad, Islamabad';

        $logoPath = !empty($institute?->logo) ? public_path('storage/institute/' . $institute->logo) : null;
        $logoUrl = $logoPath && file_exists($logoPath) ? asset('storage/institute/' . $institute->logo) : asset('assets/theme/crest.svg');

        $photoPath = !empty($student->photo) ? public_path(ltrim((string) $student->photo, '/')) : null;
        $photoUrl = $photoPath && file_exists($photoPath) ? asset(ltrim((string) $student->photo, '/')) : null;
        $initials = strtoupper(substr(trim((string) ($student->first_name ?? '')), 0, 1) . substr(trim((string) ($student->last_name ?? '')), 0, 1));

        $examName = $results->first()?->exam?->name ?? '—';
        $status = strtoupper($summary['status'] ?? 'PASSED');
    @endphp

    <div class="sheet">

        {{-- HEADER --}}
        <table class="head-band">
            <tr>
                <td class="brand-cell">
                    <img class="brand-logo" src="{{ $logoUrl }}" alt="">
                    <span class="brand-name">
                        <span class="name">{{ $schoolName }}</span>
                        <span class="tag">{{ $schoolTagline }}</span>
                    </span>
                </td>
                <td class="doc-cell">
                    <span class="doc-title">Result Sheet</span>
                    <span class="doc-sub">Academic Transcript</span>
                </td>
            </tr>
        </table>

        <div class="body">

            {{-- STUDENT INFO --}}
            <p class="section-label">Student Information</p>

            <table class="info">
                <colgroup>
                    <col style="width: 92px">
                    <col style="width: 17%">
                    <col style="width: 33%">
                    <col style="width: 17%">
                    <col style="width: 33%">
                </colgroup>
                <tbody>
                    <tr>
                        <td class="photo-cell" rowspan="2">
                            @if ($photoUrl)
                                <img class="photo" src="{{ $photoUrl }}" alt="">
                            @else
                                <div class="photo-initials">{{ $initials ?: '—' }}</div>
                            @endif
                        </td>
                        <th>Student Name</th>
                        <td>{{ trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? '')) ?: '—' }}</td>
                        <th>Roll No</th>
                        <td>{{ $student->studentSession?->roll ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th>Class / Section</th>
                        <td>
                            {{ $student->studentSession?->class?->class_name ?? '—' }}
                            / {{ $student->studentSession?->section?->section_name ?? '—' }}
                        </td>
                        <th>Exam</th>
                        <td>{{ $examName }}</td>
                    </tr>
                    <tr>
                        <td></td>
                        <th>Admission No</th>
                        <td>{{ $student->admission_no ?? '—' }}</td>
                        <th>Father Name</th>
                        <td class="muted">{{ $student->father_name ?? '—' }}</td>
                    </tr>
                </tbody>
            </table>

            {{-- MARKS --}}
            <p class="section-label">Marks Sheet</p>

            <table class="marks">
                <colgroup>
                    <col style="width: 8%">
                    <col style="width: 34%">
                    <col style="width: 20%">
                    <col style="width: 14%">
                    <col style="width: 12%">
                    <col style="width: 12%">
                </colgroup>
                <thead>
                    <tr>
                        <th>SL</th>
                        <th class="subject-col">Subject</th>
                        <th>Marks</th>
                        <th>Grade</th>
                        <th>GPA</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($results as $i => $mark)
                        <tr class="{{ $i % 2 === 1 ? 'alt' : '' }}">
                            <td>{{ $i + 1 }}</td>
                            <td class="subject">{{ $mark->subject?->subject_name ?? 'Subject' }}</td>
                            <td>
                                {{ number_format((float) ($mark->total_marks ?? 0), 2) }}@if (!empty($mark->max_marks))
                                    <span class="marks-max">/ {{ $mark->max_marks }}</span>
                                @endif
                            </td>
                            <td>{{ $mark->grade ?? '—' }}</td>
                            <td>{{ $mark->grade_point ?? '—' }}</td>
                            <td>
                                @if ((float) ($mark->total_marks ?? 0) >= 33)
                                    <span class="pill pill--pass">PASSED</span>
                                @else
                                    <span class="pill pill--fail">FAILED</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr class="empty-row">
                            <td colspan="6">No marks are recorded for this student yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- SUMMARY --}}
            <p class="section-label">Summary</p>

            <table class="summary">
                <tr>
                    <td>
                        <span class="summary-label">Total Marks</span>
                        <span class="summary-value">{{ $summary['total_marks'] ?? 0 }}</span>
                    </td>
                    <td>
                        <span class="summary-label">Average</span>
                        <span class="summary-value">{{ number_format((float) ($summary['average'] ?? 0), 2) }}%</span>
                    </td>
                    <td>
                        <span class="summary-label">Final Grade</span>
                        <span class="summary-value">
                            {{ $summary['grade'] ?? '—' }} · GPA {{ $summary['gpa'] ?? '—' }}
                        </span>
                    </td>
                    <td>
                        <span class="summary-label">Result</span>
                        <span class="pill {{ $status === 'PASSED' ? 'pill--pass' : 'pill--fail' }}">{{ $status }}</span>
                    </td>
                </tr>
            </table>

            {{-- SIGNATURES --}}
            <table class="signatures">
                <tr>
                    <td><div class="sig-line">Class Teacher</div></td>
                    <td><div class="sig-line">Exam Controller</div></td>
                    <td><div class="sig-line">Principal</div></td>
                </tr>
            </table>

        </div>

        <div class="foot">
            This is a computer generated result sheet. Generated on {{ now()->format('d M Y') }} — {{ $schoolName }}
        </div>

    </div>

</body>

</html>
