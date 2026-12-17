<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $child_id
 * @property string|null $plan_details
 * @property array<array-key, mixed>|null $activities_list
 * @property string|null $difficulty_progression
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Child $child
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TreatmentPlan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TreatmentPlan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TreatmentPlan query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TreatmentPlan whereActivitiesList($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TreatmentPlan whereChildId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TreatmentPlan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TreatmentPlan whereDifficultyProgression($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TreatmentPlan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TreatmentPlan wherePlanDetails($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TreatmentPlan whereUpdatedAt($value)
 * @mixin \Eloquent
 * @mixin IdeHelperTreatmentPlan
 */
class TreatmentPlan extends Model
{
    protected $fillable = [
        'child_id',
        'plan_details',
        'activities_list',
        'difficulty_progression',
    ];

    protected $casts = [
        'activities_list' => 'array',
    ];

    public function child()
    {
        return $this->belongsTo(Child::class);
    }
}
