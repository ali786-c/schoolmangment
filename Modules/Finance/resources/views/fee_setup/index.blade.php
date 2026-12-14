@extends('layouts.backend')

@section('page_title_breadcrumb')
    {{ _lang('Fee Setup') }}
@endsection

@section('content')
    <div class="alert alert-primary d-flex align-items-center mb-5">
        <i class="fa-solid fa-circle-info fs-2 text-primary me-3"></i>
        <div>
            {{ _lang('Three steps: create fee items, attach them to a class plan, then set bills running from Invoices.') }}
        </div>
    </div>

    <ul class="nav nav-tabs" id="feeSetupTabs" role="tablist">
        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#tabItems">{{ _lang('1. Fee Items') }}</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tabPlans">{{ _lang('2. Class Plans') }}</a></li>
        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tabWaivers">{{ _lang('3. Student Waivers') }}</a></li>
    </ul>

    <div class="tab-content pt-5">
        {{-- ============ Items ============ --}}
        <div id="tabItems" class="tab-pane fade show active">
            <div class="card mb-5">
                <div class="card-header"><h3 class="card-title">{{ _lang('Add fee item') }}</h3></div>
                <form method="post" action="{{ route('fee-setup.item.store') }}">
                    @csrf
                    <div class="card-body row">
                        <div class="col-lg-4 mb-3">
                            <label class="fw-bold my-2">{{ _lang('Name') }}</label>
                            <input type="text" name="name" class="form-control" placeholder="{{ _lang('January Tuition') }}" required>
                        </div>
                        <div class="col-lg-2 mb-3">
                            <label class="fw-bold my-2">{{ _lang('Type') }}</label>
                            <select name="type" class="form-select" required>
                                <option value="monthly">{{ _lang('Monthly') }}</option>
                                <option value="one_time">{{ _lang('One time') }}</option>
                            </select>
                        </div>
                        <div class="col-lg-2 mb-3">
                            <label class="fw-bold my-2">{{ _lang('Amount') }}</label>
                            <input type="number" step="0.01" min="0" name="amount" class="form-control" required>
                        </div>
                        <div class="col-lg-2 mb-3">
                            <label class="fw-bold my-2">{{ _lang('Due day') }}</label>
                            <input type="number" min="1" max="31" name="due_day" class="form-control" value="10" required>
                        </div>
                        <div class="col-lg-2 mb-3">
                            <label class="fw-bold my-2">{{ _lang('Fine') }}</label>
                            <input type="number" step="0.01" min="0" name="fine_amount" class="form-control" value="0">
                        </div>
                        <div class="col-lg-2 mb-3">
                            <label class="fw-bold my-2">{{ _lang('Fine rule') }}</label>
                            <select name="fine_type" class="form-select">
                                <option value="flat">{{ _lang('Flat after due date') }}</option>
                                <option value="none">{{ _lang('No fine') }}</option>
                            </select>
                        </div>
                        <div class="col-lg-3 mb-3">
                            <label class="fw-bold my-2">{{ _lang('Fee Head (for accounting)') }}</label>
                            <select name="fee_head_id" class="form-select">
                                <option value="">{{ _lang('--None--') }}</option>
                                @foreach ($feeHeads as $head)
                                    <option value="{{ $head->id }}">{{ $head->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-3 mb-3">
                            <label class="fw-bold my-2">{{ _lang('Ledger') }}</label>
                            <select name="ledger_id" class="form-select">
                                <option value="">{{ _lang('--None--') }}</option>
                                @foreach ($ledgers as $ledger)
                                    <option value="{{ $ledger->id }}">{{ $ledger->ledger_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-3 mb-3">
                            <label class="fw-bold my-2">{{ _lang('Fund') }}</label>
                            <select name="fund_id" class="form-select">
                                <option value="">{{ _lang('--None--') }}</option>
                                @foreach ($funds as $fund)
                                    <option value="{{ $fund->id }}">{{ $fund->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-12">
                            <button type="submit" class="btn btn-primary">{{ _lang('Save fee item') }}</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="card-header"><h3 class="card-title">{{ _lang('Fee items') }}</h3></div>
                <div class="card-body table-responsive">
                    <table class="table table-row-dashed align-middle">
                        <thead>
                            <tr class="fw-bold text-muted">
                                <th>{{ _lang('Name') }}</th>
                                <th>{{ _lang('Type') }}</th>
                                <th class="text-end">{{ _lang('Amount') }}</th>
                                <th>{{ _lang('Due day') }}</th>
                                <th class="text-end">{{ _lang('Fine') }}</th>
                                <th>{{ _lang('Status') }}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($items as $item)
                                <tr>
                                    <td>{{ $item->name }}</td>
                                    <td>
                                        <span class="badge bg-{{ $item->type === 'monthly' ? 'primary' : 'info' }}">
                                            {{ $item->type === 'monthly' ? _lang('Monthly') : _lang('One time') }}
                                        </span>
                                    </td>
                                    <td class="text-end">{{ format_currency($item->amount) }}</td>
                                    <td>{{ $item->due_day }}</td>
                                    <td class="text-end">{{ format_currency($item->fine_amount) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $item->status ? 'success' : 'secondary' }}">
                                            {{ $item->status ? _lang('Active') : _lang('Inactive') }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <form method="post" action="{{ route('fee-setup.item.destroy', $item->id) }}"
                                            onsubmit="return confirm('{{ _lang('Are you sure?') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">{{ $item->status ? _lang('Remove') : _lang('Delete') }}</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">{{ _lang('No fee item yet. Add one above.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ============ Plans ============ --}}
        <div id="tabPlans" class="tab-pane fade">
            <div class="card mb-5">
                <div class="card-header"><h3 class="card-title">{{ _lang('Add class plan') }}</h3></div>
                <form method="post" action="{{ route('fee-setup.plan.store') }}">
                    @csrf
                    <div class="card-body row">
                        <div class="col-lg-3 mb-3">
                            <label class="fw-bold my-2">{{ _lang('Plan name') }}</label>
                            <input type="text" name="name" class="form-control" placeholder="{{ _lang('Class 5 - 2026') }}" required>
                        </div>
                        <div class="col-lg-2 mb-3">
                            <label class="fw-bold my-2">{{ _lang('Class') }}</label>
                            <select name="class_id" class="form-select" required>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->class_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 mb-3">
                            <label class="fw-bold my-2">{{ _lang('Section') }}</label>
                            <select name="section_id" class="form-select">
                                <option value="">{{ _lang('All sections') }}</option>
                                @foreach ($sections as $section)
                                    <option value="{{ $section->id }}">{{ $section->section_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 mb-3">
                            <label class="fw-bold my-2">{{ _lang('Group') }}</label>
                            <select name="group_id" class="form-select">
                                <option value="">{{ _lang('All groups') }}</option>
                                @foreach ($groups as $group)
                                    <option value="{{ $group->id }}">{{ $group->group_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 mb-3">
                            <label class="fw-bold my-2">{{ _lang('Category') }}</label>
                            <select name="student_category_id" class="form-select">
                                <option value="">{{ _lang('All categories') }}</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-12">
                            <button type="submit" class="btn btn-primary">{{ _lang('Save plan') }}</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="card-header"><h3 class="card-title">{{ _lang('Plans of this session') }}</h3></div>
                <div class="card-body table-responsive">
                    <table class="table table-row-dashed align-middle">
                        <thead>
                            <tr class="fw-bold text-muted">
                                <th>{{ _lang('Plan') }}</th>
                                <th>{{ _lang('Class') }}</th>
                                <th>{{ _lang('Scope') }}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($plans as $plan)
                                <tr>
                                    <td>{{ $plan->name }}</td>
                                    <td>{{ $plan->class?->class_name }}</td>
                                    <td class="fs-7 text-muted">
                                        {{ $plan->section_id ? _lang('Section').' '.$plan->section_id : _lang('All sections') }}
                                        · {{ $plan->group_id ? _lang('Group').' '.$plan->group_id : _lang('All groups') }}
                                        · {{ $plan->student_category_id ? _lang('Category').' '.$plan->student_category_id : _lang('All categories') }}
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('fee-setup.plan-items', $plan->id) }}"
                                            class="btn btn-sm btn-primary">{{ _lang('Set amounts') }}</a>
                                        <form method="post" action="{{ route('fee-setup.plan.destroy', $plan->id) }}"
                                            class="d-inline" onsubmit="return confirm('{{ _lang('Are you sure?') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">{{ _lang('Delete') }}</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">{{ _lang('No plan yet.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ============ Waivers ============ --}}
        <div id="tabWaivers" class="tab-pane fade">
            <div class="card mb-5">
                <div class="card-header"><h3 class="card-title">{{ _lang('Add student waiver') }}</h3></div>
                <form method="post" action="{{ route('fee-setup.waiver.store') }}">
                    @csrf
                    <div class="card-body row">
                        <div class="col-lg-4 mb-3">
                            <label class="fw-bold my-2">{{ _lang('Student') }}</label>
                            <select name="student_id" class="form-select" data-control="select2" required>
                                @foreach ($students as $student)
                                    <option value="{{ $student->id }}">
                                        {{ $student->first_name }} {{ $student->last_name }} ({{ _lang('Roll') }} {{ $student->roll }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-3 mb-3">
                            <label class="fw-bold my-2">{{ _lang('Fee item') }}</label>
                            <select name="fee_item_id" class="form-select">
                                <option value="">{{ _lang('All items') }}</option>
                                @foreach ($items as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 mb-3">
                            <label class="fw-bold my-2">{{ _lang('Type') }}</label>
                            <select name="type" class="form-select">
                                <option value="amount">{{ _lang('Amount') }}</option>
                                <option value="percent">{{ _lang('Percent') }}</option>
                            </select>
                        </div>
                        <div class="col-lg-2 mb-3">
                            <label class="fw-bold my-2">{{ _lang('Value') }}</label>
                            <input type="number" step="0.01" min="0" name="value" class="form-control" required>
                        </div>
                        <div class="col-lg-4 mb-3">
                            <label class="fw-bold my-2">{{ _lang('Reason') }}</label>
                            <input type="text" name="reason" class="form-control">
                        </div>
                        <div class="col-lg-12">
                            <button type="submit" class="btn btn-primary">{{ _lang('Save waiver') }}</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="card-header"><h3 class="card-title">{{ _lang('Waivers') }}</h3></div>
                <div class="card-body table-responsive">
                    <table class="table table-row-dashed align-middle">
                        <thead>
                            <tr class="fw-bold text-muted">
                                <th>{{ _lang('Student') }}</th>
                                <th>{{ _lang('Item') }}</th>
                                <th>{{ _lang('Type') }}</th>
                                <th class="text-end">{{ _lang('Value') }}</th>
                                <th>{{ _lang('Reason') }}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($waivers as $waiver)
                                <tr>
                                    <td>{{ $waiver->student?->first_name }} {{ $waiver->student?->last_name }}</td>
                                    <td>{{ $waiver->feeItem?->name ?? _lang('All items') }}</td>
                                    <td>{{ $waiver->type === 'percent' ? _lang('Percent') : _lang('Amount') }}</td>
                                    <td class="text-end">
                                        {{ $waiver->type === 'percent' ? rtrim(rtrim(number_format($waiver->value, 2), '0'), '.').' %' : format_currency($waiver->value) }}
                                    </td>
                                    <td>{{ $waiver->reason }}</td>
                                    <td class="text-end">
                                        <form method="post" action="{{ route('fee-setup.waiver.destroy', $waiver->id) }}"
                                            onsubmit="return confirm('{{ _lang('Are you sure?') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">{{ _lang('Delete') }}</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">{{ _lang('No waiver yet.') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
