<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property int $points_cost
 * @property string $icon
 * @property string $type
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ChildReward> $redemptions
 * @property-read int|null $redemptions_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reward newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reward newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reward query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reward whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reward whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reward whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reward whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reward wherePointsCost($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reward whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reward whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Reward whereUpdatedAt($value)
 * @mixin \Eloquent
 * @mixin IdeHelperReward
 */
class Reward extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'points_cost',
        'icon',
        'type',
    ];

    public function redemptions()
    {
        return $this->hasMany(ChildReward::class);
    }
}
