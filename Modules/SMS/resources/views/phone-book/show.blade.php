@extends('layouts.backend')

@section('page_title_breadcrumb')
    {{ _lang('Phone Book') }}
@endsection

@section('create-button')
    <a href="{{ route('phone-book.index') }}" class="btn btn-sm fw-bold btn-light">
        {{ _lang('Phone Book List') }}
    </a>
@endsection

@section('content')
    <div class="card card-default">
        <div class="card-body">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th width="30%">{{ _lang('Contact Name') }}</th>
                        <td>{{ $phoneBook->name }}</td>
                    </tr>
                    <tr>
                        <th>{{ _lang('Contact Number') }}</th>
                        <td>{{ $phoneBook->phone }}</td>
                    </tr>
                    <tr>
                        <th>{{ _lang('Contact Category') }}</th>
                        <td>{{ $phoneBook->category?->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>{{ _lang('Class') }}</th>
                        <td>{{ $phoneBook->class?->class_name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>{{ _lang('Section') }}</th>
                        <td>{{ $phoneBook->section?->section_name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>{{ _lang('Note') }}</th>
                        <td>{{ $phoneBook->note }}</td>
                    </tr>
                </tbody>
            </table>

            <a href="{{ route('phone-book.edit', $phoneBook->id) }}" class="btn btn-warning">
                {{ _lang('Edit') }}
            </a>
            <a href="{{ route('phone-book.index') }}" class="btn btn-light">
                {{ _lang('Back') }}
            </a>
        </div>
    </div>
@endsection
