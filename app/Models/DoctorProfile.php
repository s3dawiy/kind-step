<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property string $specialization
 * @property int $experience_years
 * @property numeric $price
 * @property string|null $bio
 * @property string|null $qualification_proof
 * @property int $is_verified
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DoctorProfile newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DoctorProfile newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DoctorProfile query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DoctorProfile whereBio($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DoctorProfile whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DoctorProfile whereExperienceYears($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DoctorProfile whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DoctorProfile whereIsVerified($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DoctorProfile wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DoctorProfile whereQualificationProof($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DoctorProfile whereSpecialization($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DoctorProfile whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DoctorProfile whereUserId($value)
 * @mixin \Eloquent
 * @mixin IdeHelperDoctorProfile
 */
class DoctorProfile extends Model
{
    protected $fillable = [
        'user_id',
        'specialization',
        'bio',
        'qualification_proof',
        'experience_years',
        'price',
        'is_verified'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
