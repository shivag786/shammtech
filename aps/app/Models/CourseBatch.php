<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseBatch extends Model
{
    protected $fillable = [
        'course_id',
        'batch_name',
        'days',
        'timing',
        'total_seats',
        'filled_seats',
        'start_date',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}