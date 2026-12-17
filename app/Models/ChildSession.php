<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $child_id
 * @property \Illuminate\Support\Carbon $login_at
 * @property \Illuminate\Support\Carbon|null $logout_at
 * @property int|null $duration
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Child $child
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildSession newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildSession newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildSession query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildSession whereChildId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildSession whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildSession whereDuration($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildSession whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildSession whereLoginAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildSession whereLogoutAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildSession whereUpdatedAt($value)
 * @mixin \Eloquent
 * @mixin IdeHelperChildSession
 */
class ChildSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'child_id',
        'login_at',
        'logout_at',
        'duration',
    ];

    protected $casts = [
        'login_at' => 'datetime',
        'logout_at' => 'datetime',
    ];

    public function child()
    {
        return $this->belongsTo(Child::class);
    }
}
