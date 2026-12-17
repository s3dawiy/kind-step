<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $child_id
 * @property int $activity_id
 * @property int|null $score
 * @property int|null $completion_time
 * @property int $points_earned
 * @property \Illuminate\Support\Carbon $completed_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Activity $activity
 * @property-read \App\Models\Child $child
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActivityLog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActivityLog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActivityLog query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActivityLog whereActivityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActivityLog whereChildId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActivityLog whereCompletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActivityLog whereCompletionTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActivityLog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActivityLog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActivityLog wherePointsEarned($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActivityLog whereScore($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActivityLog whereUpdatedAt($value)
 * @mixin \Eloquent
 * @mixin IdeHelperActivityLog
 */
class ActivityLog extends Model
{
    protected $fillable = [
        'child_id', 'activity_id', 'score', 'completion_time', 'details', 'points_earned', 'completed_at'
    ];

    protected $casts = [
        'completed_at' => 'datetime',
        'details' => 'array',
    ];

    public function child()
    {
        return $this->belongsTo(Child::class);
    }

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }
}
