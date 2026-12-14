<?php

namespace Modules\ParentModule\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Modules\Finance\Models\StudentInvoice;

/**
 * Parent portal: fee bills of the parent's active child.
 *
 * The child id comes from get_authenticated_parent_student_id(), which is
 * ownership-checked, so a parent can never read another family's invoice.
 */
class ParentFeeInvoiceController extends Controller
{
    public function index(): View|Factory
    {
        $studentId = (int) get_authenticated_parent_student_id();

        $base = StudentInvoice::where('student_id', $studentId);

        return view('parentmodule::fees.invoices', [
            'invoices' => (clone $base)->orderByDesc('period')->orderByDesc('id')->paginate(24),
            'child' => $studentId ? \Modules\Academic\Models\Student::with('studentSession')->find($studentId) : null,
            'totals' => [
                'due' => (float) (clone $base)->whereIn('status', [StudentInvoice::STATUS_UNPAID, StudentInvoice::STATUS_PARTIAL])->sum('due_total'),
                'paid' => (float) (clone $base)->sum('paid_total'),
            ],
        ]);
    }

    public function show(int $id): View|Factory
    {
        $studentId = (int) get_authenticated_parent_student_id();

        $invoice = StudentInvoice::with(['student', 'items'])
            ->where('student_id', $studentId)
            ->findOrFail($id);

        return view('parentmodule::fees.invoice', [
            'invoice' => $invoice,
            'student' => $invoice->student,
            'child' => $invoice->student,
        ]);
    }
}
