<?php

namespace Modules\Finance\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Academic\Models\Student;
use Modules\Accounting\Models\AccountingLedger;

/**
 * A receipt. Separate from the bill, so one payment can cover several bills and
 * one bill can be paid in several payments.
 */
class StudentPayment extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'institute_id',
        'branch_id',
        'student_id',
        'receipt_no',
        'payment_date',
        'ledger_id',
        'fund_id',
        'amount',
        'note',
        'created_by',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount' => 'float',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function ledger(): BelongsTo
    {
        return $this->belongsTo(AccountingLedger::class, 'ledger_id');
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(StudentPaymentAllocation::class, 'student_payment_id');
    }
}
