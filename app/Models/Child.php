<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

/**
 * @property int $id
 * @property int $parent_id
 * @property int|null $doctor_id
 * @property string $name
 * @property string $username
 * @property string $password
 * @property string|null $pending_password
 * @property string $condition
 * @property int $points
 * @property \Illuminate\Support\Carbon|null $birth_date
 * @property int $is_approved_by_doctor
 * @property string $payment_status
 * @property numeric $money_paid
 * @property \Illuminate\Support\Carbon|null $access_expiry
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $doctor
 * @property-read mixed $age
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ActivityLog> $logs
 * @property-read int|null $logs_count
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \App\Models\User $parent
 * @property-read \App\Models\TreatmentPlan|null $plan
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ChildReward> $rewards
 * @property-read int|null $rewards_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ChildSession> $sessions
 * @property-read int|null $sessions_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Child newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Child newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Child query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Child whereAccessExpiry($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Child whereBirthDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Child whereCondition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Child whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Child whereDoctorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Child whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Child whereIsApprovedByDoctor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Child whereMoneyPaid($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Child whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Child whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Child wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Child wherePaymentStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Child wherePendingPassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Child wherePoints($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Child whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Child whereUsername($value)
 * @mixin \Eloquent
 * @mixin IdeHelperChild
 */
class Child extends Authenticatable
{
    use HasFactory, Notifiable;
    // Actually HasFactory needs use Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $fillable = [
        'parent_id',
        'doctor_id',
        'name',
        'username',
        'password',
        'pending_password',
        'condition',
        'points',
        'birth_date',
        'is_approved_by_doctor',
        'payment_status',
        'money_paid',
        'access_expiry'
    ];

    protected $hidden = [
        'password',
        'pending_password',
    ];

    protected $casts = [
        'password' => 'hashed',
        'birth_date' => 'date',
        'access_expiry' => 'datetime',
        'money_paid' => 'decimal:2',
    ];

    public function parent()
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    public function sessions()
    {
        return $this->hasMany(ChildSession::class);
    }

    public function isAccessExpired()
    {
        if (!$this->access_expiry)
            return false;
        return now()->gt($this->access_expiry);
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function logs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function plan()
    {
        return $this->hasOne(TreatmentPlan::class);
    }

    public function getAgeAttribute()
    {
        if (!$this->birth_date) {
            return 'N/A';
        }

        $date = $this->birth_date instanceof \Carbon\Carbon
            ? $this->birth_date
            : \Carbon\Carbon::parse($this->birth_date);

        return $date->age;
    }

    public function rewards()
    {
        return $this->hasMany(ChildReward::class);
    }
}
