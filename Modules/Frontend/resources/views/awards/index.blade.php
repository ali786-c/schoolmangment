@extends('layouts.backend')

@section('page_title_breadcrumb')
    {{ _lang('Awards — Student/Teacher of the Month & Year') }}
@endsection

@section('create-button')
    <a href="{{ route('awards.create') }}" class="btn btn-sm fw-bold btn-primary">
        {{ _lang('Add New') }}
    </a>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-12">

            <div class="table-responsive">
                <table class="table align-middle table-row-dashed fs-6 gy-5 data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Photo</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Subtitle</th>
                            <th>Period</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($awards as $item)
                            <tr>
                                <td>{{ $item->id }}</td>

                                <td>
                                    @if ($item->photo && file_exists(public_path('storage/awards/' . $item->photo)))
                                        <img src="{{ asset('storage/awards/' . $item->photo) }}" width="44" height="44"
                                            style="object-fit: cover; border-radius: 8px;">
                                    @else
                                        <img src="{{ asset('images/no-image.png') }}" width="44" height="44"
                                            style="object-fit: cover; border-radius: 8px;">
                                    @endif
                                </td>

                                <td>{{ $item->name }}</td>

                                <td>{{ $categories[$item->category] ?? $item->category }}</td>

                                <td>{{ $item->subtitle ?: '—' }}</td>

                                <td>{{ $item->period_label ?: '—' }}</td>

                                <td>
                                    @if ($item->status)
                                        <span class="badge badge-light-success">Active</span>
                                    @else
                                        <span class="badge badge-light-danger">Hidden</span>
                                    @endif
                                </td>

                                <td>
                                    <form action="{{ route('awards.destroy', $item->id) }}" method="POST">
                                        <a href="{{ route('awards.edit', $item->id) }}"
                                            class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm"
                                            onclick="return confirm('Delete this award?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    No awards yet. Click "Add New" to add Student/Teacher of the Month or Year.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>
@endsection
