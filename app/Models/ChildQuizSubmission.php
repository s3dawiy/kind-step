<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $child_id
 * @property int $quiz_id
 * @property array<array-key, mixed>|null $answers
 * @property int|null $score
 * @property \Illuminate\Support\Carbon|null $completed_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Child $child
 * @property-read \App\Models\Quiz $quiz
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildQuizSubmission newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildQuizSubmission newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildQuizSubmission query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildQuizSubmission whereAnswers($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildQuizSubmission whereChildId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildQuizSubmission whereCompletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildQuizSubmission whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildQuizSubmission whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildQuizSubmission whereQuizId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildQuizSubmission whereScore($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChildQuizSubmission whereUpdatedAt($value)
 * @mixin \Eloquent
 * @mixin IdeHelperChildQuizSubmission
 */
class ChildQuizSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'child_id',
        'quiz_id',
        'answers',
        'score',
        'completed_at',
    ];

    protected $casts = [
        'answers' => 'json',
        'completed_at' => 'datetime',
    ];

    public function child()
    {
        return $this->belongsTo(Child::class);
    }

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }
}
