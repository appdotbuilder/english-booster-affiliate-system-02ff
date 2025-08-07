<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\AffiliateProfile
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $phone
 * @property string|null $address
 * @property string|null $bank_name
 * @property string|null $bank_account_number
 * @property string|null $bank_account_name
 * @property string $commission_rate
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $approved_at
 * @property int|null $approved_by
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @property-read \App\Models\User|null $approvedBy
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateProfile newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateProfile newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateProfile query()
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateProfile whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateProfile whereApprovedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateProfile whereApprovedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateProfile whereBankAccountName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateProfile whereBankAccountNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateProfile whereBankName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateProfile whereCommissionRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateProfile whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateProfile whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateProfile whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateProfile wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateProfile whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateProfile whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateProfile whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateProfile approved()
 * @method static \Illuminate\Database\Eloquent\Builder|AffiliateProfile pending()
 * @method static \Database\Factories\AffiliateProfileFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class AffiliateProfile extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'phone',
        'address',
        'bank_name',
        'bank_account_number',
        'bank_account_name',
        'commission_rate',
        'status',
        'approved_at',
        'approved_by',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'approved_at' => 'datetime',
        'commission_rate' => 'decimal:2',
    ];

    /**
     * Get the user that owns the affiliate profile.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the user who approved this affiliate.
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Scope a query to only include approved affiliates.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope a query to only include pending affiliates.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}