@extends('layouts.backend')

@section('page_title_breadcrumb')
    Plan Details
@endsection

@section('create-button')
    <a href="{{ route('plans.index') }}" class="btn btn-sm fw-bold btn-light">
        Plan List
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">

            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th width="30%">Name</th>
                        <td>{{ $plan->name }}</td>
                    </tr>
                    <tr>
                        <th>Price</th>
                        <td>{{ $plan->price }}</td>
                    </tr>
                    <tr>
                        <th>Student Limit</th>
                        <td>{{ $plan->student_limit }}</td>
                    </tr>
                    <tr>
                        <th>Branch Limit</th>
                        <td>{{ $plan->branch_limit }}</td>
                    </tr>
                    <tr>
                        <th>Duration Days</th>
                        <td>{{ $plan->duration_days }}</td>
                    </tr>
                    <tr>
                        <th>Free</th>
                        <td>
                            {!! $plan->is_free
                                ? '<span class="badge bg-success">Yes</span>'
                                : '<span class="badge bg-danger">No</span>' !!}
                        </td>
                    </tr>
                    <tr>
                        <th>Custom Plan</th>
                        <td>
                            {!! $plan->is_custom
                                ? '<span class="badge bg-success">Yes</span>'
                                : '<span class="badge bg-danger">No</span>' !!}
                        </td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            {!! $plan->status == 1
                                ? '<span class="badge bg-success">Active</span>'
                                : '<span class="badge bg-danger">Inactive</span>' !!}
                        </td>
                    </tr>
                    <tr>
                        <th>Description</th>
                        <td>{{ $plan->description }}</td>
                    </tr>
                    <tr>
                        <th>Created At</th>
                        <td>{{ $plan->created_at }}</td>
                    </tr>
                </tbody>
            </table>

            <a href="{{ route('plans.edit', $plan->id) }}" class="btn btn-warning">
                Edit
            </a>
            <a href="{{ route('plans.index') }}" class="btn btn-light">
                Back
            </a>

        </div>
    </div>
@endsection
