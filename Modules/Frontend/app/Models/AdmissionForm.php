<?php

namespace Modules\Frontend\Models;

use App\Traits\BelongsToInstitute;
use Illuminate\Database\Eloquent\Model;

class AdmissionForm extends Model
{
    use BelongsToInstitute;

    protected $fillable = [
        'institute_id',
        'branch_id',
        'class_id',
        'section_id',
        'group_id',
        'first_name',
        'last_name',
        'father_name',
        'mother_name',
        'email',
        'phone',
        'birthday',
        'admission_date',
        'gender',
        'blood_group',
        'religion',
        'address',
        'registration_no',
        'previous_school',
        'previous_class',
        'guardian_name',
        'guardian_email',
        'guardian_phone',
        'guardian_relation',
        'guardian_address',
        'guardian_occupation',
        'guardian_monthly_income',
        'is_orphan',
        'is_disabled',
        'image',
        'remarks',
        'status',
        'approved_at',
        'approved_by',
    ];

    protected $casts = [
        'birthday' => 'date',
        'approved_at' => 'datetime',
        'is_orphan' => 'boolean',
        'is_disabled' => 'boolean',
    ];

    public const TABLE_NAME = 'admission_forms';

    protected $table = self::TABLE_NAME;
}
