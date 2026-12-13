@extends('layouts.backend')

@section('page_title_breadcrumb')
    {{ _lang('Add Award') }}
@endsection

@section('create-button')
    <a href="{{ route('awards.index') }}" class="btn btn-sm fw-bold btn-primary">
        {{ _lang('All List') }}
    </a>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-12">

            <form method="POST" action="{{ route('awards.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label>Award Category <span class="text-danger">*</span></label>
                    <select name="category" class="form-control" required>
                        <option value="">Select Category</option>
                        @foreach ($categories as $value => $label)
                            <option value="{{ $value }}" {{ old('category') === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mt-3">
                    <label>Winner Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                </div>

                <div class="form-group mt-3">
                    <label>Subtitle</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle') }}" class="form-control"
                        placeholder="e.g. Class 5 · Section A  /  English Teacher">
                </div>

                <div class="form-group mt-3">
                    <label>Period Label</label>
                    <input type="text" name="period_label" value="{{ old('period_label') }}" class="form-control"
                        placeholder="e.g. November 2026  /  Session 2025–26">
                </div>

                <div class="form-group mt-3">
                    <label>Photo</label>
                    <input type="file" name="photo" class="form-control" accept="image/*">
                    <small class="text-muted">Square photo works best. Leave empty to show initials on the website.</small>
                </div>

                <div class="form-group mt-3">
                    <label>Reason / Description</label>
                    <textarea name="description" class="form-control" rows="3"
                        placeholder="e.g. Consistent academic excellence and helping classmates.">{{ old('description') }}</textarea>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Sort Order</label>
                            <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" class="form-control" min="0">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Active (show on website)</option>
                                <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Hidden</option>
                            </select>
                        </div>
                    </div>
                </div>

                <button class="btn btn-primary mt-3">
                    Save
                </button>

            </form>

        </div>
    </div>
@endsection
