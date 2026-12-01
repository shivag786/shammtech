<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CourseEnrollment extends Model
{
    use HasFactory;

    protected $table = 'course_enrollments';

    protected $fillable = [
        'course_id',
        'batch_id',
        'user_id',
        'parent_name',
        'phone',
        'amount_paid',
        'payment_status',
        'payment_id',
        'emocoin_credited',
        'enrolled_at',
        'status',
    ];

    protected $casts = [
        'amount_paid'       => 'decimal:2',
        'emocoin_credited'  => 'boolean',
        'enrolled_at'       => 'datetime',
        'created_at'        => 'datetime',
        'updated_at'        => 'datetime',
    ];

    /* ── Relationships ── */

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function batch()
    {
        return $this->belongsTo(CourseBatch::class, 'batch_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /* ── Scopes ── */

    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    public function scopePending($query)
    {
        return $query->where('payment_status', 'pending');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}