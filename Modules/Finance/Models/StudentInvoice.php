<?php

namespace Modules\Finance\Models;

use App\Traits\BelongsToTenant;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Academic\Models\Student;

/**
 * A bill. Exists before any money is received, which the legacy
 * `student_collections` table could not do.
 */
class StudentInvoice extends Model
{
    use BelongsToTenant;

    public const STATUS_UNPAID = 'unpaid';

    public const STATUS_PARTIAL = 'partial';

    public const STATUS_PAID = 'paid';

    public const STATUS_CANCELLED = 'cancelled';

    // Remaining balance moved into a newer invoice as Previous Balance.
    // Not payable and excluded from due totals, so it is never counted twice.
    public const STATUS_CARRIED = 'carried';

    protected $fillable = [
        'institute_id',
        'branch_id',
        'student_id',
        'session_id',
        'class_id',
        'section_id',
        'invoice_no',
        'period',
        'issue_date',
        'due_date',
        'status',
        'subtotal',
        'waiver_total',
        'fine_total',
        'total',
        'paid_total',
        'due_total',
        'previous_balance_total',
        'carried_to_invoice_id',
        'note',
        'created_by',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date',
        'subtotal' => 'float',
        'waiver_total' => 'float',
        'fine_total' => 'float',
        'total' => 'float',
        'paid_total' => 'float',
        'due_total' => 'float',
        'previous_balance_total' => 'float',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(StudentInvoiceItem::class, 'student_invoice_id');
    }

    public function allocations(): HasMany
    {
        return $this->hasMany(StudentPaymentAllocation::class, 'student_invoice_id');
    }

    /**
     * Human label for the period: "December 2026" or "One time".
     */
    public function periodLabel(): string
    {
        if ($this->period === 'one_time') {
            return _lang('One time');
        }

        try {
            return Carbon::createFromFormat('Y-m', $this->period)->format('F Y');
        } catch (\Throwable) {
            return (string) $this->period;
        }
    }

    public function isPayable(): bool
    {
        return in_array($this->status, [self::STATUS_UNPAID, self::STATUS_PARTIAL], true);
    }

    public function statusLabel(): string
    {
        return $this->status === self::STATUS_CARRIED ? _lang('Carried Forward') : _lang(ucfirst($this->status));
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            self::STATUS_PAID => 'success',
            self::STATUS_PARTIAL => 'warning',
            self::STATUS_CANCELLED => 'secondary',
            self::STATUS_CARRIED => 'info',
            default => 'danger',
        };
    }
}
