<?php

namespace Modules\Finance\Http\Controllers\WEB;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Finance\Models\StudentInvoice;
use Modules\Finance\Services\FeeBillingService;

/**
 * Due list, paid list and the month-wise summary.
 */
class FeeReportController extends Controller
{
    public function __construct(
        private readonly FeeBillingService $billing
    ) {}

    public function index(Request $request): View|Factory
    {
        $period = $request->input('period');

        $dueQuery = StudentInvoice::query()
            ->whereIn('status', [StudentInvoice::STATUS_UNPAID, StudentInvoice::STATUS_PARTIAL])
            ->when($period, fn ($q) => $q->where('period', $period));

        $monthly = StudentInvoice::query()
            ->select(
                'period',
                DB::raw('COUNT(*) as invoice_count'),
                DB::raw('SUM(total) as total'),
                DB::raw('SUM(paid_total) as paid'),
                DB::raw('SUM(due_total) as due')
            )
            ->groupBy('period')
            ->orderByDesc('period')
            ->get();

        $collected = DB::table('student_payments')
            ->select(
                DB::raw("DATE_FORMAT(payment_date, '%Y-%m') as month"),
                DB::raw('COUNT(*) as receipts'),
                DB::raw('SUM(amount) as amount')
            )
            ->groupBy('month')
            ->orderByDesc('month')
            ->get();

        return view('finance::reports.index', [
            'currentPeriod' => $this->billing->currentPeriod(),
            'period' => $period,
            'totalDue' => (float) $dueQuery->sum('due_total'),
            'unpaidCount' => (clone $dueQuery)->count(),
            'monthly' => $monthly,
            'collected' => $collected,
            'dueInvoices' => (clone $dueQuery)->orderByDesc('due_total')->paginate(50)->withQueryString(),
        ]);
    }
}
