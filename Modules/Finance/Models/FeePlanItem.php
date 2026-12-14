<?php

namespace Modules\Finance\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One fee item inside a plan, with the amount that applies to that plan.
 * Because every month is its own item, every month can have its own amount.
 */
class FeePlanItem extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'institute_id',
        'branch_id',
        'fee_plan_id',
        'fee_item_id',
        'amount',
        'is_optional',
    ];

    protected $casts = [
        'amount' => 'float',
        'is_optional' => 'boolean',
    ];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(FeePlan::class, 'fee_plan_id');
    }

    public function feeItem(): BelongsTo
    {
        return $this->belongsTo(FeeItem::class, 'fee_item_id');
    }
}
