<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $child_id
 * @property int $reward_id
 * @property \Illuminate\Support\Carbon $redeemed_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Child $child
 * @property-read \App\Models\Reward $reward
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildReward newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildReward newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildReward query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildReward whereChildId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildReward whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildReward whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildReward whereRedeemedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildReward whereRewardId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildReward whereUpdatedAt($value)
 * @mixin \Eloquent
 * @mixin IdeHelperChildReward
 */
class ChildReward extends Model
{
    use HasFactory;

    protected $fillable = [
        'child_id',
        'reward_id',
        'redeemed_at',
    ];

    protected $casts = [
        'redeemed_at' => 'datetime',
    ];

    public function child()
    {
        return $this->belongsTo(Child::class);
    }

    public function reward()
    {
        return $this->belongsTo(Reward::class);
    }
}
