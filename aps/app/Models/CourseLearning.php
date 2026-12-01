<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseLearning extends Model
{
    public $timestamps = false; // ← no created_at/updated_at in your migration

    protected $fillable = [
        'course_id',
        'point',
        'sort_order',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}