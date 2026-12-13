@extends('layouts.backend')

@section('page_title_breadcrumb')
    {{ _lang('Role with Permissions') }}
@endsection

@section('create-button')
    <a href="{{ route('roles.index') }}" class="btn btn-sm fw-bold btn-light">
        {{ _lang('Role List') }}
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">

            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th width="30%">{{ _lang('Role Name') }}</th>
                        <td>{{ $role->name }}</td>
                    </tr>
                    <tr>
                        <th>{{ _lang('Guard') }}</th>
                        <td>{{ $role->guard_name }}</td>
                    </tr>
                    @if (array_key_exists('description', $role->getAttributes()))
                        <tr>
                            <th>{{ _lang('Description') }}</th>
                            <td>{{ $role->description }}</td>
                        </tr>
                    @endif
                    <tr>
                        <th>{{ _lang('Created At') }}</th>
                        <td>{{ $role->created_at }}</td>
                    </tr>
                </tbody>
            </table>

            <h5 class="mt-5 mb-3">{{ _lang('Permissions') }}</h5>

            <div class="d-flex flex-wrap gap-2">
                @forelse ($role->permissions as $permission)
                    <span class="badge bg-info text-white">
                        {{ $permission->name }}
                    </span>
                @empty
                    <span class="text-muted">{{ _lang('No_Data_Found') }}</span>
                @endforelse
            </div>

            <div class="mt-5">
                <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-warning">
                    {{ _lang('Edit') }}
                </a>
                <a href="{{ route('roles.index') }}" class="btn btn-light">
                    {{ _lang('Back') }}
                </a>
            </div>

        </div>
    </div>
@endsection
