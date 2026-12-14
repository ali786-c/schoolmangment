@extends('layouts.backend')

@section('page_title_breadcrumb')
    {{ _lang('Plan amounts') }} — {{ $plan->name }}
@endsection

@section('content')
    <div class="alert alert-info d-flex align-items-center mb-5">
        <i class="fa-solid fa-circle-info fs-2 text-info me-3"></i>
        <div>{{ _lang('Leave an amount empty to skip that fee item for this plan. Each month has its own row, so each month can have its own amount.') }}</div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">{{ $plan->name }} · {{ $plan->class?->class_name }}</h3>
            <a href="{{ route('fee-setup.index') }}" class="btn btn-sm btn-light">{{ _lang('Back') }}</a>
        </div>
        <form method="post" action="{{ route('fee-setup.plan-items.save', $plan->id) }}">
            @csrf
            <div class="card-body table-responsive">
                <table class="table table-row-dashed align-middle">
                    <thead>
                        <tr class="fw-bold text-muted">
                            <th>{{ _lang('Fee item') }}</th>
                            <th>{{ _lang('Type') }}</th>
                            <th>{{ _lang('Default amount') }}</th>
                            <th width="160">{{ _lang('Amount for this plan') }}</th>
                            <th width="120">{{ _lang('Optional') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $item)
                            @php($current = $planItems->get($item->id))
                            <tr>
                                <td>{{ $item->name }}</td>
                                <td>
                                    <span class="badge bg-{{ $item->type === 'monthly' ? 'primary' : 'info' }}">
                                        {{ $item->type === 'monthly' ? _lang('Monthly') : _lang('One time') }}
                                    </span>
                                </td>
                                <td>{{ format_currency($item->amount) }}</td>
                                <td>
                                    <input type="number" step="0.01" min="0" class="form-control"
                                        name="amount[{{ $item->id }}]"
                                        value="{{ $current ? $current->amount : '' }}"
                                        placeholder="{{ number_format($item->amount, 2, '.', '') }}">
                                </td>
                                <td>
                                    <input type="checkbox" class="form-check-input" name="optional[{{ $item->id }}]"
                                        value="1" {{ $current && $current->is_optional ? 'checked' : '' }}>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">{{ _lang('No fee item yet. Create items first.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">{{ _lang('Save amounts') }}</button>
            </div>
        </form>
    </div>
@endsection
