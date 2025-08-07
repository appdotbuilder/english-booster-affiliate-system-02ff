<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * App\Models\StudentEnrollment
 *
 * @property int $id
 * @property string $student_name
 * @property string $student_email
 * @property string $student_phone
 * @property string|null $student_address
 * @property int $program_id
 * @property int|null $affiliate_id
 * @property int|null $referral_code_id
 * @property string $program_price
 * @property string|null $referral_source
 * @property string $status
 * @property \Illuminate\Support\Carbon $enrolled_at
 * @property \Illuminate\Support\Carbon|null $confirmed_at
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Program $program
 * @property-read \App\Models\User|null $affiliate
 * @property-read \App\Models\ReferralCode|null $referralCode
 * @property-read \App\Models\Commission|null $commission
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|StudentEnrollment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentEnrollment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentEnrollment query()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentEnrollment whereAffiliateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentEnrollment whereConfirmedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentEnrollment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentEnrollment whereEnrolledAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentEnrollment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentEnrollment whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentEnrollment whereProgramId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentEnrollment whereProgramPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentEnrollment whereReferralCodeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentEnrollment whereReferralSource($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentEnrollment whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentEnrollment whereStudentAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentEnrollment whereStudentEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentEnrollment whereStudentName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentEnrollment whereStudentPhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentEnrollment whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentEnrollment confirmed()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentEnrollment pending()
 * @method static \Database\Factories\StudentEnrollmentFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class StudentEnrollment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'student_name',
        'student_email',
        'student_phone',
        'student_address',
        'program_id',
        'affiliate_id',
        'referral_code_id',
        'program_price',
        'referral_source',
        'status',
        'enrolled_at',
        'confirmed_at',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'program_price' => 'decimal:2',
        'enrolled_at' => 'datetime',
        'confirmed_at' => 'datetime',
    ];

    /**
     * Get the program for the enrollment.
     */
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    /**
     * Get the affiliate for the enrollment.
     */
    public function affiliate(): BelongsTo
    {
        return $this->belongsTo(User::class, 'affiliate_id');
    }

    /**
     * Get the referral code for the enrollment.
     */
    public function referralCode(): BelongsTo
    {
        return $this->belongsTo(ReferralCode::class);
    }

    /**
     * Get the commission for the enrollment.
     */
    public function commission(): HasOne
    {
        return $this->hasOne(Commission::class, 'enrollment_id');
    }

    /**
     * Scope a query to only include confirmed enrollments.
     */
    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    /**
     * Scope a query to only include pending enrollments.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}