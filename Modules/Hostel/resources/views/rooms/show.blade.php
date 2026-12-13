@extends('layouts.backend')

@section('page_title_breadcrumb')
    {{ _lang('Room Details') }}
@endsection

@section('create-button')
    <a href="{{ route('rooms.index') }}" class="btn btn-sm fw-bold btn-light">
        {{ _lang('Rooms') }}
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th width="30%">{{ _lang('Room Number') }}</th>
                        <td>{{ $room->room_number }}</td>
                    </tr>
                    <tr>
                        <th>{{ _lang('Hostel Category') }}</th>
                        <td>{{ $room->hostelCategory?->standard ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>{{ _lang('Capacity') }}</th>
                        <td>{{ $room->capacity }}</td>
                    </tr>
                    <tr>
                        <th>{{ _lang('Beds') }}</th>
                        <td>{{ $room->beds->count() }}</td>
                    </tr>
                </tbody>
            </table>

            <a href="{{ route('rooms.edit', $room->id) }}" class="btn btn-warning">
                {{ _lang('Edit') }}
            </a>
            <a href="{{ route('rooms.index') }}" class="btn btn-light">
                {{ _lang('Back') }}
            </a>
        </div>
    </div>
@endsection
