<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\Commission
 *
 * @property int $id
 * @property int $affiliate_id
 * @property int $enrollment_id
 * @property string $base_amount
 * @property string $commission_rate
 * @property string $commission_amount
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $approved_at
 * @property int|null $approved_by
 * @property \Illuminate\Support\Carbon|null $paid_at
 * @property int|null $paid_by
 * @property string|null $payment_method
 * @property string|null $payment_reference
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $affiliate
 * @property-read \App\Models\StudentEnrollment $enrollment
 * @property-read \App\Models\User|null $approvedBy
 * @property-read \App\Models\User|null $paidBy
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|Commission newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Commission newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Commission query()
 * @method static \Illuminate\Database\Eloquent\Builder|Commission whereAffiliateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commission whereApprovedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commission whereApprovedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commission whereBaseAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commission whereCommissionAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commission whereCommissionRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commission whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commission whereEnrollmentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commission whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commission whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commission wherePaidAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commission wherePaidBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commission wherePaymentMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commission wherePaymentReference($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commission whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commission whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commission approved()
 * @method static \Illuminate\Database\Eloquent\Builder|Commission pending()
 * @method static \Illuminate\Database\Eloquent\Builder|Commission paid()
 * @method static \Database\Factories\CommissionFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class Commission extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'affiliate_id',
        'enrollment_id',
        'base_amount',
        'commission_rate',
        'commission_amount',
        'status',
        'approved_at',
        'approved_by',
        'paid_at',
        'paid_by',
        'payment_method',
        'payment_reference',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'base_amount' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'approved_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    /**
     * Get the affiliate for the commission.
     */
    public function affiliate(): BelongsTo
    {
        return $this->belongsTo(User::class, 'affiliate_id');
    }

    /**
     * Get the enrollment for the commission.
     */
    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(StudentEnrollment::class, 'enrollment_id');
    }

    /**
     * Get the user who approved the commission.
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get the user who paid the commission.
     */
    public function paidBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_by');
    }

    /**
     * Scope a query to only include approved commissions.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope a query to only include pending commissions.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope a query to only include paid commissions.
     */
    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }
}