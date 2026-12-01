<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'tutor_id', 'co_tutor_id', 'school_id', 'name', 'slug', 'category',
        'sub_category', 'mode', 'session_type', 'difficulty',
        'short_description', 'description', 'tags',
        'age_from', 'age_to', 'age_band', 'class_from', 'class_to', 'class_band',
        'mrp', 'discount_percent', 'final_price', 'billing_cycle',
        'registration_fee', 'material_included',
        'total_seats', 'filled_seats', 'min_seats',
        'duration_label', 'duration_months', 'classes_per_week',
        'session_length', 'start_date', 'end_date', 'days_of_week',
        'batch_timing', 'language', 'platform', 'is_recorded',
        'centre_location', 'centre_address', 'preview_video_url', 'thumbnail',
        'certificate_provided', 'emocoin_reward',
        'avg_rating', 'total_reviews', 'total_enrolled',
        'status', 'is_featured', 'is_best_seller',
    ];

    protected $casts = [
        'tags'                 => 'array',
        'is_recorded'          => 'boolean',
        'material_included'    => 'boolean',
        'certificate_provided' => 'boolean',
        'is_featured'          => 'boolean',
        'is_best_seller'       => 'boolean',
        'start_date'           => 'date',
        'end_date'             => 'date',
        'mrp'                  => 'decimal:2',
        'final_price'          => 'decimal:2',
        'avg_rating'           => 'decimal:2',
    ];

    // ── Auto slug on create ─────────────────────────────

    protected static function booted(): void
    {
        static::creating(function (Course $course) {
            if (empty($course->slug)) {
                $base  = Str::slug($course->name);
                $slug  = $base;
                $count = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $base . '-' . $count++;
                }
                $course->slug = $slug;
            }
        });
    }

    // ── Route model binding by slug ─────────────────────

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // ── Relationships ───────────────────────────────────

    public function tutor()
    {
        return $this->belongsTo(Tutor::class);
    }

    public function coTutor()
    {
        return $this->belongsTo(Tutor::class, 'co_tutor_id');
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function learnings()
    {
        return $this->hasMany(CourseLearning::class)->orderBy('sort_order');
    }

    public function batches()
    {
        return $this->hasMany(CourseBatch::class);
    }

    public function enrollments()
    {
        return $this->hasMany(CourseEnrollment::class);
    }

    public function reviews()
    {
        return $this->hasMany(CourseReview::class)->where('is_approved', true);
    }

    // ── Scopes ──────────────────────────────────────────

    public function scopeActive($q)   { return $q->where('status', 'active'); }
    public function scopeFeatured($q) { return $q->where('is_featured', true); }
    public function scopeAcademic($q) { return $q->where('category', 'academic'); }
    public function scopeHobby($q)    { return $q->where('category', 'hobby'); }
    public function scopeOnline($q)   { return $q->where('mode', 'online'); }
    public function scopeOffline($q)  { return $q->where('mode', 'offline'); }

    // ── Accessors ────────────────────────────────────────

    public function getSeatsAvailableAttribute(): int
    {
        return max(0, $this->total_seats - $this->filled_seats);
    }

    public function getSeatsFillPercentAttribute(): int
    {
        if (!$this->total_seats) return 0;
        return (int) round(($this->filled_seats / $this->total_seats) * 100);
    }

    public function getIsFullAttribute(): bool
    {
        return $this->filled_seats >= $this->total_seats;
    }

    public function getThumbnailUrlAttribute(): string
    {
        return $this->thumbnail
            ? asset('storage/' . $this->thumbnail)
            : asset('images/course-placeholder.jpg');
    }

    public function getPriceDisplayAttribute(): string
    {
        $cycle = match($this->billing_cycle) {
            'monthly'     => '/ mo',
            'quarterly'   => '/ qtr',
            'half_yearly' => '/ 6mo',
            'yearly'      => '/ yr',
            'one_time'    => 'one time',
            default       => '',
        };
        return '₹' . number_format($this->final_price, 0) . ' ' . $cycle;
    }

    public function getDifficultyLabelAttribute(): string
    {
        return match($this->difficulty) {
            'beginner'     => '🌱 Beginner',
            'intermediate' => '📈 Intermediate',
            'advanced'     => '🚀 Advanced',
            default        => '—',
        };
    }
}