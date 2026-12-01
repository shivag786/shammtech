<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class School extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'schools';

    protected $fillable = [
        'name',
        'slug',
        'email',
        'phone',
        'website',
        'logo',
        'address',
        'city',
        'state',
        'pincode',
        'board',
        'type',
        'established_year',
        'total_students',
        'description',
        'status',
        'is_featured',
    ];

    protected $casts = [
        'is_featured'      => 'boolean',
        'total_students'   => 'integer',
        'established_year' => 'integer',
        'deleted_at'       => 'datetime',
    ];

    // ── Auto slug on create ─────────────────────────────

    protected static function booted(): void
    {
        static::creating(function (School $school) {
            if (empty($school->slug)) {
                $base  = Str::slug($school->name);
                $slug  = $base;
                $count = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $base . '-' . $count++;
                }
                $school->slug = $slug;
            }
        });
    }

    // ── Route model binding by slug ─────────────────────

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // ── Relationships ───────────────────────────────────

    public function courses()
    {
        return $this->hasMany(Course::class);
    }

    // ── Scopes ──────────────────────────────────────────

    public function scopeApproved($q)
    {
        return $q->where('status', 'approved');
    }

    public function scopeFeatured($q)
    {
        return $q->where('is_featured', true);
    }

    public function scopeByCity($q, string $city)
    {
        return $q->where('city', $city);
    }

    public function scopeByBoard($q, string $board)
    {
        return $q->where('board', $board);
    }

    // ── Accessors ────────────────────────────────────────

    public function getLogoUrlAttribute(): string
    {
        return $this->logo
            ? asset('storage/' . $this->logo)
            : asset('images/school-placeholder.png');
    }

    public function getFullAddressAttribute(): string
    {
        return collect([$this->address, $this->city, $this->state, $this->pincode])
            ->filter()
            ->implode(', ');
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'public'        => 'Public School',
            'private'       => 'Private School',
            'international' => 'International School',
            'coaching'      => 'Coaching Centre',
            default         => '—',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'approved' => '✅ Approved',
            'pending'  => '⏳ Pending',
            'rejected' => '❌ Rejected',
            'inactive' => '⏸️ Inactive',
            default    => '—',
        };
    }
}