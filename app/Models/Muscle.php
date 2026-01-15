<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Muscle extends Model
{
    protected $table = 'muscle';
    protected $primaryKey = 'muscle_id';

    protected $fillable = [
        'muscle_name',
        'muscle_image',
    ];

    public function exercises()
    {
        return $this->belongsToMany(Nutrihaven_Exercise::class, 'exercise_muscle', 'exercise_muscle_muscle_id', 'exercise_muscle_exercise_id');
    }

    public static function searchByExercise($exerciseName)
    {
        return self::whereHas('exercises', function ($query) use ($exerciseName) {
            $query->where('nutrihaven_exercise_name', 'like', '%' . $exerciseName . '%');
        })->get();
    }
}
