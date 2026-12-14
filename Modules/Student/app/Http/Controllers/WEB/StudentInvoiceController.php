<?php

namespace Modules\Student\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Modules\Finance\Models\StudentInvoice;

/**
 * Student portal: the student's own fee bills.
 *
 * Every query is filtered by get_student_id(), so a student can never open
 * another student's invoice by changing the id in the URL.
 */
class StudentInvoiceController extends Controller
{
    public function index(): View|Factory
    {
        $studentId = (int) get_student_id();

        $base = StudentInvoice::where('student_id', $studentId);

        return view('student::invoice.index', [
            'invoices' => (clone $base)->orderByDesc('period')->orderByDesc('id')->paginate(24),
            'totals' => [
                'due' => (float) (clone $base)->whereIn('status', [StudentInvoice::STATUS_UNPAID, StudentInvoice::STATUS_PARTIAL])->sum('due_total'),
                'paid' => (float) (clone $base)->sum('paid_total'),
                'count' => (clone $base)->count(),
            ],
        ]);
    }

    public function show(int $id): View|Factory
    {
        $studentId = (int) get_student_id();

        $invoice = StudentInvoice::with(['student', 'items'])
            ->where('student_id', $studentId)
            ->findOrFail($id);

        return view('student::invoice.show', [
            'invoice' => $invoice,
            'student' => $invoice->student,
        ]);
    }
}
