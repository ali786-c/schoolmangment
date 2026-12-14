<?php

namespace Modules\Finance\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Academic\Models\ClassModel;

/**
 * A class-wise fee structure for one academic session. Every student in the
 * matched class/section/group/category gets bills from this plan.
 */
class FeePlan extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'institute_id',
        'branch_id',
        'name',
        'session_id',
        'class_id',
        'section_id',
        'group_id',
        'student_category_id',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function class(): BelongsTo
    {
        return $this->belongsTo(ClassModel::class, 'class_id')->select('id', 'class_name');
    }

    public function items(): HasMany
    {
        return $this->hasMany(FeePlanItem::class, 'fee_plan_id');
    }
}
