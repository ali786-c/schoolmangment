@extends('layouts.backend')

@section('page_title_breadcrumb')
    {{ _lang('Phone Book Category') }}
@endsection

@section('create-button')
    <a href="{{ route('phone-book-category.index') }}" class="btn btn-sm fw-bold btn-light">
        {{ _lang('Phone Book Category List') }}
    </a>
@endsection

@section('content')
    <div class="card card-default">
        <div class="card-body">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th width="30%">{{ _lang('Category Title') }}</th>
                        <td>{{ $phoneBookCategory->name }}</td>
                    </tr>
                    <tr>
                        <th>{{ _lang('Description') }}</th>
                        <td>{{ $phoneBookCategory->description }}</td>
                    </tr>
                </tbody>
            </table>

            <a href="{{ route('phone-book-category.edit', $phoneBookCategory->id) }}" class="btn btn-warning">
                {{ _lang('Edit') }}
            </a>
            <a href="{{ route('phone-book-category.index') }}" class="btn btn-light">
                {{ _lang('Back') }}
            </a>
        </div>
    </div>
@endsection
