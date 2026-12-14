<?php

namespace Modules\Finance\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A single chargeable fee, e.g. "January Tuition" (monthly) or "Admission Fee"
 * (one_time). New table introduced by the fee redesign; the legacy `fees`
 * table is untouched.
 */
class FeeItem extends Model
{
    use BelongsToTenant;

    public const TYPE_MONTHLY = 'monthly';

    public const TYPE_ONE_TIME = 'one_time';

    protected $fillable = [
        'institute_id',
        'branch_id',
        'name',
        'type',
        'amount',
        'due_day',
        'fine_amount',
        'fine_type',
        'fee_head_id',
        'ledger_id',
        'fund_id',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'amount' => 'float',
        'fine_amount' => 'float',
        'due_day' => 'integer',
        'status' => 'boolean',
    ];

    public function feeHead(): BelongsTo
    {
        return $this->belongsTo(FeeHead::class, 'fee_head_id');
    }

    public function planItems(): HasMany
    {
        return $this->hasMany(FeePlanItem::class, 'fee_item_id');
    }

    public function isMonthly(): bool
    {
        return $this->type === self::TYPE_MONTHLY;
    }
}
