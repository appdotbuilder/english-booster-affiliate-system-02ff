<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\ReferralCode
 *
 * @property int $id
 * @property int $affiliate_id
 * @property string $code
 * @property string $type
 * @property int|null $program_id
 * @property bool $is_active
 * @property int $usage_count
 * @property int|null $usage_limit
 * @property \Illuminate\Support\Carbon|null $expires_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $affiliate
 * @property-read \App\Models\Program|null $program
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentEnrollment> $enrollments
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|ReferralCode newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ReferralCode newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ReferralCode query()
 * @method static \Illuminate\Database\Eloquent\Builder|ReferralCode whereAffiliateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ReferralCode whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ReferralCode whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ReferralCode whereExpiresAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ReferralCode whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ReferralCode whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ReferralCode whereProgramId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ReferralCode whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ReferralCode whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ReferralCode whereUsageCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ReferralCode whereUsageLimit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ReferralCode active()
 * @method static \Illuminate\Database\Eloquent\Builder|ReferralCode available()
 * @method static \Database\Factories\ReferralCodeFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class ReferralCode extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'affiliate_id',
        'code',
        'type',
        'program_id',
        'is_active',
        'usage_count',
        'usage_limit',
        'expires_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'expires_at' => 'datetime',
    ];

    /**
     * Get the affiliate that owns the referral code.
     */
    public function affiliate(): BelongsTo
    {
        return $this->belongsTo(User::class, 'affiliate_id');
    }

    /**
     * Get the program associated with the referral code.
     */
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    /**
     * Get the enrollments that used this referral code.
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(StudentEnrollment::class);
    }

    /**
     * Scope a query to only include active referral codes.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include available referral codes.
     */
    public function scopeAvailable($query)
    {
        return $query->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->where(function ($query) {
                $query->whereNull('usage_limit')
                    ->orWhereRaw('usage_count < usage_limit');
            });
    }
}