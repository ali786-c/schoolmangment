@extends('layouts.backend')

@section('page_title_breadcrumb')
    {{ _lang('Collect Fee Payment') }}
@endsection

@section('content')
    <div class="card mb-5">
        <div class="card-header"><h3 class="card-title">{{ _lang('Find a student') }}</h3></div>
        <form method="get" action="{{ route('fee-collect.index') }}">
            <div class="card-body row align-items-end">
                <div class="col-lg-4 mb-3">
                    <label class="fw-bold my-2">{{ _lang('Class') }}</label>
                    <select name="class_id" class="form-select" required>
                        <option value="">{{ _lang('--Select--') }}</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}" {{ $classId == $class->id ? 'selected' : '' }}>{{ $class->class_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-4 mb-3">
                    <label class="fw-bold my-2">{{ _lang('Section') }}</label>
                    <select name="section_id" class="form-select" required>
                        <option value="">{{ _lang('--Select--') }}</option>
                        @foreach ($sections as $section)
                            <option value="{{ $section->id }}" {{ $sectionId == $section->id ? 'selected' : '' }}>{{ $section->section_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-4 mb-3">
                    <button class="btn btn-primary w-100">{{ _lang('Show students') }}</button>
                </div>
            </div>
        </form>
    </div>

    @if ($students->isNotEmpty())
        <div class="card">
            <div class="card-header"><h3 class="card-title">{{ _lang('Students') }}</h3></div>
            <div class="card-body table-responsive">
                <table class="table table-row-dashed align-middle">
                    <thead>
                        <tr class="fw-bold text-muted">
                            <th>{{ _lang('Roll') }}</th>
                            <th>{{ _lang('Name') }}</th>
                            <th class="text-end">{{ _lang('Total due') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $student)
                            <tr>
                                <td>{{ $student->roll }}</td>
                                <td>{{ $student->first_name }} {{ $student->last_name }}</td>
                                <td class="text-end {{ $student->due_total > 0 ? 'text-danger fw-bold' : 'text-success' }}">
                                    {{ format_currency($student->due_total) }}
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('fee-collect.student', $student->id) }}" class="btn btn-sm btn-primary">
                                        {{ $student->due_total > 0 ? _lang('Collect') : _lang('Open') }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection

@section('js-script')
    <script>
        // Section list depends on the class; reload with the chosen class.
        document.querySelector('select[name="class_id"]').addEventListener('change', function () {
            var form = this.closest('form');
            var url = new URL(window.location.href);
            url.searchParams.set('class_id', this.value);
            url.searchParams.delete('section_id');
            window.location.href = url.toString();
        });
    </script>
@endsection
