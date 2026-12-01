<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tutor extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tutors';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'profile_photo',
        'bio',
        'qualification',
        'specialization',
        'experience_years',
        'status',
        'is_verified',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_verified'      => 'boolean',
        'experience_years' => 'integer',
        'deleted_at'       => 'datetime',
    ];

    // ── Scopes ──────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    // ── Relationships ────────────────────────────────────

    public function courses()
    {
        return $this->hasMany(Course::class, 'tutor_id');
    }

    public function coCourses()
    {
        return $this->hasMany(Course::class, 'co_tutor_id');
    }

    // ── Accessors ────────────────────────────────────────

    public function getProfilePhotoUrlAttribute(): string
    {
        return $this->profile_photo
            ? asset('storage/' . $this->profile_photo)
            : asset('images/default-avatar.png');
    }

    public function getExperienceLabelAttribute(): string
    {
        $years = $this->experience_years ?? 0;
        return $years === 1 ? '1 year' : "{$years} years";
    }
}