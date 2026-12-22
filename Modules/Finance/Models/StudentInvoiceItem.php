<?php

namespace Modules\Finance\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One line of a bill. Fine and waiver are stored here, so the amount on an old
 * bill never changes when the page is opened on a different day.
 */
class StudentInvoiceItem extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'institute_id',
        'branch_id',
        'student_invoice_id',
        'source_invoice_id',
        'fee_item_id',
        'fee_head_id',
        'name',
        'amount',
        'waiver',
        'fine',
        'fine_locked',
        'paid',
        'due',
    ];

    protected $casts = [
        'amount' => 'float',
        'waiver' => 'float',
        'fine' => 'float',
        'paid' => 'float',
        'due' => 'float',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(StudentInvoice::class, 'student_invoice_id');
    }

    public function sourceInvoice(): BelongsTo
    {
        return $this->belongsTo(StudentInvoice::class, 'source_invoice_id');
    }

    public function feeItem(): BelongsTo
    {
        return $this->belongsTo(FeeItem::class, 'fee_item_id');
    }
}
