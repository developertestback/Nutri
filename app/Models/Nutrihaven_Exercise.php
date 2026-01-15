<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nutrihaven_Exercise extends Model
{


    protected $table = 'nutrihaven_exercise';
    protected $primaryKey = 'nutrihaven_exercise_id';
    protected $fillable = [
        'nutrihaven_exercise_name',
        'nutrihaven_exercise_instructions',
        'nutrihaven_exercise_video_url',
    ];
    public $timestamps = true;

    public function muscles()
    {
        return $this->belongsToMany(Muscle::class, 'exercise_muscle', 'exercise_muscle_exercise_id', 'exercise_muscle_muscle_id');
    }

    public function tags()
    {
        return $this->hasMany(Tag::class, 'tag_nutriheaven_excerise_id', 'nutrihaven_exercise_id');
    }

    public static function searchByMuscle($muscleNames)
    {
        return self::whereHas('muscles', function ($query) use ($muscleNames) {
            $query->whereIn('muscle_name', $muscleNames);
        })->get();
    }

    public static function searchByTag($tagNames)
    {
        return self::whereHas('tags', function ($query) use ($tagNames) {
            $query->whereIn('tag_name', $tagNames);
        })->get();
    }
}