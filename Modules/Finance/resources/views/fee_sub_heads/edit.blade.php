@extends('layouts.backend')

@section('page_title_breadcrumb')
    {{ _lang('Edit Fee Sub Head') }}
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-6">
            <div class="card card-default">
                <div class="card-header">
                    <div class="card-title">
                        {{ _lang('Update Fee Sub Head') }}
                    </div>
                </div>

                <div class="card-body">
                    <form action="{{ route('fee-sub-head.update', $fee_sub_head->id) }}" method="post"
                        autocomplete="off">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label class="control-label my-2">{{ _lang('Name') }}</label>
                            <input type="text" class="form-control" name="name"
                                value="{{ old('name', $fee_sub_head->name) }}" required>

                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label class="control-label my-2">{{ _lang('Serial') }}</label>
                            <input type="number" class="form-control" name="serial"
                                value="{{ old('serial', $fee_sub_head->serial) }}">
                        </div>

                        <button type="submit" class="btn btn-primary">
                            {{ _lang('Update') }}
                        </button>
                        <a href="{{ route('fee-head.index') }}" class="btn btn-light">
                            {{ _lang('Cancel') }}
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
