<?php

namespace Modules\Finance\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Academic\Models\Student;

/**
 * A discount for one student. When fee_item_id is null the discount applies to
 * every item of that student's bill; otherwise only to that one item.
 */
class FeeWaiver extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'institute_id',
        'branch_id',
        'student_id',
        'session_id',
        'fee_item_id',
        'type',
        'value',
        'reason',
        'status',
    ];

    protected $casts = [
        'value' => 'float',
        'status' => 'boolean',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function feeItem(): BelongsTo
    {
        return $this->belongsTo(FeeItem::class, 'fee_item_id');
    }
}
