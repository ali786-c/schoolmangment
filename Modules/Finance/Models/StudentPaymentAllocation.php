<?php

namespace Modules\Finance\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Exactly how much of a receipt went to which bill line. This is what makes the
 * allocation visible instead of being hidden inside FIFO arithmetic.
 */
class StudentPaymentAllocation extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'institute_id',
        'branch_id',
        'student_payment_id',
        'student_invoice_id',
        'student_invoice_item_id',
        'amount',
    ];

    protected $casts = [
        'amount' => 'float',
    ];

    public function payment(): BelongsTo
    {
        return $this->belongsTo(StudentPayment::class, 'student_payment_id');
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(StudentInvoice::class, 'student_invoice_id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(StudentInvoiceItem::class, 'student_invoice_item_id');
    }
}
