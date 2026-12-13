<?php

namespace Modules\Frontend\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Award extends Model
{
    use BelongsToTenant;
    use SoftDeletes;

    protected $table = 'awards';

    public const TABLE_NAME = 'awards';

    public const CATEGORY_STUDENT_MONTH = 'student_of_month';
    public const CATEGORY_STUDENT_YEAR = 'student_of_year';
    public const CATEGORY_TEACHER_MONTH = 'teacher_of_month';
    public const CATEGORY_TEACHER_YEAR = 'teacher_of_year';

    public const CATEGORIES = [
        self::CATEGORY_STUDENT_MONTH => 'Student of the Month',
        self::CATEGORY_STUDENT_YEAR => 'Student of the Year',
        self::CATEGORY_TEACHER_MONTH => 'Teacher of the Month',
        self::CATEGORY_TEACHER_YEAR => 'Teacher of the Year',
    ];

    protected $fillable = [
        'institute_id',
        'branch_id',
        'category',
        'name',
        'subtitle',
        'photo',
        'description',
        'period_label',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
        'sort_order' => 'integer',
    ];
}
